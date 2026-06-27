<?php

namespace App\Http\Controllers;

use App\Services\MatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    protected $matchService;

    public function __construct(MatchService $matchService)
    {
        $this->matchService = $matchService;
    }

    public function show($jobId)
    {
        $userId = Auth::id();
        $job = $this->matchService->getJobWithMatch($userId, $jobId);

        if (!$job) {
            abort(404, 'Job not found');
        }

        $hasApplied = $this->matchService->hasApplied($userId, $jobId);

        return view('job_detail', [
            'job'        => $job,
            'hasApplied' => $hasApplied,
        ]);
    }

    public function apply($jobId)
    {
        $userId = Auth::id();

        // Already applied? Don't duplicate.
        if ($this->matchService->hasApplied($userId, $jobId)) {
            return redirect()->route('jobs.show', $jobId)
                ->with('info', 'You have already applied to this job.');
        }

        // Get match data so we can store match_percentage at apply time
        $matchData = $this->matchService->getMatch($userId, $jobId);

        DB::insert("
            INSERT INTO applications (user_id, job_id, match_percentage, status, applied_at)
            VALUES (?, ?, ?, 'pending', NOW())
        ", [$userId, $jobId, $matchData['match_percentage']]);

        return redirect()->route('jobs.show', $jobId)
            ->with('success', 'Application submitted! Recruiters can now see your profile.');
    }
}