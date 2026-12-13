{{-- UniGuide assistant (chatbot). Answers come from /chatbot (ChatBotController). --}}
<div id="chatWidget" class="fixed bottom-5 end-5 z-40">
    <div id="chatBox" class="mb-3 hidden w-[calc(100vw-2.5rem)] max-w-sm overflow-hidden rounded-xl bg-white shadow-xl ring-1 ring-black/5 sm:w-96"
         role="dialog" aria-labelledby="chatTitle">
        <div class="flex items-center justify-between bg-accent px-4 py-3 text-white">
            <div>
                <p id="chatTitle" class="text-sm font-semibold">{{ __('UniGuide assistant') }}</p>
                <p class="text-xs text-white/70">{{ __('Ask about universities, majors and scholarships') }}</p>
            </div>
            <button type="button" onclick="toggleChat()" class="rounded p-1 hover:bg-white/10" aria-label="{{ __('Close') }}">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div id="chatLog" class="h-80 space-y-3 overflow-y-auto bg-paper p-4 text-sm" aria-live="polite">
            <div class="max-w-[85%] rounded-xl border border-line bg-white px-3 py-2 whitespace-pre-line">{{ __('Hello! How can I help you today? For example: "Which universities offer cybersecurity?"') }}</div>
        </div>
        <form id="chatForm" class="flex border-t border-line" onsubmit="sendChat(event)">
            <label for="chatInput" class="sr-only">{{ __('Your question') }}</label>
            <input id="chatInput" type="text" maxlength="500" autocomplete="off" placeholder="{{ __('Type your question…') }}" class="min-w-0 flex-1 px-3 py-3 text-sm focus:outline-none">
            <button class="bg-accent px-4 text-sm font-semibold text-white hover:bg-accent-2">{{ __('Send') }}</button>
        </form>
    </div>
    <button type="button" onclick="toggleChat()" class="ms-auto flex h-14 w-14 items-center justify-center rounded-full bg-accent text-white shadow-lg hover:bg-accent-2" aria-controls="chatBox" aria-label="{{ __('Ask UniGuide') }}" title="{{ __('Ask UniGuide') }}">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8M8 14h5m-9 6l2.5-3H18a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z"/></svg>
    </button>
</div>

<script>
function toggleChat() {
    const box = document.getElementById('chatBox');
    box.classList.toggle('hidden');
    if (!box.classList.contains('hidden')) document.getElementById('chatInput').focus();
}

// Messages are added with textContent (never innerHTML) so text from the
// server or the user can't inject HTML into the page.
function addBubble(text, who) {
    const log = document.getElementById('chatLog');
    const div = document.createElement('div');
    div.className = who === 'user'
        ? 'ms-auto max-w-[85%] rounded-xl border-s-4 border-accent bg-accent-soft px-3 py-2 text-green-900 whitespace-pre-line'
        : who === 'error'
            ? 'max-w-[85%] rounded-xl border border-bad/30 bg-bad-soft px-3 py-2 text-bad whitespace-pre-line'
            : 'max-w-[85%] rounded-xl border border-line bg-white px-3 py-2 whitespace-pre-line';
    div.textContent = text;
    log.appendChild(div);
    log.scrollTop = log.scrollHeight;
    return div;
}

async function sendChat(e) {
    e.preventDefault();
    const input = document.getElementById('chatInput');
    const msg = input.value.trim();
    if (!msg) return;
    input.value = '';
    addBubble(msg, 'user');
    const typing = addBubble('…', 'bot');

    try {
        const res = await fetch('{{ route('chatbot') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ message: msg }),
        });
        if (!res.ok) throw new Error(res.status);
        const data = await res.json();
        typing.remove();
        addBubble(data.answer, 'bot');
    } catch (err) {
        typing.remove();
        addBubble(@json(__('Something went wrong. Please try again.')), 'error');
    }
}
</script>
