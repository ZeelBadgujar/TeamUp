<?php

namespace App\Http\Controllers;

use App\Models\JoinRequest;
use App\Models\ProjectListing;
use App\Notifications\JoinRequestReceived;
use App\Notifications\JoinRequestAccepted;
use App\Notifications\JoinRequestRejected;
use App\Notifications\TeammateRemoved;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JoinRequestController extends Controller
{
    // Send a request to join a project
    public function store(Request $request, ProjectListing $project)
    {
        // Students cannot request to join their own projects
        if ($project->owner_id === auth()->id()) {
            return back()->with('error', 'You cannot join your own project.');
        }

        // Only open projects can receive requests
        if ($project->status !== 'open') {
            return back()->with('error', 'This project is closed.');
        }

        // Check for an existing pending request or accepted membership
        $existingRequest = JoinRequest::where('project_id', $project->id)
            ->where('student_id', auth()->id())
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending request or are a member of this project.');
        }

        // Owner occupies one team position
        $acceptedCount = $project->joinRequests()
            ->where('status', 'accepted')
            ->count();

        if (($acceptedCount + 1) >= $project->team_size) {
            return back()->with('error', 'This project has no available team positions.');
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $joinRequest = JoinRequest::create([
            'project_id' => $project->id,
            'student_id' => auth()->id(),
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        $project->owner->notify(new JoinRequestReceived(
            $project->title,
            auth()->user()->name,
            $joinRequest->id
        ));

        return redirect()->route('requests.sent')
            ->with('success', 'Your join request has been sent successfully!');
    }

    // Display requests sent by the logged-in student
    public function sent()
    {
        $requests = JoinRequest::with('project.owner')
            ->where('student_id', auth()->id())
            ->latest()
            ->get();

        return view('requests.sent', compact('requests'));
    }
    // Display requests received for the owner's projects
    public function received()
    {
        $requests = JoinRequest::with(['project', 'student'])
            ->whereHas('project', function ($query) {
                $query->where('owner_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('requests.received', compact('requests'));
    }
    
    // Accept a student's join request
    public function accept(JoinRequest $joinRequest)
    {
        $student = $joinRequest->student;
        $projectTitle = $joinRequest->project->title;
        $ownerName = auth()->user()->name;

        DB::transaction(function () use ($joinRequest) {

            $project = ProjectListing::whereKey($joinRequest->project_id)
                ->lockForUpdate()
                ->firstOrFail();

            $request = JoinRequest::whereKey($joinRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Only the project owner can accept requests
            abort_unless((int) $project->owner_id === (int) auth()->id(), 403);

            // Only pending requests can be accepted
            abort_unless($request->status === 'pending', 403);

            // Closed projects cannot accept new members
            abort_unless($project->status === 'open', 403);

            // Count accepted students
            $acceptedCount = $project->joinRequests()
                ->where('status', 'accepted')
                ->count();

            // Include project owner in team size
            if (($acceptedCount + 1) >= $project->team_size) {
                throw ValidationException::withMessages([
                    'team' => 'Your project team is already full.',
                ]);
            }

            $request->update([
                'status' => 'accepted',
            ]);
        });

        // Notify student after successful transaction
        $student->notify(new JoinRequestAccepted(
            $projectTitle,
            $ownerName
        ));

        return redirect()->route('requests.received')
            ->with('success', 'Join request accepted successfully!');
    }

    // Reject a student's join request
    public function reject(JoinRequest $joinRequest)
    {
        $project = $joinRequest->project;

        // Only the project owner can reject requests
        abort_unless((int) $project->owner_id === (int) auth()->id(), 403);

        if ($joinRequest->status !== 'pending') {
            return back()->with('error', 'This request has already been processed.');
        }

        $student = $joinRequest->student;
        $projectTitle = $project->title;
        $ownerName = auth()->user()->name;

        $joinRequest->update([
            'status' => 'rejected',
        ]);

        // Notify student after successful update
        $student->notify(new JoinRequestRejected(
            $projectTitle,
            $ownerName
        ));

        return redirect()->route('requests.received')
            ->with('success', 'Join request rejected successfully!');
    }


    // Remove an accepted teammate from a project
    public function removeTeammate(JoinRequest $joinRequest)
    {
        $project = $joinRequest->project;

        // Only the project owner can remove teammates
        abort_unless(
            (int) $project->owner_id === (int) auth()->id(),
            403
        );

        // Only accepted members can be removed
        if ($joinRequest->status !== 'accepted') {
            return back()->with('error', 'This student is not an active team member.');
        }

        $student = $joinRequest->student;
        $projectTitle = $project->title;
        $ownerName = auth()->user()->name;

        $joinRequest->update([
            'status' => 'removed',
        ]);

        // Notify the removed teammate
        $student->notify(new TeammateRemoved(
            $projectTitle,
            $ownerName
        ));

        return back()->with('success', 'Teammate removed successfully.');
    }

}
