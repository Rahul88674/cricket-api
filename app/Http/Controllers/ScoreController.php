<?php

namespace App\Http\Controllers;

use App\Models\Score;
use App\Models\CricketMatch;
use App\Models\BallByBall;
use App\Models\BattingStat;
use App\Models\BowlingStat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScoreController extends Controller
{
    // public function updateScore(Request $request, $matchId)
    // {
    //     $this->validate($request, [
    //         'runs'         => 'required|integer',
    //         'wickets'      => 'required|integer',
    //         'overs'        => 'required|numeric',
    //         'batting_team' => 'required|string',
    //         'last_action'  => 'nullable|string',
    //         'ball'         => 'nullable|array',
    //     ]);

    //     $score = Score::where('match_id', $matchId)->first();
    //     $match = CricketMatch::find($matchId);

    //     if (!$score || !$match) {
    //         return response()->json(['message' => 'Match not found'], 404);
    //     }

    //     $ball       = $request->ball ?? [];
    //     $runsScored = $ball['runs_scored'] ?? 0;
    //     $isWicket   = $ball['is_wicket']   ?? false;
    //     $isFour     = $ball['is_four']      ?? false;
    //     $isSix      = $ball['is_six']       ?? false;
    //     $ballNum    = $ball['ball_number']  ?? 0;
    //     $innings    = $match->current_innings;

    //     // Check winner before updating
    //     if ($innings == 2 && $match->target) {
    //         $newRuns = $request->runs;
    //         if ($newRuns >= $match->target) {
    //             // Winner!
    //             $score->update([
    //                 'runs'         => $newRuns,
    //                 'wickets'      => $request->wickets,
    //                 'overs'        => $request->overs,
    //                 'batting_team' => $request->batting_team,
    //                 'last_action'  => '🏆 ' . $match->score->batting_team . ' won the match!',
    //             ]);

    //             $match->update(['status' => 'completed']);

    //             $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());

    //             return response()->json([
    //                 'message' => 'Match completed!',
    //                 'winner'  => $request->batting_team,
    //                 'score'   => $score->fresh(),
    //                 'match_completed' => true,
    //             ]);
    //         }
    //     }

    //     // Update match score
    //     $score->update([
    //         'runs'         => $request->runs,
    //         'wickets'      => $request->wickets,
    //         'overs'        => $request->overs,
    //         'batting_team' => $request->batting_team,
    //         'last_action'  => $request->last_action,
    //     ]);

    //     // Auto update batting stats for striker
    //     if ($match->current_striker_id) {
    //         $battingStat = BattingStat::where('match_id', $matchId)
    //             ->where('player_id', $match->current_striker_id)
    //             ->where('innings', $innings)
    //             ->first();

    //         if ($battingStat) {
    //             $battingStat->increment('balls');
    //             if ($runsScored > 0) $battingStat->increment('runs', $runsScored);
    //             if ($isFour)         $battingStat->increment('fours');
    //             if ($isSix)          $battingStat->increment('sixes');
    //             if ($isWicket) {
    //                 $battingStat->update([
    //                     'is_out'     => true,
    //                     'is_batting' => false,
    //                     'is_striker' => false,
    //                 ]);
    //             }
    //         }
    //     }

    //     // Auto update bowling stats
    //     if ($match->current_bowler_id) {
    //         $bowlingStat = BowlingStat::where('match_id', $matchId)
    //             ->where('player_id', $match->current_bowler_id)
    //             ->where('innings', $innings)
    //             ->first();

    //         if ($bowlingStat) {
    //             $bowlingStat->increment('balls_bowled');
    //             $bowlingStat->increment('runs_given', $runsScored);
    //             if ($isWicket) $bowlingStat->increment('wickets');

    //             $ballsBowled    = $bowlingStat->fresh()->balls_bowled;
    //             $completedOvers = intdiv($ballsBowled, 6);
    //             $remainingBalls = $ballsBowled % 6;
    //             $bowlingStat->update([
    //                 'overs' => (float)"$completedOvers.$remainingBalls"
    //             ]);
    //         }
    //     }

    //     // Save ball by ball
    //     if (!empty($ball)) {
    //         BallByBall::create([
    //             'match_id'    => $matchId,
    //             'over_number' => $ball['over_number'] ?? 0,
    //             'ball_number' => $ballNum,
    //             'runs_scored' => $runsScored,
    //             'is_wicket'   => $isWicket,
    //             'is_four'     => $isFour,
    //             'is_six'      => $isSix,
    //             'action_text' => $request->last_action ?? '',
    //         ]);
    //     }

    //     // Strike rotation on odd runs
    //     if (!$isWicket && $runsScored % 2 !== 0) {
    //         $this->swapBatsmen($match);
    //         $match = $match->fresh();
    //     }

    //     // End of over (ball 6)
    //     $overCompleted = ($ballNum == 6);
    //     if ($overCompleted) {
    //         // Swap batsmen at end of over
    //         $this->swapBatsmen($match);
    //         $match = $match->fresh();

    //         // Reset bowler is_bowling
    //         BowlingStat::where('match_id', $matchId)
    //             ->where('innings', $innings)
    //             ->update(['is_bowling' => false]);

    //         $match->update(['current_bowler_id' => null]);

    //         $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh(), true);

    //         return response()->json([
    //             'message'        => 'Over completed! Please select new bowler.',
    //             'score'          => $score->fresh(),
    //             'over_completed' => true,
    //         ]);
    //     }

    //     $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());

    //     return response()->json([
    //         'message' => 'Score updated!',
    //         'score'   => $score->fresh(),
    //     ]);
    // }

    public function updateScore(Request $request, $matchId)
{
    $this->validate($request, [
        'runs'         => 'required|integer',
        'wickets'      => 'required|integer',
        'overs'        => 'required|numeric',
        'batting_team' => 'required|string',
        'last_action'  => 'nullable|string',
        'ball'         => 'nullable|array',
    ]);

    $score = Score::where('match_id', $matchId)->first();
    $match = CricketMatch::find($matchId);

    if (!$score || !$match) {
        return response()->json(['message' => 'Match not found'], 404);
    }

    // Block if match completed
    if ($match->status === 'completed') {
        return response()->json([
            'message'   => 'Match is already completed!',
            'blocked'   => true,
        ], 400);
    }

    $ball       = $request->ball ?? [];
    $runsScored = $ball['runs_scored'] ?? 0;
    $isWicket   = $ball['is_wicket']   ?? false;
    $isFour     = $ball['is_four']      ?? false;
    $isSix      = $ball['is_six']       ?? false;
    $ballNum    = $ball['ball_number']  ?? 0;
    $innings    = $match->current_innings;
    $totalOvers = $match->total_overs;

    // Check winner (2nd innings target reached)
    if ($innings == 2 && $match->target) {
        $newRuns = $request->runs;
        if ($newRuns >= $match->target) {
            $score->update([
                'runs'         => $newRuns,
                'wickets'      => $request->wickets,
                'overs'        => $request->overs,
                'batting_team' => $request->batting_team,
                'last_action'  => '🏆 ' . $request->batting_team . ' won the match!',
            ]);

            // Update batting stats
            if ($match->current_striker_id) {
                $battingStat = BattingStat::where('match_id', $matchId)
                    ->where('player_id', $match->current_striker_id)
                    ->where('innings', $innings)
                    ->first();
                if ($battingStat) {
                    $battingStat->increment('balls');
                    if ($runsScored > 0) $battingStat->increment('runs', $runsScored);
                    if ($isFour) $battingStat->increment('fours');
                    if ($isSix)  $battingStat->increment('sixes');
                }
            }

            // Update bowling stats
            if ($match->current_bowler_id) {
                $bowlingStat = BowlingStat::where('match_id', $matchId)
                    ->where('player_id', $match->current_bowler_id)
                    ->where('innings', $innings)
                    ->first();
                if ($bowlingStat) {
                    $bowlingStat->increment('balls_bowled');
                    $bowlingStat->increment('runs_given', $runsScored);
                    $ballsBowled    = $bowlingStat->fresh()->balls_bowled;
                    $completedOvers = intdiv($ballsBowled, 6);
                    $remainingBalls = $ballsBowled % 6;
                    $bowlingStat->update([
                        'overs' => (float)"$completedOvers.$remainingBalls"
                    ]);
                }
            }

            // Save ball
            if (!empty($ball)) {
                BallByBall::create([
                    'match_id'    => $matchId,
                    'over_number' => $ball['over_number'] ?? 0,
                    'ball_number' => $ballNum,
                    'runs_scored' => $runsScored,
                    'is_wicket'   => $isWicket,
                    'is_four'     => $isFour,
                    'is_six'      => $isSix,
                    'action_text' => $request->last_action ?? '',
                ]);
            }

            $match->update(['status' => 'completed']);
            $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());

            return response()->json([
                'message'         => '🏆 Match completed!',
                'winner'          => $request->batting_team,
                'score'           => $score->fresh(),
                'match_completed' => true,
            ]);
        }
    }

    // Update score
    $score->update([
        'runs'         => $request->runs,
        'wickets'      => $request->wickets,
        'overs'        => $request->overs,
        'batting_team' => $request->batting_team,
        'last_action'  => $request->last_action,
    ]);

    // Update batting stats
    if ($match->current_striker_id) {
        $battingStat = BattingStat::where('match_id', $matchId)
            ->where('player_id', $match->current_striker_id)
            ->where('innings', $innings)
            ->first();
        if ($battingStat) {
            $battingStat->increment('balls');
            if ($runsScored > 0) $battingStat->increment('runs', $runsScored);
            if ($isFour)         $battingStat->increment('fours');
            if ($isSix)          $battingStat->increment('sixes');
            if ($isWicket) {
                $battingStat->update([
                    'is_out'     => true,
                    'is_batting' => false,
                    'is_striker' => false,
                ]);
            }
        }
    }

    // Update bowling stats
    if ($match->current_bowler_id) {
        $bowlingStat = BowlingStat::where('match_id', $matchId)
            ->where('player_id', $match->current_bowler_id)
            ->where('innings', $innings)
            ->first();
        if ($bowlingStat) {
            $bowlingStat->increment('balls_bowled');
            $bowlingStat->increment('runs_given', $runsScored);
            if ($isWicket) $bowlingStat->increment('wickets');
            $ballsBowled    = $bowlingStat->fresh()->balls_bowled;
            $completedOvers = intdiv($ballsBowled, 6);
            $remainingBalls = $ballsBowled % 6;
            $bowlingStat->update([
                'overs' => (float)"$completedOvers.$remainingBalls"
            ]);
        }
    }

    // Save ball
    if (!empty($ball)) {
        BallByBall::create([
            'match_id'    => $matchId,
            'over_number' => $ball['over_number'] ?? 0,
            'ball_number' => $ballNum,
            'runs_scored' => $runsScored,
            'is_wicket'   => $isWicket,
            'is_four'     => $isFour,
            'is_six'      => $isSix,
            'action_text' => $request->last_action ?? '',
        ]);
    }

    // Strike rotation on odd runs
    if (!$isWicket && $runsScored % 2 !== 0) {
        $this->swapBatsmen($match);
        $match = $match->fresh();
    }

    // Check all wickets down (10 wickets)
    if ($request->wickets >= 10) {
        $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());
        return response()->json([
            'message'          => 'All out! Innings completed!',
            'score'            => $score->fresh(),
            'innings_completed' => true,
            'all_out'          => true,
        ]);
    }

    // Check over completed
    $overCompleted = ($ballNum == 6);
    if ($overCompleted) {
        // Swap batsmen at end of over
        $this->swapBatsmen($match);
        $match = $match->fresh();

        // Reset bowler
        BowlingStat::where('match_id', $matchId)
            ->where('innings', $innings)
            ->update(['is_bowling' => false]);

        $match->update(['current_bowler_id' => null]);

        // Check if all overs completed (1st innings)
        $completedOversCount = intval($request->overs);
        if ($completedOversCount >= $totalOvers) {
            $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());
            return response()->json([
                'message'          => 'All overs completed! Innings done!',
                'score'            => $score->fresh(),
                'innings_completed' => true,
                'overs_completed'  => true,
            ]);
        }

        $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh(), true);

        return response()->json([
            'message'        => 'Over completed! Select new bowler.',
            'score'          => $score->fresh(),
            'over_completed' => true,
        ]);
    }

    $this->triggerSocketUpdate($matchId, $score->fresh(), $match->fresh());

    return response()->json([
        'message' => 'Score updated!',
        'score'   => $score->fresh(),
    ]);
}
    private function swapBatsmen($match)
    {
        $striker    = $match->current_striker_id;
        $nonStriker = $match->current_nonstriker_id;
        $innings    = $match->current_innings;

        $match->update([
            'current_striker_id'    => $nonStriker,
            'current_nonstriker_id' => $striker,
        ]);

        BattingStat::where('match_id', $match->id)
            ->where('innings', $innings)
            ->where('player_id', $nonStriker)
            ->update(['is_striker' => true]);

        BattingStat::where('match_id', $match->id)
            ->where('innings', $innings)
            ->where('player_id', $striker)
            ->update(['is_striker' => false]);
    }

    // private function triggerSocketUpdate($matchId, $score, $match, $overCompleted = false)
    // {
    //     try {
    //         $striker    = $match->current_striker_id
    //             ? \App\Models\Player::find($match->current_striker_id) : null;
    //         $nonStriker = $match->current_nonstriker_id
    //             ? \App\Models\Player::find($match->current_nonstriker_id) : null;
    //         $bowler     = $match->current_bowler_id
    //             ? \App\Models\Player::find($match->current_bowler_id) : null;

    //         // Get live batting stats
    //         $innings     = $match->current_innings;
    //         $strikerStat = $match->current_striker_id
    //             ? BattingStat::where('match_id', $matchId)
    //                 ->where('player_id', $match->current_striker_id)
    //                 ->where('innings', $innings)->first()
    //             : null;

    //         $nonStrikerStat = $match->current_nonstriker_id
    //             ? BattingStat::where('match_id', $matchId)
    //                 ->where('player_id', $match->current_nonstriker_id)
    //                 ->where('innings', $innings)->first()
    //             : null;

    //         $bowlerStat = $match->current_bowler_id
    //             ? BowlingStat::where('match_id', $matchId)
    //                 ->where('player_id', $match->current_bowler_id)
    //                 ->where('innings', $innings)->first()
    //             : null;

    //         Http::post('http://localhost:3000/trigger-score-update', [
    //             'matchId'   => $matchId,
    //             'scoreData' => [
    //                 'match_id'                   => $score->match_id,
    //                 'runs'                       => $score->runs,
    //                 'wickets'                    => $score->wickets,
    //                 'overs'                      => $score->overs,
    //                 'batting_team'               => $score->batting_team,
    //                 'last_action'                => $score->last_action,
    //                 'updated_at'                 => $score->updated_at,
    //                 'current_innings'            => $match->current_innings,
    //                 'target'                     => $match->target,
    //                 'first_innings_score'        => $match->first_innings_score,
    //                 'first_innings_wickets'      => $match->first_innings_wickets,
    //                 'first_innings_overs'        => $match->first_innings_overs,
    //                 'first_innings_batting_team' => $match->first_innings_batting_team,
    //                 'match_status'               => $match->status,
    //                 'over_completed'             => $overCompleted,
    //                 'current_striker'            => $striker ? [
    //                     'name'  => $striker->name,
    //                     'runs'  => $strikerStat->runs  ?? 0,
    //                     'balls' => $strikerStat->balls ?? 0,
    //                     'fours' => $strikerStat->fours ?? 0,
    //                     'sixes' => $strikerStat->sixes ?? 0,
    //                 ] : null,
    //                 'current_nonstriker' => $nonStriker ? [
    //                     'name'  => $nonStriker->name,
    //                     'runs'  => $nonStrikerStat->runs  ?? 0,
    //                     'balls' => $nonStrikerStat->balls ?? 0,
    //                     'fours' => $nonStrikerStat->fours ?? 0,
    //                     'sixes' => $nonStrikerStat->sixes ?? 0,
    //                 ] : null,
    //                 'current_bowler' => $bowler ? [
    //                     'name'      => $bowler->name,
    //                     'overs'     => $bowlerStat->overs      ?? 0,
    //                     'runs'      => $bowlerStat->runs_given ?? 0,
    //                     'wickets'   => $bowlerStat->wickets    ?? 0,
    //                 ] : null,
    //             ]
    //         ]);
    //     } catch (\Exception $e) {
    //         \Log::error('Socket trigger failed: ' . $e->getMessage());
    //     }
    // }
    private function triggerSocketUpdate($matchId, $score, $match, $overCompleted = false)
{
    try {
        $striker    = $match->current_striker_id
            ? \App\Models\Player::find($match->current_striker_id) : null;
        $nonStriker = $match->current_nonstriker_id
            ? \App\Models\Player::find($match->current_nonstriker_id) : null;
        $bowler     = $match->current_bowler_id
            ? \App\Models\Player::find($match->current_bowler_id) : null;

        $innings     = $match->current_innings;
        $strikerStat = $match->current_striker_id
            ? BattingStat::where('match_id', $matchId)
                ->where('player_id', $match->current_striker_id)
                ->where('innings', $innings)->first()
            : null;

        $nonStrikerStat = $match->current_nonstriker_id
            ? BattingStat::where('match_id', $matchId)
                ->where('player_id', $match->current_nonstriker_id)
                ->where('innings', $innings)->first()
            : null;

        $bowlerStat = $match->current_bowler_id
            ? BowlingStat::where('match_id', $matchId)
                ->where('player_id', $match->current_bowler_id)
                ->where('innings', $innings)->first()
            : null;

        $data = [
            'match_id'                   => $score->match_id,
            'runs'                       => $score->runs,
            'wickets'                    => $score->wickets,
            'overs'                      => $score->overs,
            'batting_team'               => $score->batting_team,
            'last_action'                => $score->last_action,
            'updated_at'                 => $score->updated_at,
            'current_innings'            => $match->current_innings,
            'target'                     => $match->target,
            'first_innings_score'        => $match->first_innings_score,
            'first_innings_wickets'      => $match->first_innings_wickets,
            'first_innings_overs'        => $match->first_innings_overs,
            'first_innings_batting_team' => $match->first_innings_batting_team,
            'match_status'               => $match->status,
            'over_completed'             => $overCompleted,
            'current_striker'            => $striker ? [
                'name'  => $striker->name,
                'runs'  => $strikerStat->runs  ?? 0,
                'balls' => $strikerStat->balls ?? 0,
                'fours' => $strikerStat->fours ?? 0,
                'sixes' => $strikerStat->sixes ?? 0,
            ] : null,
            'current_nonstriker' => $nonStriker ? [
                'name'  => $nonStriker->name,
                'runs'  => $nonStrikerStat->runs  ?? 0,
                'balls' => $nonStrikerStat->balls ?? 0,
                'fours' => $nonStrikerStat->fours ?? 0,
                'sixes' => $nonStrikerStat->sixes ?? 0,
            ] : null,
            'current_bowler' => $bowler ? [
                'name'    => $bowler->name,
                'overs'   => $bowlerStat->overs      ?? 0,
                'runs'    => $bowlerStat->runs_given ?? 0,
                'wickets' => $bowlerStat->wickets    ?? 0,
            ] : null,
        ];

        // 🔥 Use Pusher instead of Socket server
        $pusher = new \Pusher\Pusher(
            env('PUSHER_APP_KEY'),
            env('PUSHER_APP_SECRET'),
            env('PUSHER_APP_ID'),
            [
                'cluster' => env('PUSHER_APP_CLUSTER', 'ap2'),
                'useTLS'  => true,
            ]
        );

        $pusher->trigger('match-' . $matchId, 'score-updated', $data);

        \Log::info('Pusher triggered for match: ' . $matchId);

    } catch (\Exception $e) {
        \Log::error('Pusher trigger failed: ' . $e->getMessage());
    }
}

    public function getScore($matchId)
    {
        $score = Score::where('match_id', $matchId)
            ->with('cricketMatch')
            ->first();

        if (!$score) {
            return response()->json(['message' => 'Score not found'], 404);
        }

        return response()->json($score);
    }

    public function getBallByBall($matchId)
    {
        $balls = BallByBall::where('match_id', $matchId)
            ->orderBy('over_number')
            ->orderBy('ball_number')
            ->get()
            ->groupBy('over_number');

        return response()->json($balls);
    }
}