<x-manage-layout :title="__('Universities')">
    <x-manage-title :title="__('Universities')" :lead="__('Edit any university directly. Your changes are published immediately.')">
        <a href="{{ route('manage.universities.create') }}" class="btn btn-primary">+ {{ __('Add university') }}</a>
    </x-manage-title>
    <div class="panel overflow-x-auto">
        <table class="table">
            <thead><tr><th>{{ __('University') }}</th><th>{{ __('Type') }}</th><th>{{ __('Colleges') }}</th><th>{{ __('Programs') }}</th><th>{{ __('Pending') }}</th><th>{{ __('Verified') }}</th><th></th></tr></thead>
            <tbody>
            @foreach ($universities as $u)
                <tr>
                    <td class="font-medium text-ink">{{ $u->t('name') }}</td>
                    <td>{{ $u->type === 'public' ? __('Public') : __('Private') }}</td>
                    <td class="tabular-nums">{{ $u->colleges_count }}</td>
                    <td class="tabular-nums">{{ $u->majors_count }}</td>
                    <td>@if($u->pending_count)<span class="tag tag-warn">{{ $u->pending_count }}</span>@else<span class="text-muted">—</span>@endif</td>
                    <td class="text-xs text-muted">{{ $u->verified_at?->translatedFormat('j M Y') ?? '—' }}</td>
                    <td class="text-end"><a href="{{ route('manage.universities.edit', $u) }}" class="btn btn-secondary btn-sm">{{ __('Manage') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-manage-layout>
