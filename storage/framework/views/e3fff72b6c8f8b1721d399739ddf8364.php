<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
'status' // expects instance of App\Enums\Status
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
'status' // expects instance of App\Enums\Status
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
use App\Enums\Status;

$color = match($status) {
Status::Active => 'success',
Status::Inactive => 'warning',
default => 'secondary',
};
?>

<span class="badge bg-<?php echo e($color); ?>">
    <?php echo e($status->value ?? 'Unknown'); ?>

</span><?php /**PATH /home/roshan/laravel-projects/Peakora/skoteprestigejan18/resources/views/components/admin/table/status-badge.blade.php ENDPATH**/ ?>