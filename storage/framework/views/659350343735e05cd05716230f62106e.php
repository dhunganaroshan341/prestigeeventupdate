<?php $__env->startPush('styles'); ?>
<style>
    body {
        background-color: #f4f6f9;
        font-family: "Segoe UI", Roboto, Arial, sans-serif;
    }

    /* Header */
    .app-header {
        background: linear-gradient(135deg, #111827, #1f2937);
        color: #fff;
        padding: 14px 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
    }

    .brand {
        font-size: 20px;
        font-weight: 600;
        letter-spacing: .4px;
    }

    .tagline {
        font-size: 12px;
        opacity: .7;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 1rem;
    }

    .breadcrumb a {
        text-decoration: none;
        color: #4e73df;
        font-weight: 500;
    }

    .breadcrumb-item.active {
        color: #6c757d;
        font-weight: 500;
    }

    .page-title {
        font-weight: 600;
    }

    .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, .06);
    }

    .card-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: #fff;
        font-weight: 500;
        border-radius: 10px 10px 0 0;
    }

    .form-label {
        font-weight: 500;
        font-size: 14px;
    }

    .table thead th {
        background-color: #f8f9fc;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .btn-add {
        background-color: #1cc88a;
        color: #fff;
    }

    .btn-add:hover {
        background-color: #17a673;
        color: #fff;
    }

    .remove-btn {
        border-radius: 50%;
        width: 32px;
        height: 32px;
        padding: 0;
        line-height: 28px;
    }

    .spouse-field {
        background-color: #fffaf0;
    }

    .icon-label i {
        margin-right: 6px;
        color: #4e73df;
    }
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- BREADCRUMB -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('leads.index')); ?>">
                <i class="bi bi-house"></i> Home
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('leads.index')); ?>">
                <i class="bi bi-people"></i> Leads
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            <i class="bi bi-person-plus"></i> Create Lead
        </li>
    </ol>
</nav>

<h3 class="page-title mb-4">
    <i class="bi bi-person-plus-fill text-primary"></i> Create Lead
</h3>

<form method="POST" action="<?php echo e(route('leads.update', ['id'=>$lead->id])); ?>" class="needs-validation" novalidate>
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?> <!-- Required for update -->

    <!-- Lead Information -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-person-badge"></i> Lead Information
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label icon-label">
                        <i class="bi bi-person"></i> Name *
                    </label>
                    <input type="text" name="name" class="form-control" required minlength="3"
                        value="<?php echo e(old('name', $lead->name)); ?>">
                    <div class="invalid-feedback">Please enter a valid name.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label icon-label">
                        <i class="bi bi-telephone"></i> Phone *
                    </label>
                    <input type="tel" name="phone" class="form-control" required pattern="[0-9]{7,15}"
                        value="<?php echo e(old('phone', $lead->phone)); ?>">
                    <div class="invalid-feedback">Enter a valid phone number.</div>
                </div>

                <div class="col-md-4">
                    <label class="form-label icon-label">
                        <i class="bi bi-building"></i> Organization
                    </label>
                    <input type="text" name="organization" class="form-control"
                        value="<?php echo e(old('organization', $lead->organization)); ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Family Info -->
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-people"></i> Family Information
        </div>
        <div class="card-body">
            <label class="form-label icon-label">
                <i class="bi bi-person-hearts"></i> Has Children?
            </label>
            <select id="has_children" class="form-select" onchange="toggleChildrenSection()">
                <option value="0" <?php echo e($lead->children->isEmpty() ? 'selected' : ''); ?>>No</option>
                <option value="1" <?php echo e($lead->children->isNotEmpty() ? 'selected' : ''); ?>>Yes</option>
            </select>
        </div>
    </div>

    <!-- Children Section -->
    <div class="card mb-4 <?php echo e($lead->children->isEmpty() ? 'd-none' : ''); ?>" id="children_section">
        <div class="card-header">
            <i class="bi bi-person-lines-fill"></i> Children Details
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th><i class="bi bi-person"></i> Name</th>
                        <th><i class="bi bi-mortarboard"></i> Qualification</th>
                        <th><i class="bi bi-geo-alt"></i> Location</th>
                        <th><i class="bi bi-heart"></i> Married</th>
                        <th><i class="bi bi-person-check"></i> Spouse</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="children_table">
                    <?php $__currentLoopData = $lead->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><input type="text" name="children[<?php echo e($loop->index); ?>][name]" class="form-control"
                                value="<?php echo e($child->name); ?>"></td>
                        <td><input type="text" name="children[<?php echo e($loop->index); ?>][qualification]" class="form-control"
                                value="<?php echo e($child->qualification); ?>"></td>
                        <td><input type="text" name="children[<?php echo e($loop->index); ?>][location]" class="form-control"
                                value="<?php echo e($child->location); ?>"></td>
                        <td>
                            <select name="children[<?php echo e($loop->index); ?>][married]" class="form-select married-select"
                                onchange="toggleSpouse(this, <?php echo e($loop->index); ?>)">
                                <option value="0" <?php echo e($child->married ? '' : 'selected'); ?>>No</option>
                                <option value="1" <?php echo e($child->married ? 'selected' : ''); ?>>Yes</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" name="children[<?php echo e($loop->index); ?>][spouse]" class="form-control"
                                value="<?php echo e($child->spouse?->name); ?>" <?php echo e($child->married ? '' : 'disabled'); ?>>
                        </td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeChild(this)"><i
                                    class="bi bi-trash"></i></button></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <button type="button" class="btn btn-add btn-sm" onclick="addChild()">
                <i class="bi bi-plus-circle"></i> Add Child
            </button>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-save"></i> Update Lead
        </button>
    </div>
</form>

</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script>
    let childIndex = 0;

    const hasChildren = document.getElementById('has_children');
    const childrenSection = document.getElementById('children_section');
    const childrenTable = document.getElementById('children_table');

    hasChildren.addEventListener('change', () => {
        childrenSection.classList.toggle('d-none', hasChildren.value !== '1');
    });

    function addChild() {
        const row = document.createElement('tr');
        row.innerHTML = `
        <td><input required class="form-control" name="children[${childIndex}][name]"></td>
        <td><input class="form-control" name="children[${childIndex}][qualification]"></td>
        <td><input class="form-control" name="children[${childIndex}][location]"></td>
        <td>
            <select class="form-select married">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
        </td>
        <td>
            <input class="form-control spouse d-none"
                   name="children[${childIndex}][spouse_name]"
                   placeholder="Spouse Name">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm remove-btn"
                    onclick="this.closest('tr').remove()">
                <i class="bi bi-x"></i>
            </button>
        </td>
    `;
        childrenTable.appendChild(row);

        const married = row.querySelector('.married');
        const spouse = row.querySelector('.spouse');

        married.addEventListener('change', () => {
            spouse.classList.toggle('d-none', married.value !== '1');
            spouse.required = married.value === '1';
        });

        childIndex++;
    }
</script>
<?php echo $__env->make('frontend.layout.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/leads/edit.blade.php ENDPATH**/ ?>