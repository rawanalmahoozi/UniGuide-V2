@props(['title', 'lead' => null])
<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-ink">{{ $title }}</h1>
        @if ($lead)<p class="mt-1 max-w-2xl text-sm text-muted">{{ $lead }}</p>@endif
    </div>
    <div class="flex flex-wrap gap-2">{{ $slot }}</div>
</div>
