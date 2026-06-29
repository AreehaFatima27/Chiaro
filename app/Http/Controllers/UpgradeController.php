<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UpgradeController extends Controller
{
    /**
     * Show the upgrade page (pricing).
     */
    public function show()
    {
        $user = Auth::user();
        return view('upgrade', ['user' => $user]);
    }

    /**
     * Simulate upgrade — flip the is_premium flag.
     * In production this would integrate with a payment gateway.
     */
    public function activate(Request $request)
    {
        $userId = Auth::id();

        DB::update("UPDATE users SET is_premium = TRUE WHERE user_id = ?", [$userId]);

        return redirect()->route('upgrade')->with('success', '⭐ Welcome to Premium! You now appear on the recruiter Verified Bench.');
    }

    /**
     * Demo: cancel premium (flip flag back).
     */
    public function cancel(Request $request)
    {
        $userId = Auth::id();

        DB::update("UPDATE users SET is_premium = FALSE WHERE user_id = ?", [$userId]);

        return redirect()->route('upgrade')->with('success', 'Premium cancelled. You will no longer appear on the recruiter bench.');
    }
}