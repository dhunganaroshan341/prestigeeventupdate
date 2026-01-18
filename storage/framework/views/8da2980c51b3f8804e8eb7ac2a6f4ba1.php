<?php $__env->startSection('content'); ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('leads.index')); ?>">
                <i class="bi bi-house"></i> Home
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <i class="bi bi-people"></i> Leads
        </li>
    </ol>
</nav>
<!-- LEADS -->
<?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
<div class="card mb-4">
    <div class="card-body">

        <!-- Lead Info -->
        <div class="row mb-2 lead-meta">
            <div class="col-md-4">
                <i class="bi bi-person"></i>
                <strong><?php echo e($lead->name); ?></strong>
            </div>
            <div class="col-md-4">
                <i class="bi bi-telephone"></i>
                <?php echo e($lead->phone ?? '-'); ?>

            </div>
            <div class="col-md-4">
                <i class="bi bi-building"></i>
                <?php echo e($lead->organization ?? '-'); ?>

            </div>
        </div>

        <!-- Children -->
        <div class="mt-3">
            <strong>
                <i class="bi bi-people"></i> Children
            </strong>

            <?php if($lead->children->count()): ?>
            <div class="mt-2">
                <?php $__currentLoopData = $lead->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="child-box">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong><?php echo e($child->name); ?></strong>
                            <span class="text-muted">
                                (<?php echo e($child->qualification ?? 'N/A'); ?>

                                • <?php echo e($child->location ?? 'N/A'); ?>)
                            </span>
                        </div>

                        <span class="badge <?php echo e($child->married ? 'badge-married' : 'badge-single'); ?> badge-sm">
                            <?php echo e($child->married ? 'Married' : 'Single'); ?>

                        </span>


                    </div>

                    <?php if($child->married && $child->spouse): ?>
                    <div class="mt-1 text-muted">
                        <i class="bi bi-person-check"></i>
                        Spouse: <?php echo e($child->spouse->spouse_name); ?>

                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php else: ?>
            <span class="text-muted">
                <i class="bi bi-info-circle"></i> No children
            </span>
            <?php endif; ?>
        </div>

    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle-fill"></i> No leads found.
</div>
<?php endif; ?>

<!-- PAGINATION -->
<?php if($leads->hasPages()): ?>
<div class="d-flex justify-content-center mt-4">
    <?php echo e($leads->links('pagination::bootstrap-5')); ?>

</div>
<?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layout.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/leads/list.blade.php ENDPATH**/ ?>