<div class="form-check">
    <input class="form-check-input" name="fields[]" type="checkbox" value="{{ $name }}" id="field_{{ $name }}"
        {{ $checked ? 'checked' : '' }} >
    <label class="form-check-label " for="field_{{ $name }}" style="color: black;">
        {{ $label }}
    </label>
</div>