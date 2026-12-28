<?php ($isAdmin = Auth::user()?->isAdmin() ?? false); ?>

<?php $__env->startSection('title', $isAdmin ? 'All Bugs' : 'My Bugs'); ?>
<?php $__env->startSection('page_header', $isAdmin ? 'All Bugs' : 'My Bugs'); ?>

<?php $__env->startSection('content'); ?>
<!-- Filter & Search Row (Figure 5.13) -->
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form action="<?php echo e(route('bugs.index')); ?>" method="GET" class="row g-2 align-items-center">
            <!-- Search title / ID -->
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search title / ID" value="<?php echo e(request('search')); ?>">
            </div>

            <!-- Priority Filter -->
            <div class="col-md-2">
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Priority</option>
                    <option value="Low" <?php echo e(request('priority') == 'Low' ? 'selected' : ''); ?>>Low</option>
                    <option value="Medium" <?php echo e(request('priority') == 'Medium' ? 'selected' : ''); ?>>Medium</option>
                    <option value="High" <?php echo e(request('priority') == 'High' ? 'selected' : ''); ?>>High</option>
                    <option value="Critical" <?php echo e(request('priority') == 'Critical' ? 'selected' : ''); ?>>Critical</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Status</option>
                    <option value="Open" <?php echo e(request('status') == 'Open' ? 'selected' : ''); ?>>Open</option>
                    <option value="In Progress" <?php echo e(request('status') == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                    <option value="Resolved" <?php echo e(request('status') == 'Resolved' ? 'selected' : ''); ?>>Resolved</option>
                    <option value="Closed" <?php echo e(request('status') == 'Closed' ? 'selected' : ''); ?>>Closed</option>
                </select>
            </div>

            <!-- Project Filter -->
            <div class="col-md-<?php echo e($isAdmin ? '3' : '2'); ?>">
                <select name="project" class="form-select form-select-sm">
                    <option value="">Project</option>
                    <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p); ?>" <?php echo e(request('project') == $p ? 'selected' : ''); ?>><?php echo e($p); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <!-- Filter Button (and Reset / Report Bug) -->
            <div class="col-md-<?php echo e($isAdmin ? '2' : '3'); ?> d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill fw-semibold">Filter</button>
                <?php if(request()->anyFilled(['search', 'project', 'priority', 'status'])): ?>
                    <a href="<?php echo e(route('bugs.index')); ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                <?php endif; ?>
                <?php if (! ($isAdmin)): ?>
                    <a href="<?php echo e(route('bugs.create')); ?>" class="btn btn-sm text-white fw-semibold text-nowrap" style="background-color: #0d9488;">
                        <i class="fa-solid fa-plus me-1"></i> Report Bug
                    </a>
                <?php endif; ?>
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
                <?php $__empty_1 = true; $__currentLoopData = $bugs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bug): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 fw-semibold text-secondary"><?php echo e($bug->id); ?></td>
                        <td>
                            <a href="<?php echo e(route('bugs.show', $bug)); ?>" class="fw-medium text-decoration-none text-dark">
                                <?php echo e(Str::limit($bug->title, 48)); ?>

                            </a>
                        </td>
                        <td><?php echo e($bug->project_name); ?></td>
                        <td><?php echo e($bug->reported_by); ?></td>
                        <td><?php echo e($bug->assigned_to ?? 'Unassigned'); ?></td>
                        <td>
                            <span class="badge rounded-pill badge-priority-<?php echo e($bug->priority); ?> px-2 py-1">
                                <?php echo e($bug->priority); ?>

                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill badge-status-<?php echo e($bug->status); ?> px-2 py-1">
                                <?php echo e($bug->status); ?>

                            </span>
                        </td>
                        <td title="<?php echo e($bug->reported_date->format('Y-m-d')); ?>">
                            <?php echo e($bug->reported_date->format('d-M')); ?>

                        </td>
                        <td class="text-center pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('bugs.show', $bug)); ?>"
                                   class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
                                   style="background-color: #0ea5e9; width: 28px; height: 28px; padding: 0;"
                                   title="View Details">
                                    <i class="fa-solid fa-eye fa-xs"></i>
                                </a>
                                <?php if(Auth::user()?->isAdmin()): ?>
                                    <a href="<?php echo e(route('bugs.edit', $bug)); ?>"
                                       class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
                                       style="background-color: #f59e0b; width: 28px; height: 28px; padding: 0;"
                                       title="Edit Bug">
                                        <i class="fa-solid fa-pen fa-xs"></i>
                                    </a>
                                    <form action="<?php echo e(route('bugs.destroy', $bug)); ?>" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this bug?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; padding: 0;"
                                                title="Delete Bug">
                                            <i class="fa-solid fa-trash fa-xs"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-inbox fs-2 opacity-50 mb-2 d-block"></i>
                            <div class="fw-semibold">No bugs found</div>
                            <div class="small mb-3">Try adjusting your search or filter selections.</div>
                            <a href="<?php echo e(route('bugs.create')); ?>" class="btn btn-sm btn-primary">Report Bug</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Centered Pagination (Figure 5.13) -->
    <div class="card-footer bg-white border-top py-3 text-center">
        <?php if($bugs->hasPages()): ?>
            <div class="d-flex justify-content-center mb-1">
                <?php echo e($bugs->links('pagination::bootstrap-5')); ?>

            </div>
        <?php endif; ?>
        <div class="text-muted fst-italic" style="font-size: 0.78rem;">
            Pagination (10 bugs per page) &bull; Showing <?php echo e($bugs->count()); ?> of <?php echo e($bugs->total()); ?> bugs
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/bugs/index.blade.php ENDPATH**/ ?>