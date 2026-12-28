@extends('layouts.app')

@section('title', 'Report New Bug')
@section('page_header', 'Report New Bug')

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('bugs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Bug Title * -->
            <div class="mb-3">
                <label for="title" class="form-label fw-semibold small text-dark">Bug Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" placeholder="Enter a short, clear title for the bug" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Bug Description * -->
            <div class="mb-3">
                <label for="description" class="form-label fw-semibold small text-dark">Bug Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                          placeholder="Describe the issue, steps to reproduce, and expected behaviour..." required>{{ old('description') }}</textarea>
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
                           value="{{ old('project_name') }}" placeholder="e.g. Web App" required>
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
                    <input type="text" name="reported_by" id="reported_by"
                           class="form-control @error('reported_by') is-invalid @enderror {{ Auth::user()?->isAdmin() ? '' : 'bg-light' }}"
                           value="{{ old('reported_by', Auth::user()->name ?? '') }}"
                           {{ Auth::user()?->isAdmin() ? '' : 'readonly' }} required>
                    @error('reported_by')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Assigned Developer | Bug Category * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="assigned_to" class="form-label fw-semibold small text-dark">Assigned Developer</label>
                    @if(Auth::user()?->isAdmin())
                        <input type="text" name="assigned_to" id="assigned_to" class="form-control @error('assigned_to') is-invalid @enderror"
                               value="{{ old('assigned_to') }}" placeholder="Developer name (optional)">
                        @error('assigned_to')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @else
                        <input type="text" class="form-control bg-light text-muted" value="Assigned by Admin after review" disabled>
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="category" class="form-label fw-semibold small text-dark">Bug Category <span class="text-danger">*</span></label>
                    <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach(['UI/UX', 'Backend', 'Database', 'Security', 'Performance', 'Payment Gateway', 'API', 'Other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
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
                        <option value="Low" {{ old('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                        <option value="Medium" {{ old('priority', 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="High" {{ old('priority') == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Critical" {{ old('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
                    </select>
                    @error('priority')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-dark">Status <span class="text-danger">*</span></label>
                    @if(Auth::user()?->isAdmin())
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="Open" {{ old('status', 'Open') == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ old('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ old('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="Closed" {{ old('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @else
                        <input type="hidden" name="status" value="Open">
                        <input type="text" class="form-control bg-light text-muted" value="Open (Default for user reports)" disabled>
                    @endif
                </div>
            </div>

            <!-- Reported Date * | Expected Resolution Date -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="reported_date" class="form-label fw-semibold small text-dark">Reported Date <span class="text-danger">*</span></label>
                    <input type="date" name="reported_date" id="reported_date" class="form-control @error('reported_date') is-invalid @enderror"
                           value="{{ old('reported_date', date('Y-m-d')) }}" required>
                    @error('reported_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="expected_resolution_date" class="form-label fw-semibold small text-dark">Expected Resolution Date</label>
                    <input type="date" name="expected_resolution_date" id="expected_resolution_date"
                           class="form-control @error('expected_resolution_date') is-invalid @enderror"
                           value="{{ old('expected_resolution_date') }}">
                    @error('expected_resolution_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Bottom Row: Bug Screenshot on Left | Cancel & Save Bug on Right (Figure 5.12) -->
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label for="screenshot" class="form-label fw-semibold small text-dark">Bug Screenshot</label>
                    <input type="file" name="screenshot" id="screenshot" class="form-control @error('screenshot') is-invalid @enderror"
                           accept="image/png,image/jpeg,image/jpg" onchange="previewImage(this)">
                    <div class="form-text">Accepted: JPG, JPEG, PNG (max 2 MB).</div>
                    @error('screenshot')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div id="imagePreviewContainer" class="mt-2 d-none">
                        <img id="imagePreview" src="" alt="Screenshot preview" class="img-thumbnail" style="max-height: 160px;">
                    </div>
                </div>

                <div class="col-md-5 d-flex justify-content-md-end gap-2">
                    <a href="{{ route('bugs.index') }}" class="btn btn-light border px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Save Bug</button>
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
