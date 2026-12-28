<?php $__env->startSection('title', 'Bug #' . $bug->id . ' Details'); ?>
<?php $__env->startSection('page_header', 'Bug Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <!-- Header Row: Bug #ID - Title on Left | Priority & Status Badges on Right (Figure 5.14) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-4 border-bottom">
            <h5 class="fw-bold text-dark mb-0">
                Bug #<?php echo e($bug->id); ?> - <?php echo e($bug->title); ?>

            </h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill badge-priority-<?php echo e($bug->priority); ?> px-3 py-2">
                    <?php echo e($bug->priority); ?>

                </span>
                <span class="badge rounded-pill badge-status-<?php echo e($bug->status); ?> px-3 py-2">
                    <?php echo e($bug->status); ?>

                </span>
            </div>
        </div>

        <!-- 2-Column Metadata Grid (Figure 5.14) -->
        <div class="row g-3 mb-4 small">
            <div class="col-md-6">
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Project:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->project_name); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Assigned Developer:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->assigned_to ?? 'Unassigned'); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Expected Resolution:</div>
                    <div class="col-7 text-secondary">
                        <?php echo e($bug->expected_resolution_date ? $bug->expected_resolution_date->format('d-M-Y') : 'Not specified'); ?>

                    </div>
                </div>
                <div class="row">
                    <div class="col-5 fw-bold text-dark">Category:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->category); ?></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Reported By:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->reported_by); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Reported Date:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->reported_date->format('d-M-Y')); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-5 fw-bold text-dark">Last Updated:</div>
                    <div class="col-7 text-secondary"><?php echo e($bug->updated_at->format('d-M-Y')); ?></div>
                </div>
            </div>
        </div>

        <!-- Description (Left) & Screenshot Box (Right) (Figure 5.14) -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <h6 class="fw-bold text-dark mb-2">Description</h6>
                <div class="text-secondary small" style="white-space: pre-line; line-height: 1.65;"><?php echo e($bug->description); ?></div>
            </div>

            <div class="col-md-6">
                <?php if($bug->screenshot): ?>
                    <div class="border rounded p-2 bg-light text-center">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#screenshotModal">
                            <img src="<?php echo e(asset('storage/' . $bug->screenshot)); ?>" alt="Bug Screenshot"
                                 class="img-fluid rounded" style="max-height: 240px; cursor: pointer;">
                        </a>
                        <div class="text-muted mt-1" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-magnifying-glass-plus me-1"></i>Click screenshot to enlarge
                        </div>
                    </div>

                    <!-- Screenshot Modal -->
                    <div class="modal fade" id="screenshotModal" tabindex="-1" aria-labelledby="screenshotModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="screenshotModalLabel">Screenshot - Bug #<?php echo e($bug->id); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center p-2 bg-dark">
                                    <img src="<?php echo e(asset('storage/' . $bug->screenshot)); ?>" class="img-fluid rounded" alt="Full Screenshot">
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="border rounded d-flex flex-column align-items-center justify-content-center text-muted"
                         style="background-color: #f1f5f9; min-height: 180px;">
                        <i class="fa-regular fa-image fs-3 mb-2 opacity-50"></i>
                        <span class="small fst-italic">Screenshot (None uploaded)</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top">
            <?php if(Auth::user()?->isAdmin()): ?>
                <div class="dropdown">
                    <button class="btn btn-success px-4 fw-semibold dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Update Status
                    </button>
                    <ul class="dropdown-menu shadow-sm">
                        <?php $__currentLoopData = ['Open', 'In Progress', 'Resolved', 'Closed']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li>
                                <form action="<?php echo e(route('bugs.status', $bug)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="status" value="<?php echo e($st); ?>">
                                    <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between <?php echo e($bug->status == $st ? 'active fw-bold' : ''); ?>">
                                        <span><?php echo e($st); ?></span>
                                        <span class="badge badge-status-<?php echo e($st); ?> ms-2"><?php echo e($st); ?></span>
                                    </button>
                                </form>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                <a href="<?php echo e(route('bugs.edit', $bug)); ?>" class="btn btn-warning text-white px-4 fw-semibold" style="background-color: #f59e0b; border-color: #f59e0b;">
                    Edit
                </a>
            <?php endif; ?>

            <a href="<?php echo e(route('bugs.index')); ?>" class="btn btn-light border px-4 fw-medium">
                Back
            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/bugs/show.blade.php ENDPATH**/ ?>