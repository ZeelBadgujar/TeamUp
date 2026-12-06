
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">Welcome to TeamUp!</h2>

        <p class="text-muted">
            Find teammates, share project ideas and join hackathons.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">My Profile</h5>
                    <p class="card-text text-muted">
                        Manage your student information and skills.
                    </p>
                    <a href="{{ route('profile.edit') }}"
                       class="btn btn-primary">
                        View Profile
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
    <div class="card shadow-sm border-0 h-100">
        <div class="card-body">
            <h5 class="card-title">My Skills</h5>

            <p class="card-text text-muted">
                Add and manage your technical skills to find suitable projects.
            </p>

            <a href="{{ route('skills.index') }}"
               class="btn btn-primary">
                Manage My Skills
            </a>
        </div>
    </div>
</div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">Browse Projects</h5>
                    <p class="card-text text-muted">
                        Explore projects and find teammates.
                    </p>
                    <a href="{{ route('projects.index') }}"
                        class="btn btn-primary">
                        Browse Projects
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title">Create Project</h5>
                    <p class="card-text text-muted">
                        Publish your project and find team members.
                    </p>
                    <a href="{{ route('projects.create') }}"
                        class="btn btn-primary">
                        Create Project
                    </a>
                    <a href="{{ route('projects.my') }}"
                        class="btn btn-outline-primary ms-2">
                        My Teams
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h4 class="card-title">My Join Requests</h4>

                    <p class="text-muted">
                        Track the status of your project applications.
                    </p>

                    <a href="{{ route('requests.sent') }}"
                    class="btn btn-primary">
                        View My Requests
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h4 class="card-title">Received Requests</h4>

                    <p class="text-muted">
                        View and manage students who want to join your projects.
                    </p>

                    <a href="{{ route('requests.received') }}"
                    class="btn btn-primary">
                        View Received Requests
                    </a>

                </div>
            </div>
        </div>
        
        


    </div>
<hr class="my-5">

<div class="mb-4">
    <h3 class="fw-bold">Recommended Projects</h3>

    <p class="text-muted">
        Projects recommended based on your skills.
    </p>
</div>

<div class="row g-4">

    @forelse ($recommendedProjects as $project)

        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <span class="badge bg-primary mb-2">
                        {{ $project->project_type }}
                    </span>

                    <h5 class="fw-bold">
                        {{ $project->title }}
                    </h5>

                    <p class="text-muted">
                        {{ Str::limit($project->description, 100) }}
                    </p>

                    <p>
                        <strong>Created by:</strong>
                        {{ $project->owner->name }}
                    </p>

                    <p>
                        <strong>Matching Skills:</strong>
                        <span class="badge bg-success">
                            {{ $project->matchingSkillsCount }}
                        </span>
                    </p>

                    <div class="mb-3">

                        @foreach ($project->skills as $skill)

                            <span class="badge bg-secondary">
                                {{ $skill->name }}
                            </span>

                        @endforeach

                    </div>

                    <a href="{{ route('projects.show', $project->id) }}"
                       class="btn btn-primary">
                        View Project
                    </a>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="alert alert-info">
                No recommended projects found based on your skills.
                Add more skills to your profile to discover projects.
            </div>

        </div>

    @endforelse

</div>
</x-app-layout>
