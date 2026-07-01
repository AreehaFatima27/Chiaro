<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SkillController extends Controller
{
    // Maximum number of skills a user can have
    const MAX_SKILLS = 10;

    public function index()
    {
        $userId = Auth::id();

        // All skills grouped by category
        $allSkills = DB::select("
            SELECT skill_id, skill_name, category
            FROM skills
            ORDER BY category, skill_name
        ");

        // User's current skills with proficiency
        $userSkills = DB::select("
            SELECT s.skill_id, s.skill_name, s.category, us.proficiency_level
            FROM user_skills us
            JOIN skills s ON us.skill_id = s.skill_id
            WHERE us.user_id = ?
            ORDER BY s.skill_name
        ", [$userId]);

        $userSkillIds = collect($userSkills)->pluck('skill_id')->toArray();

        // Group all skills by category for nice display
        $skillsByCategory = collect($allSkills)->groupBy('category');

        return view('skills', [
            'skillsByCategory' => $skillsByCategory,
            'userSkills'       => $userSkills,
            'userSkillIds'     => $userSkillIds,
            'maxSkills'        => self::MAX_SKILLS,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'skill_id'          => 'required|integer|exists:skills,skill_id',
            'proficiency_level' => 'required|in:Beginner,Intermediate,Advanced',
        ]);

        $userId = Auth::id();

        // Check current skill count
        $currentCount = DB::scalar("
            SELECT COUNT(*) FROM user_skills WHERE user_id = ?
        ", [$userId]);

        // Check if this skill is already added (so updates dont count as new)
        $alreadyExists = DB::scalar("
            SELECT COUNT(*) FROM user_skills WHERE user_id = ? AND skill_id = ?
        ", [$userId, $validated['skill_id']]);

        // Enforce the cap, but allow updates to existing skills
        if ($currentCount >= self::MAX_SKILLS && !$alreadyExists) {
            return redirect()->route('skills')->with('error',
                'You have reached the limit of ' . self::MAX_SKILLS . ' skills. Remove a skill before adding a new one.'
            );
        }

        // Insert if not already exists, or update proficiency
        DB::statement("
            INSERT INTO user_skills (user_id, skill_id, proficiency_level)
            VALUES (?, ?, ?)
            ON CONFLICT (user_id, skill_id) DO UPDATE
            SET proficiency_level = EXCLUDED.proficiency_level
        ", [$userId, $validated['skill_id'], $validated['proficiency_level']]);

        return redirect()->route('skills')->with('success', 'Skill added.');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'skill_id' => 'required|integer',
        ]);

        DB::delete("
            DELETE FROM user_skills
            WHERE user_id = ? AND skill_id = ?
        ", [Auth::id(), $validated['skill_id']]);

        return redirect()->route('skills')->with('success', 'Skill removed.');
    }
}