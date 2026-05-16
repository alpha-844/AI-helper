<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Prediction;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with platform statistics.
     */
    public function index(): View
    {
        $totalUsers       = User::count();
        $totalPredictions = Prediction::count();
        $users            = User::orderByDesc('created_at')->paginate(20);

        return view('admin.index', compact('totalUsers', 'totalPredictions', 'users'));
    }
}
