<?php

namespace App\Http\Controllers;

use App\Services\MatchService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $matchService;

    public function __construct(MatchService $matchService)
    {
        $this->matchService = $matchService;
    }

    public function index()
    {
        $user = Auth::user();
        $jobs = $this->matchService->getAllMatches($user->user_id);

        return view('dashboard', [
            'jobs' => $jobs,
            'name' => $user->full_name,
        ]);
    }
}