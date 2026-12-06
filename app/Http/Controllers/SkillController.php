<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = auth()->user()->skills;

        return view('skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $skill = Skill::firstOrCreate([
            'name' => trim($request->name),
        ]);

        auth()->user()->skills()->syncWithoutDetaching([
            $skill->id
        ]);

        return redirect()->route('skills.index')
            ->with('success', 'Skill added successfully!');
    }

    public function destroy(Skill $skill)
    {
        auth()->user()->skills()->detach($skill->id);

        return redirect()->route('skills.index')
            ->with('success', 'Skill removed successfully!');
    }
}
