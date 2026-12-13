@if ($requests->isEmpty())
    <p class="px-5 py-8 text-center text-sm text-muted">{{ __('No submissions yet.') }}</p>
@else
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr>
                <th>{{ __('Change') }}</th>
                @if ($showUniversity ?? true)<th>{{ __('University') }}</th>@endif
                <th>{{ __('Submitted') }}</th><th>{{ __('Status') }}</th><th></th>
            </tr></thead>
            <tbody>
            @foreach ($requests as $cr)
                <tr>
                    <td><span class="font-medium text-ink">{{ __(ucfirst($cr->action)) }}</span> · {{ $cr->label() }}
                        @if ($cr->review_note)<p class="mt-1 text-xs text-muted">“{{ $cr->review_note }}”</p>@endif</td>
                    @if ($showUniversity ?? true)<td class="text-muted">{{ $cr->university->t('name') }}</td>@endif
                    <td class="whitespace-nowrap text-muted">{{ $cr->user->name }}<br><span class="text-xs">{{ $cr->created_at->translatedFormat('j M Y, H:i') }}</span></td>
                    <td><x-status-tag :status="$cr->status"/></td>
                    <td class="text-end"><a href="{{ route('manage.reviews.show', $cr) }}" class="btn btn-secondary btn-sm">{{ auth()->user()->isAdmin() && $cr->status === 'pending' ? __('Review') : __('Details') }}</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
