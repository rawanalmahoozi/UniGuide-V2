<x-manage-layout :title="__('Scholarships')">
    <x-manage-title :title="__('Scholarships')" :lead="__('Scholarships from the government and other providers, shown on the public scholarship finder.')">
        <a href="{{ route('manage.scholarships.create') }}" class="btn btn-primary">+ {{ __('Add scholarship') }}</a>
    </x-manage-title>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>{{ __('Scholarship') }}</th><th>{{ __('Provider') }}</th><th>{{ __('Min. average') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
            <tbody>
            @forelse ($scholarships as $s)
                <tr>
                    <td class="font-medium text-ink">{{ $s->t('name') }}</td>
                    <td class="text-muted">{{ $s->provider ?: '—' }}</td>
                    <td class="tabular-nums">{{ rtrim(rtrim(number_format($s->min_gpa, 2), '0'), '.') }}%</td>
                    <td>@if($s->is_active)<span class="tag tag-ok">{{ __('Published') }}</span>@else<span class="tag tag-neutral">{{ __('Hidden') }}</span>@endif</td>
                    <td class="text-end"><a href="{{ route('manage.scholarships.edit', $s) }}" class="btn btn-secondary btn-sm">{{ __('Edit') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-muted">{{ __('No scholarships yet.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-manage-layout>
