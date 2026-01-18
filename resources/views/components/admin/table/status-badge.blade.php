@props([
'status' // expects instance of App\Enums\Status
])

@php
use App\Enums\Status;

$color = match($status) {
Status::Active => 'success',
Status::Inactive => 'warning',
default => 'secondary',
};
@endphp

<span class="badge bg-{{ $color }}">
    {{ $status->value ?? 'Unknown' }}
</span>