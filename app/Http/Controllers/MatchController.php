<?php

namespace App\Http\Controllers;

use App\Models\CricketMatch;
use App\Models\Score;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    // Create match
    public function createMatch(Request $request)
    {
        $this->validate($request, [
            'team1'       => 'required|string',
            'team2'       => 'required|string',
            'venue'       => 'required|string',
            'total_overs' => 'required|integer|min:1|max:50',
            'toss_winner' => 'required|string',
            'toss_choice' => 'required|in:bat,bowl',
        ]);

        // Determine batting team based on toss
        $battingFirst = $request->toss_choice === 'bat'
            ? $request->toss_winner
            : ($request->toss_winner === $request->team1
                ? $request->team2
                : $request->team1);

        $match = CricketMatch::create([
            'team1'           => $request->team1,
            'team2'           => $request->team2,
            'venue'           => $request->venue,
            'total_overs'     => $request->total_overs,
            'toss_winner'     => $request->toss_winner,
            'toss_choice'     => $request->toss_choice,
            'status'          => 'upcoming',
            'current_innings' => 1,
        ]);

        // Create empty score
        Score::create([
            'match_id'     => $match->id,
            'runs'         => 0,
            'wickets'      => 0,
            'overs'        => 0.0,
            'batting_team' => $battingFirst,
            'last_action'  => 'Match created',
        ]);

        return response()->json([
            'message'      => 'Match created!',
            'match'        => $match,
            'batting_first' => $battingFirst,
        ], 201);
    }

    // Get all matches
    public function getMatches()
    {
        $matches = CricketMatch::with('score')->get();
        return response()->json($matches);
    }

    // Get single match
    public function getMatch($id)
    {
        $match = CricketMatch::with('score')->find($id);
        if (!$match) {
            return response()->json(['message' => 'Match not found'], 404);
        }
        return response()->json($match);
    }

    // Update status
    public function updateStatus(Request $request, $id)
    {
        $match = CricketMatch::find($id);
        if (!$match) {
            return response()->json(['message' => 'Match not found'], 404);
        }
        $match->status = $request->status;
        $match->save();
        return response()->json(['message' => 'Status updated!', 'match' => $match]);
    }

    // Switch innings
    public function switchInnings(Request $request, $id)
    {
        $match = CricketMatch::with('score')->find($id);

        if (!$match) {
            return response()->json(['message' => 'Match not found'], 404);
        }

        if ($match->current_innings == 1) {
            // Save 1st innings
            $match->first_innings_score        = $match->score->runs;
            $match->first_innings_wickets      = $match->score->wickets;
            $match->first_innings_overs        = $match->score->overs;
            $match->first_innings_batting_team = $match->score->batting_team;
            $match->target                     = $match->score->runs + 1;
            $match->current_innings            = 2;

            // Reset current players
            $match->current_striker_id    = null;
            $match->current_nonstriker_id = null;
            $match->current_bowler_id     = null;
            $match->save();

            // Determine 2nd innings batting team
            $battingTeam = $request->batting_team
                ?? ($match->score->batting_team === $match->team1
                    ? $match->team2
                    : $match->team1);

            // Reset score
            $match->score->update([
                'runs'         => 0,
                'wickets'      => 0,
                'overs'        => 0.0,
                'batting_team' => $battingTeam,
                'last_action'  => '2nd Innings started!',
            ]);

            return response()->json([
                'message'     => '2nd Innings started!',
                'target'      => $match->target,
                'batting_team' => $battingTeam,
                'match'       => $match->fresh('score'),
            ]);
        }

        return response()->json(['message' => 'Already in 2nd innings!'], 400);
    }
}