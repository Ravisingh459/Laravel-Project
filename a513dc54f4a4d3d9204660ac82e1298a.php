<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> - BugTracker</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <?php ($isAdmin = Auth::user()?->isAdmin() ?? false); ?>

    <style>
        :root {
            --sidebar-bg: <?php echo e($isAdmin ? '#1e293b' : '#134e4a'); ?>;
            --sidebar-hover: <?php echo e($isAdmin ? '#334155' : '#115e59'); ?>;
            --sidebar-active: <?php echo e($isAdmin ? '#2563eb' : '#0d9488'); ?>;
            --sidebar-width: 230px;
            --topbar-height: 62px;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: <?php echo e($isAdmin ? '#f8fafc' : '#f0fdfa'); ?>;
            color: #1e293b;
            min-height: 100vh;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            color: #cbd5e1;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
        }

        #sidebar .sidebar-brand {
            padding: 1.25rem 1rem 0.9rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.25rem;
            text-decoration: none;
            letter-spacing: -0.01em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        #sidebar .panel-pill {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
        }

        #sidebar .sidebar-nav {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        #sidebar .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.7rem 1rem;
            color: #e2e8f0;
            font-size: 0.92rem;
            font-weight: 500;
            border-radius: 6px;
            transition: all 0.18s ease;
            text-decoration: none;
        }

        #sidebar .nav-link:hover {
            color: #ffffff;
            background: var(--sidebar-hover);
        }

        #sidebar .nav-link.active {
            color: #ffffff;
            background: var(--sidebar-active);
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.22);
        }

        /* Main Content Wrapper */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
        }

        /* Topbar */
        #topbar {
            height: var(--topbar-height);
            background: #ffffff;
            border-bottom: 2px solid <?php echo e($isAdmin ? '#cbd5e1' : '#99f6e4'); ?>;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .user-avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: <?php echo e($isAdmin ? '#dbeafe' : '#ccfbf1'); ?>;
            border: 1.5px solid <?php echo e($isAdmin ? '#2563eb' : '#0d9488'); ?>;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: <?php echo e($isAdmin ? '#1e40af' : '#115e59'); ?>;
            font-size: 0.9rem;
        }

        .main-container {
            padding: 1.75rem;
            flex: 1;
        }

        /* Cards */
        .card {
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            background: #ffffff;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1.25rem;
            font-weight: 600;
            color: #0f172a;
        }

        /* Colour-coded Badges matching Figure 5.13 & 5.14 */
        .badge-priority-Critical { background-color: #dc2626; color: #ffffff; }
        .badge-priority-High { background-color: #ea580c; color: #ffffff; }
        .badge-priority-Medium { background-color: #f59e0b; color: #ffffff; }
        .badge-priority-Low { background-color: #64748b; color: #ffffff; }

        .badge-status-Open { background-color: #f59e0b; color: #ffffff; }
        .badge-status-In\ Progress { background-color: #0ea5e9; color: #ffffff; }
        .badge-status-Resolved { background-color: #16a34a; color: #ffffff; }
        .badge-status-Closed { background-color: #475569; color: #ffffff; }

        /* Mobile responsiveness */
        @media (max-width: 991.98px) {
            #sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            #sidebar.show {
                margin-left: 0;
            }
            #content-wrapper {
                margin-left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1030;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo e($isAdmin ? 'role-admin' : 'role-user'); ?>">

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="sidebar-brand">
            <span>BugTracker</span>
            <?php if($isAdmin): ?>
                <span class="panel-pill bg-primary text-white">Admin Panel</span>
            <?php else: ?>
                <span class="panel-pill" style="background-color: #ccfbf1; color: #115e59;">User Portal</span>
            <?php endif; ?>
        </a>

        <nav class="sidebar-nav">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-gauge-high fa-sm"></i>
                <span><?php echo e($isAdmin ? 'Dashboard' : 'My Dashboard'); ?></span>
            </a>

            <a href="<?php echo e(route('bugs.index')); ?>" class="nav-link <?php echo e(request()->routeIs('bugs.index', 'bugs.show', 'bugs.edit') ? 'active' : ''); ?>">
                <i class="fa-solid fa-bug fa-sm"></i>
                <span><?php echo e($isAdmin ? 'All Bugs' : 'My Bugs'); ?></span>
            </a>

            <a href="<?php echo e(route('bugs.create')); ?>" class="nav-link <?php echo e(request()->routeIs('bugs.create') ? 'active' : ''); ?>">
                <i class="fa-solid fa-circle-plus fa-sm"></i>
                <span>Report Bug</span>
            </a>

            <?php if($isAdmin): ?>
                <a href="<?php echo e(route('users.index')); ?>" class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">
                    <i class="fa-solid fa-users fa-sm"></i>
                    <span>Users</span>
                </a>
            <?php endif; ?>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="d-grid mt-2">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link border-0 bg-transparent w-100">
                    <i class="fa-solid fa-right-from-bracket fa-sm"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div id="content-wrapper">
        <!-- Top Navbar -->
        <header id="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" onclick="toggleSidebar()" aria-label="Toggle Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark"><?php echo $__env->yieldContent('page_header', 'Dashboard'); ?></h5>
                <?php if($isAdmin): ?>
                    <span class="badge bg-dark text-white d-none d-sm-inline-block">Admin Panel</span>
                <?php else: ?>
                    <span class="badge d-none d-sm-inline-block" style="background-color: #0d9488; color: #ffffff;">User Portal</span>
                <?php endif; ?>
            </div>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="fw-medium"><?php echo e(Auth::user()->name ?? 'User'); ?></span>
                    <?php if($isAdmin): ?>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.7rem;">Admin</span>
                    <?php else: ?>
                        <span class="badge border" style="background-color: #ccfbf1; color: #115e59; border-color: #99f6e4 !important; font-size: 0.7rem;">User</span>
                    <?php endif; ?>
                    <span class="user-avatar-circle">
                        <i class="fa-solid <?php echo e($isAdmin ? 'fa-user-shield' : 'fa-user'); ?>"></i>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <div class="dropdown-header small">
                            Signed in as<br><strong><?php echo e(Auth::user()->email ?? ''); ?></strong>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item small" href="<?php echo e(route('bugs.index')); ?>">
                            <i class="fa-solid fa-bug me-2 text-muted"></i><?php echo e($isAdmin ? 'All Bugs' : 'My Bugs'); ?>

                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item small" href="<?php echo e(route('bugs.create')); ?>">
                            <i class="fa-solid fa-plus me-2 text-muted"></i>Report Bug
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item small text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <!-- Main Body -->
        <main class="main-container">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="fa-solid fa-circle-check fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 shadow-sm" role="alert">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-2"></i>Please fix the errors below:</div>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/Laravel/Bug Tracking/resources/views/layouts/app.blade.php ENDPATH**/ ?>