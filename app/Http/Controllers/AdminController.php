<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingRecruiters = DB::select("
            SELECT COUNT(*) AS c FROM users WHERE role = 'recruiter' AND status = 'pending'
        ")[0]->c;

        $totalUsers = DB::select("SELECT COUNT(*) AS c FROM users")[0]->c;
        $totalJobs = DB::select("SELECT COUNT(*) AS c FROM jobs")[0]->c;
        $totalApps = DB::select("SELECT COUNT(*) AS c FROM applications")[0]->c;

        return view('admin.dashboard', compact('pendingRecruiters', 'totalUsers', 'totalJobs', 'totalApps'));
    }

    public function pendingRecruiters()
    {
        $recruiters = DB::select("
            SELECT user_id, full_name, email, company_name, created_at
            FROM users
            WHERE role = 'recruiter' AND status = 'pending'
            ORDER BY created_at ASC
        ");

        return view('admin.recruiters', ['recruiters' => $recruiters]);
    }

    public function approveRecruiter($userId)
    {
        DB::update("UPDATE users SET status = 'active' WHERE user_id = ? AND role = 'recruiter'", [$userId]);
        return redirect()->route('admin.recruiters')->with('success', 'Recruiter approved.');
    }

    public function rejectRecruiter($userId)
    {
        DB::update("UPDATE users SET status = 'rejected' WHERE user_id = ? AND role = 'recruiter'", [$userId]);
        return redirect()->route('admin.recruiters')->with('success', 'Recruiter rejected.');
    }
}