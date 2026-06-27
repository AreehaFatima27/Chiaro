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

    public function allUsers()
    {
        $users = DB::select("
            SELECT u.user_id, u.full_name, u.email, u.role, u.status, u.company_name, u.created_at,
                   (SELECT COUNT(*) FROM user_skills WHERE user_id = u.user_id) AS skill_count,
                   (SELECT COUNT(*) FROM applications WHERE user_id = u.user_id) AS app_count
            FROM users u
            ORDER BY u.created_at DESC
        ");

        return view('admin.users', ['users' => $users]);
    }

    public function allJobs()
    {
        $jobs = DB::select("
            SELECT j.job_id, j.title, j.company, j.location, j.job_type, j.posted_at, j.is_active,
                   u.full_name AS recruiter_name,
                   (SELECT COUNT(*) FROM applications WHERE job_id = j.job_id) AS app_count,
                   (SELECT COUNT(*) FROM job_skills WHERE job_id = j.job_id) AS skill_count
            FROM jobs j
            LEFT JOIN users u ON j.recruiter_id = u.user_id
            ORDER BY j.posted_at DESC
        ");

        return view('admin.jobs', ['jobs' => $jobs]);
    }

    public function allApplications()
    {
        $applications = DB::select("
            SELECT a.application_id, a.match_percentage, a.status, a.applied_at,
                   u.full_name AS applicant_name, u.email AS applicant_email,
                   j.title AS job_title, j.company AS job_company, j.location AS job_location
            FROM applications a
            JOIN users u ON a.user_id = u.user_id
            JOIN jobs j ON a.job_id = j.job_id
            ORDER BY a.applied_at DESC
        ");

        return view('admin.applications', ['applications' => $applications]);
    }
}