<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Leads | Prestige Events</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/style.css')); ?>">

    <style>
        /* Mobile-specific styles for lead-mobile */
        .lead-mobile {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .lead-mobile .btn {
            font-size: 0.9rem;
            padding: 0.4rem 0.6rem;
        }

        @media (min-width: 992px) {

            /* Hide on large screens and above (Bootstrap lg breakpoint) */
            .lead-mobile {
                display: none !important;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body class="d-flex flex-column min-vh-100">

    <?php echo $__env->make('frontend.includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- BREADCRUMB -->
    <h3 class="page-title mb-3">
        <i class="bi bi-people-fill text-primary"></i> Create Leads
    </h3>

    <!-- Mobile-only action buttons -->
    <div class="lead-mobile">
        <a href="<?php echo e(route('leads.create')); ?>" class="btn btn-primary btn-sm w-100 w-lg-auto">
            <i class="bi bi-person-plus-fill me-1"></i>
            Add Lead
        </a>

        <a href="<?php echo e(route('prestige.pdf')); ?>" class="btn btn-success mt-2 btn-sm w-100 w-lg-auto" target="_blank">
            <i class="bi bi-file-pdf me-1"></i>
            Prestige Directory
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    <?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/includes/header.blade.php ENDPATH**/ ?>