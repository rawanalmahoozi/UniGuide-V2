{{-- Arabic fields are optional, so they are folded away to keep forms short. --}}
<details class="panel group" @if($errors->hasAny($attributes->get('fields', []))) open @endif>
    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4">
        <span>
            <span class="panel-title">{{ __('Arabic version') }}</span>
            <span class="ms-2 text-xs text-muted">{{ __('Optional — if empty, the English text is shown') }}</span>
        </span>
        <span class="text-muted transition group-open:rotate-180">⌄</span>
    </summary>
    <div class="grid gap-5 border-t border-line px-5 py-5 md:grid-cols-2" dir="rtl">
        {{ $slot }}
    </div>
</details>
