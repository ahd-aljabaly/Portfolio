@props(['name' => '', 'label' => '', 'oldimage' => ''])

@if ($label)
    <label for="{{ $name }}" class="form-label">{{ $label }}</label>
@endif

<input type="file" name="{{ $name }}" id="{{ $name }}"
 class="form-control @error($name) is-invalid @enderror" />

 @if ($oldimage)
    <div class="mt-2">
        <img src="{{ asset($oldimage) }}" alt="old Image" width="120">
    </div>
     
 @endif

@error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
@enderror