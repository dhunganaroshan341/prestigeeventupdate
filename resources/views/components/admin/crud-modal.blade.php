<div class="modal fade" id="{{ $id ?? 'crudModal' }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title ?? 'Add New Item' }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="{{ $formId ?? 'crudForm' }}" class="needs-validation" novalidate>
                    {{ $slot }}
                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $cancelText ??
                            'Cancel' }}</button>
                        <button type="submit" class="btn btn-success">{{ $submitText ?? 'Save' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>