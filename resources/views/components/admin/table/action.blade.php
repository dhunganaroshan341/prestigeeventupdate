@props([
'id', // the record ID
'item', // the record object
])

<div class="dropdown">
    <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown">
        <i class="mdi mdi-dots-horizontal"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-end">
        <a href="javascript:void(0)" class="dropdown-item edit-item" data-id="{{ $id }}" data-item='@json($item)'>
            <i class="mdi mdi-pencil text-success me-1"></i> Edit
        </a>
        <a href="javascript:void(0)" class="dropdown-item delete-item" data-id="{{ $id }}">
            <i class="mdi mdi-trash-can text-danger me-1"></i> Delete
        </a>
    </div>
</div>