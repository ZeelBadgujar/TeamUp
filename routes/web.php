<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\JoinRequestController;
use App\Http\Controllers\NotificationController;
use App\Models\ProjectListing;
use App\Models\Skill;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {

    $userSkills = auth()->user()->skills()->pluck('skills.id');

    $recommendedProjects = ProjectListing::with([
        'owner',
        'skills'
    ])
        ->where('status', 'open')
        ->where('owner_id', '!=', auth()->id())
        ->whereHas('skills', function ($query) use ($userSkills) {
            $query->whereIn('skills.id', $userSkills);
        })
        ->get()
        ->map(function ($project) use ($userSkills) {

            $project->matchingSkillsCount = $project->skills
                ->whereIn('id', $userSkills)
                ->count();

            return $project;
        })
        ->sortByDesc('matchingSkillsCount')
        ->values();

    return view('dashboard', compact('recommendedProjects'));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
    Route::get('/my-skills', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/my-skills', [SkillController::class, 'store'])->name('skills.store');
    Route::delete('/my-skills/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');
   
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/my-projects', [ProjectController::class, 'myProjects'])->name('projects.my');
   
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::post('/projects/{project}/close', [ProjectController::class, 'close'])->name('projects.close');
   
    // Join Request Routes
    Route::post('/projects/{project}/join', [JoinRequestController::class, 'store'])->name('requests.store');
    Route::get('/my-requests', [JoinRequestController::class, 'sent'])->name('requests.sent');
   
    // Received Join Requests
    Route::get('/received-requests', [JoinRequestController::class, 'received'])->name('requests.received');
    Route::post('/join-requests/{joinRequest}/accept', [JoinRequestController::class, 'accept'])->name('requests.accept');
    Route::post('/join-requests/{joinRequest}/reject', [JoinRequestController::class, 'reject'])->name('requests.reject');
    Route::delete('/join-requests/{joinRequest}/remove',[JoinRequestController::class, 'removeTeammate'])->name('requests.removeTeammate');

    // Notification Routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    
    });

require __DIR__.'/auth.php';
