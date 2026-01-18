<?php $__env->startPush('styles'); ?>
<style>
    body {
        background-color: #f4f6f9;
        font-family: "Segoe UI", Roboto, Arial, sans-serif;
    }

    /* Header & UI */
    .page-title {
        font-weight: 600;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
    }

    .breadcrumb a {
        text-decoration: none;
        font-weight: 500;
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

    .btn-add {
        background-color: #1cc88a;
        color: #fff;
    }

    .btn-add:hover {
        background-color: #17a673;
    }

    .remove-btn {
        width: 100%;
        border-radius: 6px;
    }

    /* ===== Mobile Responsive Table ===== */
    @media (max-width: 768px) {
        .responsive-table thead {
            display: none;
        }

        .responsive-table tbody tr {
            display: block;
            background: #fff;
            margin-bottom: 1rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
            padding: 12px;
        }

        .responsive-table tbody td {
            display: flex;
            flex-direction: column;
            border: none;
            padding: 8px 0;
        }

        .responsive-table tbody td::before {
            content: attr(data-label);
            font-size: 12px;
            font-weight: 600;
            color: #6c757d;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: .03em;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- BREADCRUMB -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('leads.index')); ?>">Home</a>
        </li>
        <li class="breadcrumb-item">
            <a href="<?php echo e(route('leads.index')); ?>">Leads</a>
        </li>
        <li class="breadcrumb-item active">Create Lead</li>
    </ol>
</nav>

<h3 class="page-title mb-4">Create Lead</h3>

<form method="POST" action="<?php echo e(route('leads.store')); ?>" novalidate>
    <?php echo csrf_field(); ?>

    <!-- Lead Info -->
    <div class="card mb-4">
        <div class="card-header">Lead Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required minlength="3">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Phone *</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Organization</label>
                    <input type="text" name="organization" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Family -->
    <div class="card mb-4">
        <div class="card-header">Family Information</div>
        <div class="card-body">
            <label class="form-label">Has Children?</label>
            <select id="has_children" class="form-select">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
        </div>
    </div>

    <!-- Children Section -->
    <div class="card mb-4 d-none" id="children_section">
        <div class="card-header">Children Details</div>
        <div class="card-body">

            <table class="table table-bordered responsive-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Qualification</th>
                        <th>Location</th>
                        <th>Married</th>
                        <th>Spouse</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="children_table"></tbody>
            </table>

            <button type="button" class="btn btn-add btn-sm" onclick="addChild()">
                + Add Child
            </button>
        </div>
    </div>

    <div class="text-center text-lg-end mb-2 pb-2">
        <button type="submit" class="btn btn-primary px-4">Save Lead</button>
    </div>

</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    let childIndex = 0;

    const hasChildren = document.getElementById('has_children');
    const childrenSection = document.getElementById('children_section');
    const childrenTable = document.getElementById('children_table');

    hasChildren.addEventListener('change', () => {
        const show = hasChildren.value === '1';
        childrenSection.classList.toggle('d-none', !show);

        if (show && childrenTable.children.length === 0) {
            addChild();
        }
    });

    function addChild() {
        const row = document.createElement('tr');

        row.innerHTML = `
        <td data-label="Name">
            <input required class="form-control"
                name="children[${childIndex}][name]">
        </td>

        <td data-label="Qualification">
            <input class="form-control"
                name="children[${childIndex}][qualification]">
        </td>

        <td data-label="Location">
            <input class="form-control"
                name="children[${childIndex}][location]">
        </td>

        <td data-label="Married">
            <select class="form-select married"
                name="children[${childIndex}][married]">
                <option value="0">No</option>
                <option value="1">Yes</option>
            </select>
        </td>

        <td data-label="Spouse">
            <input class="form-control spouse d-none"
                name="children[${childIndex}][spouse_name]"
                placeholder="Spouse Name">
        </td>

        <td data-label="Action">
            <button type="button"
                class="btn btn-danger btn-sm remove-btn"
                onclick="this.closest('tr').remove()">
                Remove
            </button>
        </td>
    `;

        childrenTable.appendChild(row);

        const married = row.querySelector('.married');
        const spouse = row.querySelector('.spouse');

        married.addEventListener('change', () => {
            const marriedYes = married.value === '1';
            spouse.classList.toggle('d-none', !marriedYes);
            spouse.required = marriedYes;
        });

        childIndex++;
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('frontend.layout.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/frontend/leads/create.blade.php ENDPATH**/ ?>