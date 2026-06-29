<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    /**
     * Show the current user's profile (view + edit form).
     */
    public function index()
    {
        $userId = Auth::id();
        $user   = Auth::user();

        $education = DB::select("
            SELECT education_id, institution, degree, field_of_study,
                   start_year, end_year, is_current, description
            FROM user_education
            WHERE user_id = ?
            ORDER BY start_year DESC, education_id DESC
        ", [$userId]);

        $workHistory = DB::select("
            SELECT work_id, company, job_title,
                   start_date, end_date, is_current, description
            FROM user_work_history
            WHERE user_id = ?
            ORDER BY start_date DESC, work_id DESC
        ", [$userId]);

        return view('profile.index', [
            'user'        => $user,
            'education'   => $education,
            'workHistory' => $workHistory,
        ]);
    }

    /**
     * Update basic profile info (bio, phone, urls).
     */
    public function updateBasic(Request $request)
    {
        $validated = $request->validate([
            'full_name'    => 'required|string|max:100',
            'phone'        => 'nullable|string|max:20',
            'bio'          => 'nullable|string|max:1000',
            'linkedin_url' => 'nullable|url|max:255',
            'github_url'   => 'nullable|url|max:255',
        ]);

        $userId = Auth::id();

        DB::update("
            UPDATE users
            SET full_name = ?, phone = ?, bio = ?, linkedin_url = ?, github_url = ?
            WHERE user_id = ?
        ", [
            $validated['full_name'],
            $validated['phone']        ?? null,
            $validated['bio']          ?? null,
            $validated['linkedin_url'] ?? null,
            $validated['github_url']   ?? null,
            $userId,
        ]);

        return redirect()->route('profile')->with('success', 'Profile updated.');
    }

    /**
     * Add a new education entry.
     */
    public function addEducation(Request $request)
    {
        $validated = $request->validate([
            'institution'    => 'required|string|max:200',
            'degree'         => 'required|string|max:150',
            'field_of_study' => 'nullable|string|max:150',
            'start_year'     => 'required|integer|min:1950|max:2100',
            'end_year'       => 'nullable|integer|min:1950|max:2100',
            'is_current'     => 'nullable|in:1',
            'description'    => 'nullable|string|max:500',
        ]);

        $userId    = Auth::id();
        $isCurrent = isset($validated['is_current']) && $validated['is_current'] == 1;
        $endYear   = $isCurrent ? null : ($validated['end_year'] ?? null);

        DB::insert("
            INSERT INTO user_education
                (user_id, institution, degree, field_of_study, start_year, end_year, is_current, description)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $userId,
            $validated['institution'],
            $validated['degree'],
            $validated['field_of_study'] ?? null,
            $validated['start_year'],
            $endYear,
            $isCurrent,
            $validated['description'] ?? null,
        ]);

        return redirect()->route('profile')->with('success', 'Education added.');
    }

    /**
     * Remove an education entry.
     */
    public function removeEducation($educationId)
    {
        $userId = Auth::id();

        DB::delete("
            DELETE FROM user_education
            WHERE education_id = ? AND user_id = ?
        ", [$educationId, $userId]);

        return redirect()->route('profile')->with('success', 'Education removed.');
    }

    /**
     * Add a new work history entry.
     */
    public function addWork(Request $request)
    {
        $validated = $request->validate([
            'company'     => 'required|string|max:200',
            'job_title'   => 'required|string|max:150',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'is_current'  => 'nullable|in:1',
            'description' => 'nullable|string|max:500',
        ]);

        $userId    = Auth::id();
        $isCurrent = isset($validated['is_current']) && $validated['is_current'] == 1;
        $endDate   = $isCurrent ? null : ($validated['end_date'] ?? null);

        DB::insert("
            INSERT INTO user_work_history
                (user_id, company, job_title, start_date, end_date, is_current, description)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ", [
            $userId,
            $validated['company'],
            $validated['job_title'],
            $validated['start_date'],
            $endDate,
            $isCurrent,
            $validated['description'] ?? null,
        ]);

        return redirect()->route('profile')->with('success', 'Work experience added.');
    }

    /**
     * Remove a work history entry.
     */
    public function removeWork($workId)
    {
        $userId = Auth::id();

        DB::delete("
            DELETE FROM user_work_history
            WHERE work_id = ? AND user_id = ?
        ", [$workId, $userId]);

        return redirect()->route('profile')->with('success', 'Work experience removed.');
    }
}