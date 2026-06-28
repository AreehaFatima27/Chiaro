<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RecruiterController extends Controller
{
    public function showRegister()
    {
        return view('recruiter.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name'    => 'required|string|max:100',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'company_name' => 'required|string|max:150',
        ]);

        User::create([
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role'          => 'recruiter',
            'status'        => 'pending',
            'company_name'  => $validated['company_name'],
        ]);

        return redirect()->route('login')->with(
            'success',
            'Recruiter account created! An admin will review and approve your account shortly.'
        );
    }

    public function dashboard()
    {
        $user = Auth::user();

        $jobs = DB::select("
            SELECT j.job_id, j.title, j.location, j.job_type, j.posted_at,
                   (SELECT COUNT(*) FROM applications WHERE job_id = j.job_id) AS app_count
            FROM jobs j
            WHERE j.recruiter_id = ?
            ORDER BY j.posted_at DESC
        ", [$user->user_id]);

        $totalJobs = count($jobs);
        $totalApps = array_sum(array_column($jobs, 'app_count'));

        return view('recruiter.dashboard', [
            'jobs'      => $jobs,
            'name'      => $user->full_name,
            'company'   => $user->company_name,
            'totalJobs' => $totalJobs,
            'totalApps' => $totalApps,
        ]);
    }

    public function showPostJob()
    {
        $skills = DB::select("
            SELECT skill_id, skill_name, category
            FROM skills
            ORDER BY category, skill_name
        ");

        $skillsByCategory = collect($skills)->groupBy('category');

        return view('recruiter.post_job', ['skillsByCategory' => $skillsByCategory]);
    }

    public function postJob(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:150',
            'location'     => 'required|string|max:100',
            'job_type'     => 'required|in:Full-time,Part-time,Internship,Remote',
            'description'  => 'required|string',
            'skill_ids'    => 'required|array|min:1',
            'skill_ids.*'  => 'integer|exists:skills,skill_id',
        ]);

        $user = Auth::user();

        $jobId = DB::table('jobs')->insertGetId([
            'title'        => $validated['title'],
            'company'      => $user->company_name,
            'description'  => $validated['description'],
            'location'     => $validated['location'],
            'job_type'     => $validated['job_type'],
            'is_active'    => true,
            'recruiter_id' => $user->user_id,
            'posted_at'    => now(),
        ], 'job_id');

        foreach ($validated['skill_ids'] as $skillId) {
            DB::insert("
                INSERT INTO job_skills (job_id, skill_id, is_required)
                VALUES (?, ?, true)
                ON CONFLICT (job_id, skill_id) DO NOTHING
            ", [$jobId, $skillId]);
        }

        return redirect()->route('recruiter.dashboard')->with('success', 'Job posted successfully!');
    }
    /**
 * Show the Verified Bench — pre-matched candidates for a specific job
 */
public function bench($jobId, \App\Services\MatchService $matchService)
{
    $user = Auth::user();

    // Get the job
    $job = $matchService->getJobById($jobId);

    if (!$job) {
        abort(404, 'Job not found');
    }

    // Verify this job belongs to the logged-in recruiter
    if ($job['recruiter_id'] !== $user->user_id) {
        abort(403, 'You can only view bench for your own jobs');
    }

    // Get matched candidates (reverse matching)
    $candidates = $matchService->getCandidatesForJob($jobId, 30); // 30% minimum match

    return view('recruiter.bench', [
        'job'        => $job,
        'candidates' => $candidates,
    ]);
}
/**
 * Show all applications for a specific job posted by this recruiter
 */
public function applications($jobId)
{
    $user = Auth::user();

    // Verify the job belongs to this recruiter
    $job = DB::select("SELECT job_id, title, recruiter_id FROM jobs WHERE job_id = ?", [$jobId]);

    if (empty($job)) {
        abort(404, 'Job not found');
    }

    if ($job[0]->recruiter_id !== $user->user_id) {
        abort(403, 'You can only review applications for your own jobs');
    }

    // Get all applications for this job with applicant details
    $applications = DB::select("
        SELECT a.application_id, a.match_percentage, a.status, a.applied_at,
               u.user_id, u.full_name, u.email
        FROM applications a
        JOIN users u ON a.user_id = u.user_id
        WHERE a.job_id = ?
        ORDER BY a.match_percentage DESC, a.applied_at DESC
    ", [$jobId]);

    return view('recruiter.applications', [
        'job'          => $job[0],
        'applications' => $applications,
    ]);
}

/**
 * Update application status (accept/reject/reviewed)
 */
public function updateApplicationStatus(Request $request, $applicationId)
{
    $validated = $request->validate([
        'status' => 'required|in:reviewed,accepted,rejected',
    ]);

    $user = Auth::user();

    // Verify this application belongs to a job posted by this recruiter
    $check = DB::select("
        SELECT a.application_id, j.job_id
        FROM applications a
        JOIN jobs j ON a.job_id = j.job_id
        WHERE a.application_id = ? AND j.recruiter_id = ?
    ", [$applicationId, $user->user_id]);

    if (empty($check)) {
        abort(403, 'You cannot update this application');
    }

    DB::update("UPDATE applications SET status = ? WHERE application_id = ?", [
        $validated['status'], $applicationId
    ]);

    return back()->with('success', "Application marked as {$validated['status']}.");
}
}