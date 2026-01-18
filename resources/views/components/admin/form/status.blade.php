<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select" id="status" name="status" required>
        @foreach(\App\Enums\Status::cases() as $status)
        <option value="{{ $status->value }}">{{ ucfirst($status->value) }}</option>
        @endforeach
    </select>
</div>