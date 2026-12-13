<x-layout :title="__('Request sent')">
    <div class="wrap flex justify-center py-20">
        <div class="max-w-lg rounded-xl bg-emerald-300 px-8 py-10 text-center text-emerald-950 shadow-sm">
            <p class="text-xl font-bold">{{ __('Request sent!') }} 🎉</p>
            <p class="mt-2 text-sm leading-6">{{ __('A UniGuide admin will review your request. Once it is approved, you can sign in with the email and password you chose.') }}</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-6">{{ __('Back to home') }}</a>
        </div>
    </div>
</x-layout>
