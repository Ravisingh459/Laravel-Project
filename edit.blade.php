@extends('layouts.app')

@section('title', 'Edit Bug #' . $bug->id)
@section('page_header', 'Edit Bug #' . $bug->id)

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('bugs.update', $bug) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Bug Title * -->
            <div class="mb-3">
                <label for="title" class="form-label fw-semibold small text-dark">Bug Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $bug->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Bug Description * -->
            <div class="mb-3">
                <label for="description" class="form-label fw-semibold small text-dark">Bug Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $bug->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Project Name * | Reported By * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="project_name" class="form-label fw-semibold small text-dark">Project Name <span class="text-danger">*</span></label>
                    <input type="text" name="project_name" id="project_name" list="projectSuggestions"
                           class="form-control @error('project_name') is-invalid @enderror"
                           value="{{ old('project_name', $bug->project_name) }}" required>
                    <datalist id="projectSuggestions">
                        <option value="E-Commerce Portal">
                        <option value="Student Management System">
                        <option value="Hospital ERP">
                        <option value="Mobile Banking App">
                    </datalist>
                    @error('project_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="reported_by" class="form-label fw-semibold small text-dark">Reported By <span class="text-danger">*</span></label>
                    <input type="text" name="reported_by" id="reported_by" class="form-control @error('reported_by') is-invalid @enderror"
                           value="{{ old('reported_by', $bug->reported_by) }}" required>
                    @error('reported_by')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Assigned Developer | Bug Category * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="assigned_to" class="form-label fw-semibold small text-dark">Assigned Developer</label>
                    <input type="text" name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror"
                           value="{{ old('assigned_to', $bug->assigned_to) }}" placeholder="Developer name (optional)">
                    @error('assigned_to')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="category" class="form-label fw-semibold small text-dark">Bug Category <span class="text-danger">*</span></label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                        @foreach(['UI/UX', 'Backend', 'Database', 'Security', 'Performance', 'Payment Gateway', 'API', 'Other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $bug->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Priority * | Status * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="priority" class="form-label fw-semibold small text-dark">Priority <span class="text-danger">*</span></label>
                    <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
                        <option value="Low" {{ old('priority', $bug->priority) == 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ old('priority', $bug->priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('priority', $bug->priority) == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Critical" {{ old('priority', $bug->priority) == 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-dark">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="Open" {{ old('status', $bug->status) == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="In Progress" {{ old('status', $bug->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="Resolved" {{ old('status', $bug->status) == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="Closed" {{ old('status', $bug->status) == 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Reported Date * | Expected Resolution Date -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="reported_date" class="form-label fw-semibold small text-dark">Reported Date <span class="text-danger">*</span></label>
                    <input type="date" name="reported_date" id="reported_date" class="form-control @error('reported_date') is-invalid @enderror"
                           value="{{ old('reported_date', $bug->reported_date->format('Y-m-d')) }}" required>
                    @error('reported_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="expected_resolution_date" class="form-label fw-semibold small text-dark">Expected Resolution Date</label>
                    <input type="date" name="expected_resolution_date" id="expected_resolution_date"
                           class="form-control @error('expected_resolution_date') is-invalid @enderror"
                           value="{{ old('expected_resolution_date', $bug->expected_resolution_date ? $bug->expected_resolution_date->format('Y-m-d') : '') }}">
                    @error('expected_resolution_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Bottom Row: Bug Screenshot on Left | Cancel & Update Bug on Right -->
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label for="screenshot" class="form-label fw-semibold small text-dark">Bug Screenshot</label>
                    <input type="file" name="screenshot" id="screenshot" class="form-control @error('screenshot') is-invalid @enderror"
                           accept="image/png,image/jpeg,image/jpg" onchange="previewImage(this)">
                    <div class="form-text">Uploading a new image replaces the current screenshot (JPG, JPEG, PNG, max 2 MB).</div>
                    @error('screenshot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($bug->screenshot)
                        <div class="mt-2 p-2 bg-light rounded border d-inline-block">
                            <span class="small text-muted d-block mb-1">Current Screenshot:</span>
                            <img src="{{ asset('storage/' . $bug->screenshot) }}" alt="Current Screenshot" class="img-thumbnail" style="max-height: 130px;">
                        </div>
                    @endif

                    <div id="imagePreviewContainer" class="mt-2 d-none">
                        <span class="small text-muted d-block mb-1">New Image Preview:</span>
                        <img id="imagePreview" src="" alt="New screenshot preview" class="img-thumbnail" style="max-height: 160px;">
                    </div>
                </div>

                <div class="col-md-5 d-flex justify-content-md-end gap-2">
                    <a href="{{ route('bugs.show', $bug) }}" class="btn btn-light border px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Update Bug</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        const container = document.getElementById('imagePreviewContainer');
        const preview = document.getElementById('imagePreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                container.classList.remove('d-none');
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            container.classList.add('d-none');
        }
    }
</script>
@endpush
