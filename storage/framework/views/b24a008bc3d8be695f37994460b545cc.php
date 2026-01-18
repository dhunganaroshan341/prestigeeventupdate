<?php $__env->startSection('title'); ?> Testimonials <?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link href="<?php echo e(URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet"
    type="text/css" />
<link href="<?php echo e(URL::asset('build/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')); ?>"
    rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('components.breadcrumb'); ?>
<?php $__env->slot('li_1'); ?> CMS <?php $__env->endSlot(); ?>
<?php $__env->slot('title'); ?> Testimonials <?php $__env->endSlot(); ?>
<?php echo $__env->renderComponent(); ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row mb-2">
                    <!-- <div class="col-sm-4">
                        <input type="text" class="form-control" id="searchTableList" placeholder="Search...">
                    </div> -->
                    <div class="col-sm-8 text-sm-start">
                        <button class="btn btn-success btn-rounded add-item" data-bs-toggle="modal"
                            data-bs-target="#crudModal">
                            <i class="mdi mdi-plus me-1"></i> Add New Testimonial
                        </button>

                    </div>
                </div>

                <div class="table-responsive">
                    <table id="crud-table" class="table table-bordered dt-responsive nowrap w-100">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<!-- Generic CRUD Modal -->
<?php echo $__env->make('admin.pages.testimonials.create-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>

<script src="<?php echo e(URL::asset('build/libs/datatables.net/js/jquery.dataTables.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/datatables.net-responsive/js/dataTables.responsive.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js')); ?>"></script>

<?php echo app('Illuminate\Foundation\Vite')([
'resources/js/crud/generic-crud.js',
'resources/js/admin/testimonial/testimonial-generic-crud.js'
]); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/admin/pages/testimonials/index.blade.php ENDPATH**/ ?>