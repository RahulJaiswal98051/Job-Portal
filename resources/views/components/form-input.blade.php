
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" class="form-control @error('{{ $name }}') is-invalid @enderror" value="{{ old($name) }}" @if($required) required @endif>
    @error('{{ $name }}')
        <div class="invalid-feedback">
            <strong>{{ $message }}</strong>
        </div>
    @enderror
</div>
