<?php ($isAdmin = Auth::user()?->isAdmin() ?? false); ?>

<?php $__env->startSection('title', $isAdmin ? 'Admin Dashboard' : 'My Dashboard'); ?>
<?php $__env->startSection('page_header', $isAdmin ? 'Dashboard' : 'My Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php if (! ($isAdmin)): ?>
    <div class="card mb-4 border-0 shadow-sm" style="background: linear-gradient(90deg, #0d9488 0%, #115e59 100%); color: #ffffff;">
        <div class="card-body py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-1">Welcome, <?php echo e(Auth::user()->name); ?></h6>
                <div class="small opacity-75">Track the status of bugs you have reported or submit a new issue for the Admin team.</div>
            </div>
            <a href="<?php echo e(route('bugs.create')); ?>" class="btn btn-light btn-sm fw-semibold text-dark px-3">
                <i class="fa-solid fa-plus me-1"></i> Report New Bug
            </a>
        </div>
    </div>
<?php endif; ?>

<!-- Top 5 Statistic Cards (Figure 5.11) -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
    <!-- Total Bugs -->
    <div class="col">
        <a href="<?php echo e(route('bugs.index')); ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #2563eb; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1"><?php echo e($isAdmin ? 'Total Bugs' : 'My Total Bugs'); ?></div>
                <div class="fs-2 fw-bold" style="color: #2563eb;">
                    <?php echo e(str_pad((string) $stats['total'], 2, '0', STR_PAD_LEFT)); ?>

                </div>
            </div>
        </a>
    </div>

    <!-- Pending (Open) -->
    <div class="col">
        <a href="<?php echo e(route('bugs.index', ['status' => 'Open'])); ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #f59e0b; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Pending</div>
                <div class="fs-2 fw-bold" style="color: #f59e0b;">
                    <?php echo e(str_pad((string) $stats['pending'], 2, '0', STR_PAD_LEFT)); ?>

                </div>
            </div>
        </a>
    </div>

    <!-- In Progress -->
    <div class="col">
        <a href="<?php echo e(route('bugs.index', ['status' => 'In Progress'])); ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #0ea5e9; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">In Progress</div>
                <div class="fs-2 fw-bold" style="color: #0ea5e9;">
                    <?php echo e(str_pad((string) $stats['in_progress'], 2, '0', STR_PAD_LEFT)); ?>

                </div>
            </div>
        </a>
    </div>

    <!-- Resolved -->
    <div class="col">
        <a href="<?php echo e(route('bugs.index', ['status' => 'Resolved'])); ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #16a34a; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Resolved</div>
                <div class="fs-2 fw-bold" style="color: #16a34a;">
                    <?php echo e(str_pad((string) $stats['resolved'], 2, '0', STR_PAD_LEFT)); ?>

                </div>
            </div>
        </a>
    </div>

    <!-- Critical -->
    <div class="col">
        <a href="<?php echo e(route('bugs.index', ['priority' => 'Critical'])); ?>" class="text-decoration-none">
            <div class="card h-100 text-center py-3 px-2" style="border: 2px solid #ef4444; border-radius: 10px;">
                <div class="small fw-semibold text-dark mb-1">Critical</div>
                <div class="fs-2 fw-bold" style="color: #ef4444;">
                    <?php echo e(str_pad((string) $stats['critical'], 2, '0', STR_PAD_LEFT)); ?>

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
                <span class="fw-bold text-dark"><?php echo e($isAdmin ? 'Bug Status Overview' : 'My Bug Status Overview'); ?></span>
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
                <span class="fw-bold text-dark"><?php echo e($isAdmin ? 'Recent Bug Reports' : 'My Recent Bug Reports'); ?></span>
                <a href="<?php echo e(route('bugs.index')); ?>" class="small text-primary text-decoration-none fw-medium">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $recentBugs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bug): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('bugs.show', $bug)); ?>" class="list-group-item list-group-item-action px-3 py-2 d-flex justify-content-between align-items-center gap-2">
                            <div class="text-truncate">
                                <span class="fw-semibold text-secondary small me-1">#<?php echo e($bug->id); ?></span>
                                <span class="text-dark small fw-medium"><?php echo e($bug->title); ?></span>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?php echo e($bug->project_name); ?> &bull; <?php echo e($bug->reported_date->format('d-M')); ?>

                                </div>
                            </div>
                            <span class="badge badge-priority-<?php echo e($bug->priority); ?> flex-shrink-0" style="font-size: 0.72rem;">
                                <?php echo e($bug->priority); ?>

                            </span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-muted small">No bug reports yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Bottom Right Card: Recent Activities -->
        <div class="card flex-fill">
            <div class="card-header">
                <span class="fw-bold text-dark"><?php echo e($isAdmin ? 'Recent Activities' : 'Recent Status Updates'); ?></span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('bugs.show', $activity)); ?>" class="list-group-item list-group-item-action px-3 py-2">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <span class="small fw-semibold text-dark text-truncate">
                                    #<?php echo e($activity->id); ?> <?php echo e($activity->title); ?>

                                </span>
                                <span class="badge badge-status-<?php echo e($activity->status); ?> flex-shrink-0" style="font-size: 0.7rem;">
                                    <?php echo e($activity->status); ?>

                                </span>
                            </div>
                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                Assigned: <?php echo e($activity->assigned_to ?? 'Unassigned'); ?> &bull; Updated <?php echo e($activity->updated_at->diffForHumans()); ?>

                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-muted small">No recent activities found.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('bugStatusChart').getContext('2d');
        const chartData = <?php echo json_encode($chartData, 15, 512) ?>;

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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/dashboard.blade.php ENDPATH**/ ?>