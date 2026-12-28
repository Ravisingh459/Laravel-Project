<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startSection('page_header', 'User Management'); ?>

<?php $__env->startSection('content'); ?>
<!-- Filter & Add User Toolbar -->
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">
        <form action="<?php echo e(route('users.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Search by name or email" value="<?php echo e(request('search')); ?>">
            </div>

            <div class="col-md-3">
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    <option value="admin" <?php echo e(request('role') == 'admin' ? 'selected' : ''); ?>>Admin</option>
                    <option value="user" <?php echo e(request('role') == 'user' ? 'selected' : ''); ?>>User</option>
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-primary btn-sm px-3 fw-semibold">Filter</button>
                <?php if(request()->anyFilled(['search', 'role'])): ?>
                    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary btn-sm" title="Reset Filters">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('users.create')); ?>" class="btn btn-success btn-sm px-3 fw-semibold text-nowrap">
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
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 fw-semibold text-secondary"><?php echo e($user->id); ?></td>
                        <td class="fw-medium text-dark">
                            <?php echo e($user->name); ?>

                            <?php if(Auth::id() === $user->id): ?>
                                <span class="badge bg-light text-muted border ms-1" style="font-size: 0.68rem;">You</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-secondary"><?php echo e($user->email); ?></td>
                        <td>
                            <?php if($user->isAdmin()): ?>
                                <span class="badge rounded-pill bg-primary px-2 py-1">Admin</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-secondary px-2 py-1">User</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($user->created_at->format('d-M-Y')); ?></td>
                        <td class="text-center pe-3">
                            <?php if(Auth::id() !== $user->id): ?>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <form action="<?php echo e(route('users.role', $user)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <input type="hidden" name="role" value="<?php echo e($user->isAdmin() ? 'user' : 'admin'); ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.75rem; height: 28px;"
                                                title="Switch role to <?php echo e($user->isAdmin() ? 'User' : 'Admin'); ?>">
                                            Make <?php echo e($user->isAdmin() ? 'User' : 'Admin'); ?>

                                        </button>
                                    </form>
                                    <form action="<?php echo e(route('users.destroy', $user)); ?>" method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete user <?php echo e($user->name); ?>?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center"
                                                style="width: 28px; height: 28px; padding: 0;"
                                                title="Delete User">
                                            <i class="fa-solid fa-trash fa-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-muted fst-italic" style="font-size: 0.75rem;">Current Session</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            No users found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top py-3 text-center">
        <?php if($users->hasPages()): ?>
            <div class="d-flex justify-content-center mb-1">
                <?php echo e($users->links('pagination::bootstrap-5')); ?>

            </div>
        <?php endif; ?>
        <div class="text-muted fst-italic" style="font-size: 0.78rem;">
            Showing <?php echo e($users->count()); ?> of <?php echo e($users->total()); ?> registered users
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/users/index.blade.php ENDPATH**/ ?>