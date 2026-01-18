<?php $__env->startSection('title'); ?>
Leads
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<link href="<?php echo e(URL::asset('build/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css')); ?>" rel="stylesheet" />
<link href="<?php echo e(URL::asset('build/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css')); ?>"
    rel="stylesheet" />
<style>
    ul.pagination li.page-item a.page-link {
        padding: 0.25rem 0.5rem;
        /* smaller buttons */
        font-size: 0.875rem;
        /* smaller font */
    }

    ul.pagination li.page-item span.page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .pagination svg {
        width: 1em;
        height: 1em;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->startComponent('components.breadcrumb'); ?>
<?php $__env->slot('li_1'); ?>
CMS
<?php $__env->endSlot(); ?>
<?php $__env->slot('title'); ?>
Leads
<?php $__env->endSlot(); ?>
<?php echo $__env->renderComponent(); ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                
                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>S.N</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Organization</th>
                                    <th>Children</th>
                                    <!-- <th>Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <!-- <td><?php echo e($leads->firstItem() + $index); ?></td> -->
                                    <td><?php echo e($index + 1); ?></td>
                                    <td><?php echo e($lead->name); ?></td>
                                    <td><?php echo e($lead->phone); ?></td>
                                    <td><?php echo e($lead->organization); ?></td>
                                    <td>
                                        <?php if($lead->children->count()): ?>
                                        <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                            data-bs-target="#childrenModal"
                                            onclick='showChildren(<?php echo json_encode($lead->children, 15, 512) ?>)'>
                                            View Children (<?php echo e($lead->children->count()); ?>)
                                        </button>
                                        <?php else: ?>
                                        <span class="text-muted">No Children</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- <td>
                                        <form action="<?php echo e(route('admin.leads.destroy', ['id' => $lead->id])); ?>"
                                            method="POST" onsubmit="return confirm('Are you sure?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td> -->


                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No leads found
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <div class="d-md-none">
                    <?php $__empty_1 = true; $__currentLoopData = $leads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $lead): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">

                            <div class="mb-2">
                                <small class="text-muted">S.N</small>
                                <div class="fw-semibold">
                                    <?php echo e($leads->firstItem() + $index); ?>

                                </div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Name</small>
                                <div><?php echo e($lead->name); ?></div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Phone</small>
                                <div><?php echo e($lead->phone); ?></div>
                            </div>

                            <div class="mb-2">
                                <small class="text-muted">Organization</small>
                                <div><?php echo e($lead->organization); ?></div>
                            </div>

                            <div>
                                <small class="text-muted">Children</small><br>
                                <?php if($lead->children->count()): ?>
                                <button class="btn btn-sm btn-info mt-1" data-bs-toggle="modal"
                                    data-bs-target="#childrenModal" onclick='showChildren(<?php echo json_encode($lead->children, 15, 512) ?>)'>
                                    View Children (<?php echo e($lead->children->count()); ?>)
                                </button>
                                <?php else: ?>
                                <span class="text-muted">No Children</span>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center text-muted">
                        No leads found
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="mt-3 d-flex justify-content-center">
                    <?php echo e($leads->links('pagination::bootstrap-5')); ?>

                </div>



            </div>
        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="childrenModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Children Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <ul id="childrenList" class="list-group"></ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<style>
    ul.pagination li.page-item a.page-link {
        padding: 0.25rem 0.5rem;
        /* smaller buttons */
        font-size: 0.875rem;
        /* smaller font */
    }

    ul.pagination li.page-item span.page-link {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .pagination svg {
        width: 1em;
        height: 1em;
    }
</style>
<script>
    function showChildren(children) {
        const list = document.getElementById('childrenList');
        list.innerHTML = '';

        if (!children.length) {
            list.innerHTML = '<li class="list-group-item text-muted">No children found</li>';
            return;
        }

        children.forEach(child => {
            list.innerHTML += `
            <li class="list-group-item">
                <strong>Name:</strong> ${child.name ?? 'N/A'}<br>
                <strong>Qualification:</strong> ${child.qualification ?? '-'}<br>
                <strong>Location:</strong> ${child.location ?? '-'}<br>
                <strong>Married:</strong> ${child.married ? 'Yes' : 'No'}
            </li>`;
        });
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/admin/pages/leads/index.blade.php ENDPATH**/ ?>