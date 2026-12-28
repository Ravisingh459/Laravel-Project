@extends('layouts.app')

@section('title', 'Users')
@section('page_header', 'User Management')

@section('content')
<!-- Filter & Add User Toolbar -->
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name or email" value="{{ request('search') }}">
            </div>

            <div class="col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">Filter</button>
                @if(request()->anyFilled(['search', 'role']))
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                <a href="{{ route('users.create') }}" class="btn btn-success btn-sm px-3 fw-semibold text-nowrap">
                    <i class="fa-solid fa-user-plus me-1"></i> Add User
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Users Table Card -->
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr class="small text-secondary">
                    <th scope="col" class="ps-3" style="width: 60px;">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Role</th>
                    <th scope="col">Joined</th>
                    <th scope="col" class="text-center pe-3" style="width: 210px;">Actions</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($users as $user)
                    <tr>
                        <td class="ps-3 fw-semibold text-secondary">{{ $user->id }}</td>
                        <td class="fw-medium text-dark">
                            {{ $user->name }}
                            @if(Auth::id() === $user->id)
                                <span class="badge bg-light text-muted border ms-1" style="font-size: 0.68rem;">You</span>
                            @endif
                        </td>
                        <td class="text-secondary">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge rounded-pill bg-primary px-2 py-1">Admin</span>
                            @else
                                <span class="badge rounded-pill bg-secondary px-2 py-1">User</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d-M-Y') }}</td>
                        <td class="text-center pe-3">
                            @if(Auth::id() !== $user->id)
                                <div class="d-inline-flex align-items-center gap-1">
                                    <form action="{{ route('users.role', $user) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="role" value="{{ $user->isAdmin() ? 'user' : 'admin' }}">
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem; height: 28px;"
                                                title="Switch role to {{ $user->isAdmin() ? 'User' : 'Admin' }}">
                                            Make {{ $user->isAdmin() ? 'User' : 'Admin' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete user {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; padding: 0;"
                                                title="Delete User">
                                            <i class="fa-solid fa-trash fa-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-muted fst-italic" style="font-size: 0.75rem;">Current Session</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top py-3 text-center">
        @if($users->hasPages())
            <div class="d-flex justify-content-center mb-1">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
        <div class="text-muted fst-italic" style="font-size: 0.78rem;">
            Showing {{ $users->count() }} of {{ $users->total() }} registered users
        </div>
    </div>
</div>
@endsection
