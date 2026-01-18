<!-- Success Message -->
<?php if(session('success')): ?>
<div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
    <?php echo e(session('success')); ?>

</div>
<?php endif; ?>

<!-- Error Message -->
<?php if(session('error')): ?>
<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
    <?php echo e(session('error')); ?>

</div>
<?php endif; ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/components/session-success.blade.php ENDPATH**/ ?>