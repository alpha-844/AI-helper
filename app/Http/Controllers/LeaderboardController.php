<?php

// namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
// use App\Models\User;
// use App\Models\Prediction;
// use App\Enums\PredictionResult;
// use App\Enums\UserRole;
// use Illuminate\Http\JsonResponse;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;

// class LeaderboardController extends Controller
// {
//     /**
//      * Get leaderboard data
//      */
//     public function getLeaderboard(): JsonResponse
//     {
//         try {
//             $leaderboardData = User::query()
//                 ->select([
//                     'users.id',
//                     'users.username',
//                     'users.profile_pic_path',
//                     'users.total_points',
//                     DB::raw('COUNT(predictions.id) AS total_predictions'),
//                     DB::raw('COALESCE(SUM(CASE WHEN predictions.result = ? THEN 1 ELSE 0 END), 0) AS exact_scores'),
//                     DB::raw('COALESCE(SUM(CASE WHEN predictions.result = ? THEN 1 ELSE 0 END), 0) AS correct_results'),
//                     DB::raw('ROUND(COALESCE(SUM(CASE WHEN predictions.result IN (?, ?) THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(predictions.id), 0), 0), 1) AS accuracy')
//                 ])
//                 ->leftJoin('predictions', 'users.id', '=', 'predictions.user_id')
//                 ->where('users.role', '!=', UserRole::ADMIN->value)
//                 ->groupBy('users.id', 'users.username', 'users.profile_pic_path', 'users.total_points')
//                 ->orderBy('users.total_points', 'DESC')
//                 ->orderBy('exact_scores', 'DESC')
//                 ->orderBy('correct_results', 'DESC')
//                 ->limit(50)
//                 ->get();

//             return response()->json([
//                 'success' => true,
//                 'data' => $leaderboardData
//             ]);
//         } catch (\Exception $e) {
//             Log::error('Leaderboard error: ' . $e->getMessage());
            
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to load leaderboard'
//             ], 500);
//         }
//     }
// }

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Enums\PredictionResult;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    
    public function getLeaderboard(): View
    {
        try {
            $sql = "
                SELECT 
                    u.id,
                    u.username,
                    u.profile_pic_path,
                    u.total_points,
                    COUNT(p.id) AS total_predictions,
                    COALESCE(
                        SUM(CASE WHEN p.result = ? THEN 1 ELSE 0 END),
                        0
                    ) AS exact_scores,
                    COALESCE(
                        SUM(CASE WHEN p.result = ? THEN 1 ELSE 0 END),
                        0
                    ) AS correct_results,
                    ROUND(
                        COALESCE(
                            SUM(CASE WHEN p.result IN (?, ?) THEN 1 ELSE 0 END) * 100.0 /
                            NULLIF(COUNT(p.id), 0),
                            0
                        ),
                        1
                    ) AS accuracy
                FROM users u
                LEFT JOIN predictions p 
                    ON u.id = p.user_id
                WHERE u.role != ?
                GROUP BY 
                    u.id,
                    u.username,
                    u.profile_pic_path,
                    u.total_points
                ORDER BY 
                    u.total_points DESC,
                    exact_scores DESC,
                    correct_results DESC
                LIMIT 50
            ";

            $leaderboardData = DB::select($sql, [
                PredictionResult::EXACT_SCORE->value,
                PredictionResult::CORRECT_RESULT->value,
                PredictionResult::EXACT_SCORE->value,
                PredictionResult::CORRECT_RESULT->value,
                UserRole::ADMIN->value
            ]);

            return view('leaderboard.index', [
                'leaderboard' => $leaderboardData,
            ]);

        } catch (\Exception $e) {
            Log::error('Leaderboard error: ' . $e->getMessage());
            return view('leaderboard.index', [
                'error' => 'Failed to load leaderboard. Please try again later.'
            ]);

        }
    }
}