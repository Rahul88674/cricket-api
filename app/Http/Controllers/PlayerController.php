<?php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\BattingStat;
use App\Models\BowlingStat;
use App\Models\CricketMatch;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    // Add player to match
    public function addPlayer(Request $request, $matchId)
    {
        $this->validate($request, [
            'name' => 'required|string',
            'team' => 'required|string',
            'role' => 'required|in:batsman,bowler,allrounder,wicketkeeper',
        ]);

        $player = Player::create([
            'match_id' => $matchId,
            'name'     => $request->name,
            'team'     => $request->team,
            'role'     => $request->role,
        ]);

        return response()->json([
            'message' => 'Player added!',
            'player'  => $player,
        ], 201);
    }

    // Get all players by match
    public function getPlayers($matchId)
    {
        $players = Player::where('match_id', $matchId)
            ->with(['battingStats', 'bowlingStats'])
            ->get();

        return response()->json($players);
    }

    // Get full scorecard
    public function getScorecard($matchId)
    {
        $match = CricketMatch::with([
            'striker',
            'nonStriker',
            'bowler'
        ])->find($matchId);

        $batting = BattingStat::where('match_id', $matchId)
            ->with('player')
            ->orderBy('innings')
            ->orderBy('id')
            ->get();

        $bowling = BowlingStat::where('match_id', $matchId)
            ->with('player')
            ->orderBy('innings')
            ->orderBy('id')
            ->get();

        return response()->json([
            'batting'          => $batting,
            'bowling'          => $bowling,
            'current_striker'  => $match->striker,
            'current_nonstriker' => $match->nonStriker,
            'current_bowler'   => $match->bowler,
        ]);
    }

    // Set openers + opening bowler (start of innings)
    public function startInnings(Request $request, $matchId)
    {
        $this->validate($request, [
            'striker_id'    => 'required|integer',
            'nonstriker_id' => 'required|integer',
            'bowler_id'     => 'required|integer',
        ]);

        $match   = CricketMatch::find($matchId);
        $innings = $match->current_innings;

        // Set current players in match
        $match->update([
            'current_striker_id'    => $request->striker_id,
            'current_nonstriker_id' => $request->nonstriker_id,
            'current_bowler_id'     => $request->bowler_id,
        ]);

        // Create batting stats for striker
        $this->ensureBattingStat($matchId, $request->striker_id, $innings, true, true);

        // Create batting stats for non-striker
        $this->ensureBattingStat($matchId, $request->nonstriker_id, $innings, true, false);

        // Create bowling stats for bowler
        $this->ensureBowlingStat($matchId, $request->bowler_id, $innings, true);

        return response()->json([
            'message' => 'Innings started!',
            'match'   => $match->fresh(['striker', 'nonStriker', 'bowler']),
        ]);
    }

    // Set new bowler (after each over)
    public function setBowler(Request $request, $matchId)
    {
        $this->validate($request, [
            'bowler_id' => 'required|integer',
        ]);

        $match   = CricketMatch::find($matchId);
        $innings = $match->current_innings;

        // Reset previous bowler
        BowlingStat::where('match_id', $matchId)
            ->where('innings', $innings)
            ->update(['is_bowling' => false]);

        // Set new bowler
        $match->update(['current_bowler_id' => $request->bowler_id]);

        // Ensure bowling stat exists
        $this->ensureBowlingStat($matchId, $request->bowler_id, $innings, true);

        return response()->json([
            'message' => 'Bowler changed!',
            'match'   => $match->fresh(['striker', 'nonStriker', 'bowler']),
        ]);
    }

    // Set new batsman (after wicket)
    public function setNewBatsman(Request $request, $matchId)
    {
        $this->validate($request, [
            'batsman_id' => 'required|integer',
        ]);

        $match   = CricketMatch::find($matchId);
        $innings = $match->current_innings;

        // New batsman comes as striker
        $match->update(['current_striker_id' => $request->batsman_id]);

        // Create batting stat for new batsman
        $this->ensureBattingStat($matchId, $request->batsman_id, $innings, true, true);

        // Update old striker is_striker to false
        BattingStat::where('match_id', $matchId)
            ->where('innings', $innings)
            ->where('player_id', '!=', $request->batsman_id)
            ->where('is_striker', true)
            ->update(['is_striker' => false]);

        return response()->json([
            'message' => 'New batsman set!',
            'match'   => $match->fresh(['striker', 'nonStriker', 'bowler']),
        ]);
    }

    // Swap striker and non-striker (after odd runs or end of over)
    public function swapBatsmen($matchId)
    {
        // $match = CricketMatch::find($matchId);
        $match = CricketMatch::find($matchId);
        if (!$match) {
            return response()->json(['message' => 'Match not found'], 404);
        }

        $striker    = $match->current_striker_id;
        $nonStriker = $match->current_nonstriker_id;

        $match->update([
            'current_striker_id'    => $nonStriker,
            'current_nonstriker_id' => $striker,
        ]);

        // Update is_striker flags
        $innings = $match->current_innings;

        BattingStat::where('match_id', $matchId)
            ->where('innings', $innings)
            ->where('player_id', $nonStriker)
            ->update(['is_striker' => true]);

        BattingStat::where('match_id', $matchId)
            ->where('innings', $innings)
            ->where('player_id', $striker)
            ->update(['is_striker' => false]);

        return response()->json([
            'message' => 'Batsmen swapped!',
            'match'   => $match->fresh(['striker', 'nonStriker', 'bowler']),
        ]);
    }

    // Helper — ensure batting stat exists
    private function ensureBattingStat($matchId, $playerId, $innings, $isBatting, $isStriker)
    {
        $stat = BattingStat::where('match_id', $matchId)
            ->where('player_id', $playerId)
            ->where('innings', $innings)
            ->first();

        if (!$stat) {
            BattingStat::create([
                'match_id'   => $matchId,
                'player_id'  => $playerId,
                'innings'    => $innings,
                'is_batting' => $isBatting,
                'is_striker' => $isStriker,
            ]);
        } else {
            $stat->update([
                'is_batting' => $isBatting,
                'is_striker' => $isStriker,
            ]);
        }
    }

    // Helper — ensure bowling stat exists
    private function ensureBowlingStat($matchId, $playerId, $innings, $isBowling)
    {
        $stat = BowlingStat::where('match_id', $matchId)
            ->where('player_id', $playerId)
            ->where('innings', $innings)
            ->first();

        if (!$stat) {
            BowlingStat::create([
                'match_id'   => $matchId,
                'player_id'  => $playerId,
                'innings'    => $innings,
                'is_bowling' => $isBowling,
            ]);
        } else {
            $stat->update(['is_bowling' => $isBowling]);
        }
    }
}