@props([
    'type' => '',
    'name' => '',
    'oldval' => '',
    'label' => '',
    'placeholder' => '',
    'min' => '',
    'max' => '',
])

@if ($label)
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
@endif

<input min="{{ $min }}" max="{{ $max }}" type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $oldval) }}"
    class="form-control @error($name) is-invalid @enderror" placeholder="{{ $placeholder }}" />
@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror
