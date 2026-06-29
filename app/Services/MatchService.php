<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class MatchService
{
    /**
     * Calculate match data for a user against a specific job.
     *
     * Returns:
     * - match_percentage (float)
     * - matched_skills (array of skill names user has that job needs)
     * - missing_skills (array of skill names job needs that user lacks)
     * - required_skills (array of all skill names the job requires)
     */
    public function getMatch($userId, $jobId)
    {
        // Get all skills the user has (skill_id => skill_name)
        $userSkills = DB::select("
            SELECT s.skill_id, s.skill_name
            FROM user_skills us
            JOIN skills s ON us.skill_id = s.skill_id
            WHERE us.user_id = ?
        ", [$userId]);

        $userSkillIds = collect($userSkills)->pluck('skill_id')->toArray();

        // Get all skills this job requires
        $jobSkills = DB::select("
            SELECT s.skill_id, s.skill_name, js.is_required
            FROM job_skills js
            JOIN skills s ON js.skill_id = s.skill_id
            WHERE js.job_id = ?
        ", [$jobId]);

        if (empty($jobSkills)) {
            return [
                'match_percentage' => 0,
                'matched_skills'   => [],
                'missing_skills'   => [],
                'required_skills'  => [],
            ];
        }

        $matched = [];
        $missing = [];
        $required = [];

        foreach ($jobSkills as $skill) {
            $required[] = $skill->skill_name;
            if (in_array($skill->skill_id, $userSkillIds)) {
                $matched[] = $skill->skill_name;
            } else {
                $missing[] = $skill->skill_name;
            }
        }

        $matchPercentage = round((count($matched) / count($jobSkills)) * 100, 1);

        return [
            'match_percentage' => $matchPercentage,
            'matched_skills'   => $matched,
            'missing_skills'   => $missing,
            'required_skills'  => $required,
        ];
    }

    /**
     * Get all jobs ranked by match percentage for a given user.
     * Returns an array of jobs with their match data attached.
     */
    public function getAllMatches($userId)
    {
        // Get all active jobs
        $jobs = DB::select("
            SELECT job_id, title, company, location, job_type
            FROM jobs
            WHERE is_active = TRUE
            ORDER BY posted_at DESC
        ");

        $results = [];
        foreach ($jobs as $job) {
            $matchData = $this->getMatch($userId, $job->job_id);

            $results[] = [
                'job_id'           => $job->job_id,
                'title'            => $job->title,
                'company'          => $job->company,
                'location'         => $job->location,
                'job_type'         => $job->job_type,
                'match_percentage' => $matchData['match_percentage'],
                'matched_skills'   => $matchData['matched_skills'],
                'missing_skills'   => $matchData['missing_skills'],
            ];
        }

        // Sort by match percentage (highest first)
        usort($results, function ($a, $b) {
            return $b['match_percentage'] <=> $a['match_percentage'];
        });

        return $results;
    }
    /**
 * Get full job details by ID, including match data for the user.
 */
public function getJobWithMatch($userId, $jobId)
{
    $jobs = DB::select("
        SELECT job_id, title, company, location, job_type, description, posted_at
        FROM jobs
        WHERE job_id = ?
    ", [$jobId]);

    if (empty($jobs)) {
        return null;
    }

    $job = (array) $jobs[0];
    $match = $this->getMatch($userId, $jobId);

    return array_merge($job, $match);
}

/**
 * Check if user has already applied to this job.
 */
public function hasApplied($userId, $jobId)
{
    $result = DB::select("
        SELECT application_id FROM applications
        WHERE user_id = ? AND job_id = ?
        LIMIT 1
    ", [$userId, $jobId]);

    return !empty($result);
}
/**
 * REVERSE MATCHING: Find all candidates matched to a specific job.
 * This powers the Verified Bench feature.
 * Returns candidates ranked by match percentage (highest first).
 */
public function getCandidatesForJob($jobId, $minMatchPercentage = 30)
{
    // Get all skills this job requires
    $jobSkills = DB::select("
        SELECT s.skill_id, s.skill_name
        FROM job_skills js
        JOIN skills s ON js.skill_id = s.skill_id
        WHERE js.job_id = ?
    ", [$jobId]);

    if (empty($jobSkills)) {
        return [];
    }

    $jobSkillIds = collect($jobSkills)->pluck('skill_id')->toArray();
    $totalRequired = count($jobSkillIds);

    // Get all jobseekers (active, not admin/recruiter)
    $candidates = DB::select("
        SELECT user_id, full_name, email, created_at
        FROM users
        WHERE role = 'jobseeker' AND status = 'active' AND is_premium = TRUE
    ");

    $results = [];

    foreach ($candidates as $candidate) {
        // Get this candidate's skills
        $candidateSkills = DB::select("
            SELECT s.skill_id, s.skill_name, us.proficiency_level
            FROM user_skills us
            JOIN skills s ON us.skill_id = s.skill_id
            WHERE us.user_id = ?
        ", [$candidate->user_id]);

        if (empty($candidateSkills)) continue; // Skip users with no skills

        $candidateSkillIds = collect($candidateSkills)->pluck('skill_id')->toArray();

        // Find overlap
        $matched = [];
        $missing = [];
        foreach ($jobSkills as $skill) {
            if (in_array($skill->skill_id, $candidateSkillIds)) {
                $matched[] = $skill->skill_name;
            } else {
                $missing[] = $skill->skill_name;
            }
        }

        $matchPercentage = round((count($matched) / $totalRequired) * 100, 1);

        // Only include candidates above the threshold
        if ($matchPercentage < $minMatchPercentage) continue;

        $results[] = [
            'user_id'          => $candidate->user_id,
            'full_name'        => $candidate->full_name,
            'email'            => $candidate->email,
            'created_at'       => $candidate->created_at,
            'match_percentage' => $matchPercentage,
            'matched_skills'   => $matched,
            'missing_skills'   => $missing,
            'total_skills'     => count($candidateSkills),
        ];
    }

    // Sort by match percentage (highest first)
    usort($results, function ($a, $b) {
        return $b['match_percentage'] <=> $a['match_percentage'];
    });

    return $results;
}

/**
 * Get job details by ID (for the bench page header)
 */
public function getJobById($jobId)
{
    $jobs = DB::select("
        SELECT job_id, title, company, location, job_type, description, recruiter_id
        FROM jobs
        WHERE job_id = ?
    ", [$jobId]);

    return !empty($jobs) ? (array) $jobs[0] : null;
}
}