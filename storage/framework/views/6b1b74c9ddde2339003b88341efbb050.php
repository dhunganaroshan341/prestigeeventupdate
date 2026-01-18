<?php if (isset($component)) { $__componentOriginal42f181ec49ea0f71f665e3c9f11b2ef2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal42f181ec49ea0f71f665e3c9f11b2ef2 = $attributes; } ?>
<?php $component = App\View\Components\Admin\CrudModal::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.crud-modal'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\CrudModal::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Add New Testimonial']); ?>
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" required>
        <div class="invalid-feedback">Please enter name.</div>
    </div>

    <div class="mb-3">
        <label for="designation" class="form-label">Designation</label>
        <input type="text" class="form-control" id="designation">
    </div>

    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" rows="3" required></textarea>
        <div class="invalid-feedback">Please enter a message.</div>
    </div>

    <?php if (isset($component)) { $__componentOriginal9077603844a052ca783124b5fd1131be = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9077603844a052ca783124b5fd1131be = $attributes; } ?>
<?php $component = App\View\Components\Admin\Form\Status::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.form.status'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Form\Status::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9077603844a052ca783124b5fd1131be)): ?>
<?php $attributes = $__attributesOriginal9077603844a052ca783124b5fd1131be; ?>
<?php unset($__attributesOriginal9077603844a052ca783124b5fd1131be); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9077603844a052ca783124b5fd1131be)): ?>
<?php $component = $__componentOriginal9077603844a052ca783124b5fd1131be; ?>
<?php unset($__componentOriginal9077603844a052ca783124b5fd1131be); ?>
<?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal42f181ec49ea0f71f665e3c9f11b2ef2)): ?>
<?php $attributes = $__attributesOriginal42f181ec49ea0f71f665e3c9f11b2ef2; ?>
<?php unset($__attributesOriginal42f181ec49ea0f71f665e3c9f11b2ef2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal42f181ec49ea0f71f665e3c9f11b2ef2)): ?>
<?php $component = $__componentOriginal42f181ec49ea0f71f665e3c9f11b2ef2; ?>
<?php unset($__componentOriginal42f181ec49ea0f71f665e3c9f11b2ef2); ?>
<?php endif; ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/admin/pages/testimonials/create-modal.blade.php ENDPATH**/ ?>