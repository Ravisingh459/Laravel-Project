@extends('layouts.app')

@php($isAdmin = Auth::user()?->isAdmin() ?? false)

@section('title', $isAdmin ? 'Admin Dashboard' : 'My Dashboard')
@section('page_header', $isAdmin ? 'Dashboard' : 'My Dashboard')

@section('content')
@unless($isAdmin)
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(90deg, #0d9488 0%, #115e59 100%); color: #ffffff;">
        <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-1">Welcome, {{ Auth::user()->name }}</h6>
                <div class="small opacity-75">Track the status of bugs you have reported or submit a new issue for the Admin team.</div>
            </div>
            <a href="{{ route('bugs.create') }}" class="btn btn-light btn-sm fw-semibold text-dark px-3">
                <i class="fa-solid fa-plus me-1"></i> Report New Bug
            </a>
        </div>
    </div>
@endunless

<!-- Top 5 Statistic Cards (Figure 5.11) -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
    <!-- Total Bugs -->
    <div class="col">
        <a href="{{ route('bugs.index') }}" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #2563eb; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">{{ $isAdmin ? 'Total Bugs' : 'My Total Bugs' }}</div>
                <div class="fs-2 fw-bold" style="color: #2563eb;">
                    {{ str_pad((string) $stats['total'], 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </a>
    </div>

    <!-- Pending (Open) -->
    <div class="col">
        <a href="{{ route('bugs.index', ['status' => 'Open']) }}" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #f59e0b; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Pending</div>
                <div class="fs-2 fw-bold" style="color: #f59e0b;">
                    {{ str_pad((string) $stats['pending'], 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </a>
    </div>

    <!-- In Progress -->
    <div class="col">
        <a href="{{ route('bugs.index', ['status' => 'In Progress']) }}" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #0ea5e9; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">In Progress</div>
                <div class="fs-2 fw-bold" style="color: #0ea5e9;">
                    {{ str_pad((string) $stats['in_progress'], 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </a>
    </div>

    <!-- Resolved -->
    <div class="col">
        <a href="{{ route('bugs.index', ['status' => 'Resolved']) }}" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #16a34a; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Resolved</div>
                <div class="fs-2 fw-bold" style="color: #16a34a;">
                    {{ str_pad((string) $stats['resolved'], 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </a>
    </div>

    <!-- Critical -->
    <div class="col">
        <a href="{{ route('bugs.index', ['priority' => 'Critical']) }}" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #ef4444; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Critical</div>
                <div class="fs-2 fw-bold" style="color: #ef4444;">
                    {{ str_pad((string) $stats['critical'], 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Lower 2-Column Area (Figure 5.11: Chart on Left, Recent Reports + Recent Activities stacked on Right) -->
<div class="row g-4 align-items-stretch">
    <!-- Left Column: Bug Status Overview Bar Chart -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header text-center border-bottom-0 pt-4 pb-2">
                <span class="fw-bold text-dark">{{ $isAdmin ? 'Bug Status Overview' : 'My Bug Status Overview' }}</span>
            </div>
            <div class="card-body d-flex flex-column justify-content-center px-4 pb-4">
                <div style="position: relative; height: 340px; width: 100%;">
                    <canvas id="bugStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Stacked Recent Bug Reports & Recent Activities -->
    <div class="col-lg-5 d-flex flex-column gap-4">
        <!-- Top Right Card: Recent Bug Reports -->
        <div class="card flex-fill">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark">{{ $isAdmin ? 'Recent Bug Reports' : 'My Recent Bug Reports' }}</span>
                <a href="{{ route('bugs.index') }}" class="small text-primary text-decoration-none fw-medium">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($recentBugs as $bug)
                        <a href="{{ route('bugs.show', $bug) }}" class="list-group-item list-group-item-action px-3 py-2 d-flex justify-content-between align-items-center gap-2">
                            <div class="text-truncate">
                                <span class="fw-semibold text-secondary small me-1">#{{ $bug->id }}</span>
                                <span class="text-dark small fw-medium">{{ $bug->title }}</span>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    {{ $bug->project_name }} &bull; {{ $bug->reported_date->format('d-M') }}
                                </div>
                            </div>
                            <span class="badge badge-priority-{{ $bug->priority }} flex-shrink-0" style="font-size: 0.72rem;">
                                {{ $bug->priority }}
                            </span>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">No bug reports yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Bottom Right Card: Recent Activities -->
        <div class="card flex-fill">
            <div class="card-header">
                <span class="fw-bold text-dark">{{ $isAdmin ? 'Recent Activities' : 'Recent Status Updates' }}</span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($activities as $activity)
                        <a href="{{ route('bugs.show', $activity) }}" class="list-group-item list-group-item-action px-3 py-2">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="small fw-semibold text-dark text-truncate">
                                    #{{ $activity->id }} {{ $activity->title }}
                                </span>
                                <span class="badge badge-status-{{ $activity->status }} flex-shrink-0" style="font-size: 0.7rem;">
                                    {{ $activity->status }}
                                </span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                Assigned: {{ $activity->assigned_to ?? 'Unassigned' }} &bull; Updated {{ $activity->updated_at->diffForHumans() }}
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">No recent activities found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('bugStatusChart').getContext('2d');
        const chartData = @json($chartData);

        const openCount = chartData['Open'] || 0;
        const inProgressCount = chartData['In Progress'] || 0;
        const resolvedCount = chartData['Resolved'] || 0;
        const closedCount = chartData['Closed'] || 0;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Open', 'In Progress', 'Resolved', 'Closed'],
                datasets: [{
                    label: 'Bugs',
                    data: [openCount, inProgressCount, resolvedCount, closedCount],
                    backgroundColor: [
                        '#f59e0b',
                        '#0ea5e9',
                        '#16a34a',
                        '#64748b'
                    ],
                    borderRadius: 4,
                    barPercentage: 0.55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ` ${context.label}: ${context.raw} bugs`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        },
                        grid: {
                            color: '#e2e8f0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
