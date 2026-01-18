<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
'id', // the record ID
'item', // the record object
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
'id', // the record ID
'item', // the record object
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="dropdown">
    <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown">
        <i class="mdi mdi-dots-horizontal"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-end">
        <a href="javascript:void(0)" class="dropdown-item edit-item" data-id="<?php echo e($id); ?>" data-item='<?php echo json_encode($item, 15, 512) ?>'>
            <i class="mdi mdi-pencil text-success me-1"></i> Edit
        </a>
        <a href="javascript:void(0)" class="dropdown-item delete-item" data-id="<?php echo e($id); ?>">
            <i class="mdi mdi-trash-can text-danger me-1"></i> Delete
        </a>
    </div>
</div><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/components/admin/table/action.blade.php ENDPATH**/ ?>