<?php

namespace App\Http\Controllers;

use App\Models\ProjectListing;
use App\Models\Skill;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
   // Display all open projects
public function index(Request $request)
{
    $query = ProjectListing::with(['owner', 'skills'])
        ->where('status', 'open');

    // Search by project title
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // Filter by project type
    if ($request->filled('project_type')) {
        $query->where('project_type', $request->project_type);
    }

    // Filter by required skill
    if ($request->filled('skill')) {
        $query->whereHas('skills', function ($q) use ($request) {
            $q->where('skills.id', $request->skill);
        });
    }

    // Sort projects
$sort = $request->get('sort', 'newest');

switch ($sort) {
    case 'oldest':
        $query->oldest();
        break;

    case 'title_asc':
        $query->orderBy('title', 'asc');
        break;

    case 'title_desc':
        $query->orderBy('title', 'desc');
        break;

    default:
        $query->latest();
        break;
}

$projects = $query->get();

    $skills = Skill::orderBy('name')->get();

    return view('projects.index', compact('projects', 'skills'));
}

    // Display project creation form
    public function create()
    {
        $skills = Skill::orderBy('name')->get();

        return view('projects.create', compact('skills'));
    }

     
    // Save a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_type' => ['required', 'in:Academic Project,Hackathon'],
            'team_size' => ['required', 'integer', 'min:2', 'max:20'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'new_skills' => ['nullable', 'string', 'max:2000'],
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {

            $project = ProjectListing::create([
                'owner_id' => auth()->id(),
                'title' => $validated['title'],
                'description' => $validated['description'],
                'project_type' => $validated['project_type'],
                'team_size' => $validated['team_size'],
                'status' => 'open',
            ]);

            $skillIds = $validated['skills'] ?? [];

            $newSkillNames = explode(',', $validated['new_skills'] ?? '');

            foreach ($newSkillNames as $name) {
                $name = trim($name);

                if ($name === '') {
                    continue;
                }

                $skill = Skill::firstOrCreate([
                    'name' => $name,
                ]);

                $skillIds[] = $skill->id;
            }

            $project->skills()->sync(array_unique($skillIds));
        });

        return redirect()->route('projects.my')
            ->with('success', 'Project created successfully!');
    }


    
    
// Display projects where the logged-in student is owner or accepted member
public function myProjects(Request $request)
{
    $validated = $request->validate([
        'search' => ['nullable', 'string', 'max:255'],
        'role' => ['nullable', 'in:all,leader,member'],
        'sort' => ['nullable', 'in:newest,oldest,title_asc,title_desc'],
    ]);

    $query = ProjectListing::with([
        'owner',
        'skills',
        'joinRequests.student'
    ])
        ->where(function ($query) {
            $query->where('owner_id', auth()->id())
                ->orWhereHas('joinRequests', function ($joinQuery) {
                    $joinQuery->where('student_id', auth()->id())
                        ->where('status', 'accepted');
                });
        });

    // Search by project title
    if (!empty($validated['search'])) {
        $query->where('title', 'like', '%' . $validated['search'] . '%');
    }

    // Filter by role
    $role = $validated['role'] ?? 'all';

    if ($role === 'leader') {
        $query->where('owner_id', auth()->id());
    } elseif ($role === 'member') {
        $query->where('owner_id', '!=', auth()->id())
            ->whereHas('joinRequests', function ($joinQuery) {
                $joinQuery->where('student_id', auth()->id())
                    ->where('status', 'accepted');
            });
    }

    $sort = $validated['sort'] ?? 'newest';

switch ($sort) {
    case 'oldest':
        $query->oldest();
        break;

    case 'title_asc':
        $query->orderBy('title', 'asc');
        break;

    case 'title_desc':
        $query->orderBy('title', 'desc');
        break;

    default:
        $query->latest();
        break;
}

    // Paginate Active Teams separately
$activeProjects = (clone $query)
    ->where('status', 'open')
    ->paginate(6, ['*'], 'active_page')
    ->withQueryString();

// Paginate Previous Teams separately
$previousProjects = (clone $query)
    ->where('status', 'closed')
    ->paginate(6, ['*'], 'previous_page')
    ->withQueryString();

return view('projects.my-projects', compact(
    'activeProjects',
    'previousProjects'
));
}


    // Display complete project details
    public function show(ProjectListing $project)
    {
        $project->load([
            'owner',
            'skills',
            'joinRequests.student'
        ]);

        $acceptedRequests = $project->joinRequests
            ->where('status', 'accepted');

        return view('projects.show', compact(
            'project',
            'acceptedRequests'
        ));
    }
    // Display project editing form
    public function edit(ProjectListing $project)
    {
        abort_unless($project->owner_id === auth()->id(), 403);

        abort_if($project->status !== 'open', 403);

        $skills = Skill::orderBy('name')->get();

        $project->load('skills');

        return view('projects.edit', compact('project', 'skills'));
    }
    // Update an existing project
    
    // Update an existing project
    public function update(Request $request, ProjectListing $project)
    {
        abort_unless($project->owner_id === auth()->id(), 403);

        abort_if($project->status !== 'open', 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'project_type' => ['required', 'in:Academic Project,Hackathon'],
            'team_size' => ['required', 'integer', 'min:2', 'max:20'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['integer', 'exists:skills,id'],
            'new_skills' => ['nullable', 'string', 'max:2000'],
        ]);

        \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $project) {

            $project->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'project_type' => $validated['project_type'],
                'team_size' => $validated['team_size'],
            ]);

            $skillIds = $validated['skills'] ?? [];

            $newSkillNames = explode(',', $validated['new_skills'] ?? '');

            foreach ($newSkillNames as $name) {
                $name = trim($name);

                if ($name === '') {
                    continue;
                }

                $skill = Skill::firstOrCreate([
                    'name' => $name,
                ]);

                $skillIds[] = $skill->id;
            }

            $project->skills()->sync(array_unique($skillIds));
        });

        return redirect()->route('projects.my')
            ->with('success', 'Project updated successfully!');
    }

    // Close an existing project
    public function close(ProjectListing $project)
    {
        abort_unless($project->owner_id === auth()->id(), 403);

        abort_if($project->status !== 'open', 403);

        $project->update([
            'status' => 'closed',
        ]);

        return redirect()->route('projects.my')
            ->with('success', 'Project closed successfully!');
    }
}
