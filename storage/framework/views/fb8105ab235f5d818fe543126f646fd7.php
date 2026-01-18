<div class="modal fade" id="<?php echo e($id ?? 'crudModal'); ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e($title ?? 'Add New Item'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="<?php echo e($formId ?? 'crudForm'); ?>" class="needs-validation" novalidate>
                    <?php echo e($slot); ?>

                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo e($cancelText ??
                            'Cancel'); ?></button>
                        <button type="submit" class="btn btn-success"><?php echo e($submitText ?? 'Save'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/components/admin/crud-modal.blade.php ENDPATH**/ ?>