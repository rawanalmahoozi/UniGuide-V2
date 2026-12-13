{{-- Form field: label + input/textarea + error. --}}
@props(['name', 'label', 'value' => null, 'type' => 'text', 'rows' => null, 'hint' => null, 'dir' => null, 'required' => false])
<div {{ $attributes->only('class') }}>
    <label for="f_{{ $name }}" class="label">{{ $label }}@if($required) <span class="text-bad">*</span>@endif</label>
    @if ($rows)
        <textarea id="f_{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" @if($dir) dir="{{ $dir }}" @endif class="input" @required($required)>{{ old($name, $value) }}</textarea>
    @else
        <input id="f_{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" @if($dir) dir="{{ $dir }}" @endif class="input" @required($required)>
    @endif
    @if ($hint)<p class="hint">{{ $hint }}</p>@endif
    @error($name)<p class="field-error">{{ $message }}</p>@enderror
</div>
