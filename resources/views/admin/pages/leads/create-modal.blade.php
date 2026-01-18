<x-admin.crud-modal title="Add New Testimonial">
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" required>
        <div class="invalid-feedback">Please enter name.</div>
    </div>

    <div class="mb-3">
        <label for="designation" class="form-label">Designation</label>
        <input type="text" class="form-control" id="designation">
    </div>

    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" rows="3" required></textarea>
        <div class="invalid-feedback">Please enter a message.</div>
    </div>

    <x-admin.form.status />
</x-admin.crud-modal>