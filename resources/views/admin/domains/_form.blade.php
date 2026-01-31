<div class="mb-3">
    <label for="domain_name" class="form-label">Domain Name</label>
    <input type="text" class="form-control" id="domain_name" name="domain_name" value="{{ old('domain_name', $domain->domain_name ?? '') }}" required>
</div>
<div class="mb-3 form-check">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $domain->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Active</label>
</div>
<button type="submit" class="btn btn-primary">Submit</button>