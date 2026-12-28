@extends('layouts.app')

@php($isAdmin = Auth::user()?->isAdmin() ?? false)

@section('title', $isAdmin ? 'All Bugs' : 'My Bugs')
@section('page_header', $isAdmin ? 'All Bugs' : 'My Bugs')

@section('content')
<!-- Filter & Search Row (Figure 5.13) -->
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form action="{{ route('bugs.index') }}" method="GET" class="row g-2 align-items-center">
            <!-- Search title / ID -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search title / ID" value="{{ request('search') }}">
            </div>

            <!-- Priority Filter -->
            <div class="col-md-2">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Priority</option>
                    <option value="Low" {{ request('priority') == 'Low' ? 'selected' : '' }}>Low</option>
                    <option value="Medium" {{ request('priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="High" {{ request('priority') == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Critical" {{ request('priority') == 'Critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                    <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Resolved" {{ request('status') == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <!-- Project Filter -->
            <div class="col-md-{{ $isAdmin ? '3' : '2' }}">
                <select name="project" class="form-select form-select-sm">
                    <option value="">Project</option>
                    @foreach($projects as $p)
                        <option value="{{ $p }}" {{ request('project') == $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Button (and Reset / Report Bug) -->
            <div class="col-md-{{ $isAdmin ? '2' : '3' }} d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill fw-semibold">Filter</button>
                @if(request()->anyFilled(['search', 'project', 'priority', 'status']))
                    <a href="{{ route('bugs.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                @unless($isAdmin)
                    <a href="{{ route('bugs.create') }}" class="btn btn-sm text-white fw-semibold text-nowrap" style="background-color: #0d9488;">
                        <i class="fa-solid fa-plus me-1"></i> Report Bug
                    </a>
                @endunless
            </div>
        </form>
    </div>
</div>

<!-- Bugs Table Card (Figure 5.13) -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th scope="col" class="ps-3" style="width: 60px;">ID</th>
                    <th scope="col">Title</th>
                    <th scope="col">Project</th>
                    <th scope="col">Reported By</th>
                    <th scope="col">Assigned</th>
                    <th scope="col">Priority</th>
                    <th scope="col">Status</th>
                    <th scope="col">Date</th>
                    <th scope="col" class="text-center pe-3" style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($bugs as $bug)
                    <tr>
                        <td class="ps-3 fw-semibold text-secondary">{{ $bug->id }}</td>
                        <td>
                            <a href="{{ route('bugs.show', $bug) }}" class="fw-medium text-decoration-none text-dark">
                                {{ Str::limit($bug->title, 48) }}
                            </a>
                        </td>
                        <td>{{ $bug->project_name }}</td>
                        <td>{{ $bug->reported_by }}</td>
                        <td>{{ $bug->assigned_to ?? 'Unassigned' }}</td>
                        <td>
                            <span class="badge rounded-pill badge-priority-{{ $bug->priority }} px-2 py-1">
                                {{ $bug->priority }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill badge-status-{{ $bug->status }} px-2 py-1">
                                {{ $bug->status }}
                            </span>
                        </td>
                        <td title="{{ $bug->reported_date->format('Y-m-d') }}">
                            {{ $bug->reported_date->format('d-M') }}
                        </td>
                        <td class="text-center pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('bugs.show', $bug) }}"
                                   class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
                                   style="background-color: #0ea5e9; width: 28px; height: 28px; padding: 0;"
                                   title="View Details">
                                    <i class="fa-solid fa-eye fa-xs"></i>
                                </a>
                                @if(Auth::user()?->isAdmin())
                                    <a href="{{ route('bugs.edit', $bug) }}"
                                       class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
                                       style="background-color: #f59e0b; width: 28px; height: 28px; padding: 0;"
                                       title="Edit Bug">
                                        <i class="fa-solid fa-pen fa-xs"></i>
                                    </a>
                                    <form action="{{ route('bugs.destroy', $bug) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this bug?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; padding: 0;"
                                                title="Delete Bug">
                                            <i class="fa-solid fa-trash fa-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-inbox fs-2 opacity-50 mb-2 d-block"></i>
                            <div class="fw-semibold">No bugs found</div>
                            <div class="small mb-3">Try adjusting your search or filter selections.</div>
                            <a href="{{ route('bugs.create') }}" class="btn btn-sm btn-primary">Report Bug</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Centered Pagination (Figure 5.13) -->
    <div class="card-footer bg-white border-top py-3 text-center">
        @if($bugs->hasPages())
            <div class="d-flex justify-content-center mb-1">
                {{ $bugs->links('pagination::bootstrap-5') }}
            </div>
        @endif
        <div class="text-muted fst-italic" style="font-size: 0.78rem;">
            Pagination (10 bugs per page) &bull; Showing {{ $bugs->count() }} of {{ $bugs->total() }} bugs
        </div>
    </div>
</div>
@endsection
