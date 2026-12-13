<section class="panel mt-8">
    <div class="panel-head">
        <h2 class="panel-title">{{ __('Data completeness') }}</h2>
        <span class="text-xs text-muted">{{ __('Programs with a description') }}</span>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>{{ __('University') }}</th><th>{{ __('Programs') }}</th><th class="w-1/2">{{ __('Completeness') }}</th><th>{{ __('Verified') }}</th></tr></thead>
            <tbody>
            @foreach ($coverage as $u)
                <tr>
                    <td><a href="{{ route('manage.universities.edit', $u) }}" class="font-medium text-ink hover:underline">{{ $u->t('name') }}</a></td>
                    <td class="tabular-nums">{{ $u->described_count }} / {{ $u->majors_count }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper">
                                <div class="h-full {{ $u->coverage >= 80 ? 'bg-ok' : ($u->coverage >= 40 ? 'bg-warn' : 'bg-bad') }}" style="width: {{ $u->coverage }}%"></div>
                            </div>
                            <span class="w-10 text-end text-xs tabular-nums text-muted">{{ $u->coverage }}%</span>
                        </div>
                    </td>
                    <td class="text-xs text-muted">{{ $u->verified_at?->translatedFormat('j M Y') ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
