<x-layout :title="__('Sign in')">
    <div class="wrap flex justify-center py-14">
        <div class="w-full max-w-md">
            <div class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-ink">{{ __('Sign in') }}</h1>
                <p class="mt-2 text-sm text-muted">{{ __('For UniGuide admins and university staff.') }}</p>
            </div>
            <form method="POST" action="{{ route('login') }}" class="panel mt-6 space-y-5 p-6">
                @csrf
                <div>
                    <label for="email" class="label">{{ __('Email address') }}</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="label">{{ __('Password') }}</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="input">
                </div>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="accent-[#111111]"> {{ __('Keep me signed in') }}</label>
                <button class="btn btn-primary w-full py-3">{{ __('Sign in') }}</button>
            </form>
            <p class="mt-5 text-center text-sm text-muted">
                {{ __('Your university isn’t on UniGuide yet?') }}
                <a href="{{ route('register') }}" class="font-semibold text-ink underline">{{ __('Sign up') }}</a>
            </p>
            <p class="mt-2 text-center text-xs text-muted">{{ __('Students don’t need an account — everything on UniGuide is free to browse.') }}</p>
        </div>
    </div>
</x-layout>
