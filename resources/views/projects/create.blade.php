
<x-app-layout>

    <div class="mb-4">
        <h2 class="fw-bold">Create a Project</h2>
        <p class="text-muted">
            Share your idea and find students to work with.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Project Title</label>
                    <input type="text" name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Enter project title" required>
                    @error('title')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="5"
                              class="form-control"
                              placeholder="Describe your project..."
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Project Type</label>
                    <select name="project_type" class="form-select" required>
                        <option value="">Select project type</option>
                        <option value="Academic Project"
                            {{ old('project_type') == 'Academic Project' ? 'selected' : '' }}>
                            Academic Project
                        </option>
                        <option value="Hackathon"
                            {{ old('project_type') == 'Hackathon' ? 'selected' : '' }}>
                            Hackathon
                        </option>
                    </select>
                    @error('project_type')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Team Size</label>
                    <input type="number" name="team_size"
                           class="form-control"
                           min="2" max="20"
                           value="{{ old('team_size', 4) }}" required>
                    <div class="form-text">
                        Include yourself in the total team size.
                    </div>
                    @error('team_size')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                
<div class="mb-4">
    <label class="form-label">Required Skills</label>

    @forelse ($skills as $skill)
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="skills[]"
                   value="{{ $skill->id }}"
                   id="skill{{ $skill->id }}"
                   {{ in_array($skill->id, old('skills', [])) ? 'checked' : '' }}>

            <label class="form-check-label"
                   for="skill{{ $skill->id }}">
                {{ $skill->name }}
            </label>
        </div>
    @empty
        <p class="text-muted small">
            No existing skills available. You can add new skills below.
        </p>
    @endforelse

    @error('skills')
        <div class="text-danger small">{{ $message }}</div>
    @enderror

    <div class="mt-3">
        <label for="new_skills" class="form-label">
            Add New Skills
        </label>

        <input type="text"
               name="new_skills"
               id="new_skills"
               class="form-control"
               value="{{ old('new_skills') }}"
               placeholder="e.g. TensorFlow, Machine Learning, Figma">

        <div class="form-text">
            Enter multiple skills separated by commas.
            Existing skills will be reused automatically.
        </div>

        @error('new_skills')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>


                <button type="submit" class="btn btn-primary">
                    Create Project
                </button>

                <a href="{{ route('dashboard') }}"
                   class="btn btn-outline-secondary ms-2">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</x-app-layout>