<?php $__env->startSection('title', 'Edit Bug #' . $bug->id); ?>
<?php $__env->startSection('page_header', 'Edit Bug #' . $bug->id); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <form action="<?php echo e(route('bugs.update', $bug)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Bug Title * -->
            <div class="mb-3">
                <label for="title" class="form-label fw-semibold small text-dark">Bug Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('title', $bug->title)); ?>" required>
                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Bug Description * -->
            <div class="mb-3">
                <label for="description" class="form-label fw-semibold small text-dark">Bug Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description" rows="4" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('description', $bug->description)); ?></textarea>
                <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Project Name * | Reported By * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="project_name" class="form-label fw-semibold small text-dark">Project Name <span class="text-danger">*</span></label>
                    <input type="text" name="project_name" id="project_name" list="projectSuggestions"
                           class="form-control <?php $__errorArgs = ['project_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('project_name', $bug->project_name)); ?>" required>
                    <datalist id="projectSuggestions">
                        <option value="E-Commerce Portal">
                        <option value="Student Management System">
                        <option value="Hospital ERP">
                        <option value="Mobile Banking App">
                    </datalist>
                    <?php $__errorArgs = ['project_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-md-6">
                    <label for="reported_by" class="form-label fw-semibold small text-dark">Reported By <span class="text-danger">*</span></label>
                    <input type="text" name="reported_by" id="reported_by" class="form-control <?php $__errorArgs = ['reported_by'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('reported_by', $bug->reported_by)); ?>" required>
                    <?php $__errorArgs = ['reported_by'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Assigned Developer | Bug Category * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="assigned_to" class="form-label fw-semibold small text-dark">Assigned Developer</label>
                    <input type="text" name="assigned_to" id="assigned_to" class="form-control <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('assigned_to', $bug->assigned_to)); ?>" placeholder="Developer name (optional)">
                    <?php $__errorArgs = ['assigned_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-md-6">
                    <label for="category" class="form-label fw-semibold small text-dark">Bug Category <span class="text-danger">*</span></label>
                    <select name="category" id="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <?php $__currentLoopData = ['UI/UX', 'Backend', 'Database', 'Security', 'Performance', 'Payment Gateway', 'API', 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat); ?>" <?php echo e(old('category', $bug->category) == $cat ? 'selected' : ''); ?>><?php echo e($cat); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Priority * | Status * -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="priority" class="form-label fw-semibold small text-dark">Priority <span class="text-danger">*</span></label>
                    <select name="priority" id="priority" class="form-select <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="Low" <?php echo e(old('priority', $bug->priority) == 'Low' ? 'selected' : ''); ?>>Low</option>
                        <option value="Medium" <?php echo e(old('priority', $bug->priority) == 'Medium' ? 'selected' : ''); ?>>Medium</option>
                        <option value="High" <?php echo e(old('priority', $bug->priority) == 'High' ? 'selected' : ''); ?>>High</option>
                        <option value="Critical" <?php echo e(old('priority', $bug->priority) == 'Critical' ? 'selected' : ''); ?>>Critical</option>
                    </select>
                    <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold small text-dark">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="Open" <?php echo e(old('status', $bug->status) == 'Open' ? 'selected' : ''); ?>>Open</option>
                        <option value="In Progress" <?php echo e(old('status', $bug->status) == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                        <option value="Resolved" <?php echo e(old('status', $bug->status) == 'Resolved' ? 'selected' : ''); ?>>Resolved</option>
                        <option value="Closed" <?php echo e(old('status', $bug->status) == 'Closed' ? 'selected' : ''); ?>>Closed</option>
                    </select>
                    <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Reported Date * | Expected Resolution Date -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="reported_date" class="form-label fw-semibold small text-dark">Reported Date <span class="text-danger">*</span></label>
                    <input type="date" name="reported_date" id="reported_date" class="form-control <?php $__errorArgs = ['reported_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('reported_date', $bug->reported_date->format('Y-m-d'))); ?>" required>
                    <?php $__errorArgs = ['reported_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="col-md-6">
                    <label for="expected_resolution_date" class="form-label fw-semibold small text-dark">Expected Resolution Date</label>
                    <input type="date" name="expected_resolution_date" id="expected_resolution_date"
                           class="form-control <?php $__errorArgs = ['expected_resolution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('expected_resolution_date', $bug->expected_resolution_date ? $bug->expected_resolution_date->format('Y-m-d') : '')); ?>">
                    <?php $__errorArgs = ['expected_resolution_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Bottom Row: Bug Screenshot on Left | Cancel & Update Bug on Right -->
            <div class="row g-3 align-items-end">
                <div class="col-md-7">
                    <label for="screenshot" class="form-label fw-semibold small text-dark">Bug Screenshot</label>
                    <input type="file" name="screenshot" id="screenshot" class="form-control <?php $__errorArgs = ['screenshot'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           accept="image/png,image/jpeg,image/jpg" onchange="previewImage(this)">
                    <div class="form-text">Uploading a new image replaces the current screenshot (JPG, JPEG, PNG, max 2 MB).</div>
                    <?php $__errorArgs = ['screenshot'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <?php if($bug->screenshot): ?>
                        <div class="mt-2 p-2 bg-light rounded border d-inline-block">
                            <span class="small text-muted d-block mb-1">Current Screenshot:</span>
                            <img src="<?php echo e(asset('storage/' . $bug->screenshot)); ?>" alt="Current Screenshot" class="img-thumbnail" style="max-height: 130px;">
                        </div>
                    <?php endif; ?>

                    <div id="imagePreviewContainer" class="mt-2 d-none">
                        <span class="small text-muted d-block mb-1">New Image Preview:</span>
                        <img id="imagePreview" src="" alt="New screenshot preview" class="img-thumbnail" style="max-height: 160px;">
                    </div>
                </div>

                <div class="col-md-5 d-flex justify-content-md-end gap-2">
                    <a href="<?php echo e(route('bugs.show', $bug)); ?>" class="btn btn-light border px-4">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Update Bug</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/bugs/edit.blade.php ENDPATH**/ ?>