<x-layout :title="__('Register your university')">
    <x-page-header center :title="__('Register your university')"
        :lead="__('For university staff who want to manage their university’s page on UniGuide. Students don’t need an account.')"/>

    <div class="wrap max-w-2xl py-8">
        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <section class="panel p-6">
                <h2 class="panel-title">{{ __('Your university') }}</h2>
                @php($listed = old('listed', 'yes'))
                <div class="mt-4 grid gap-2 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-line px-4 py-3 text-sm has-[:checked]:border-ink has-[:checked]:font-semibold">
                        <input type="radio" name="listed" value="yes" @checked($listed === 'yes') onchange="toggleUni()" class="accent-[#111111]"> {{ __('It is already listed on UniGuide') }}
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-line px-4 py-3 text-sm has-[:checked]:border-ink has-[:checked]:font-semibold">
                        <input type="radio" name="listed" value="no" @checked($listed === 'no') onchange="toggleUni()" class="accent-[#111111]"> {{ __('It is a new university') }}
                    </label>
                </div>

                <div id="existingUni" class="mt-4">
                    <label for="f_university_id" class="label">{{ __('Choose your university') }}</label>
                    <select id="f_university_id" name="university_id" class="input">
                        <option value="">—</option>
                        @foreach ($universities as $u)
                            <option value="{{ $u->id }}" @selected(old('university_id') == $u->id)>{{ $u->t('name') }}</option>
                        @endforeach
                    </select>
                    @error('university_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div id="newUni" class="mt-4 grid gap-4 sm:grid-cols-2">
                    <x-field class="sm:col-span-2" name="university_name" :label="__('University name')"/>
                    <div>
                        <label for="f_type" class="label">{{ __('Type') }}</label>
                        <select id="f_type" name="type" class="input">
                            <option value="private" @selected(old('type') === 'private')>{{ __('Private') }}</option>
                            <option value="public" @selected(old('type') === 'public')>{{ __('Public') }}</option>
                        </select>
                    </div>
                    <x-field name="website" type="url" :label="__('Official website')" :hint="__('e.g. https://www.example.edu.bh')"/>
                </div>
            </section>

            <section class="panel p-6">
                <h2 class="panel-title">{{ __('Your details') }}</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <x-field name="contact_name" :label="__('Full name')" required/>
                    <x-field name="job_title" :label="__('Job title')" :hint="__('e.g. Admissions Officer')"/>
                    <x-field name="email" type="email" :label="__('Work email')" required :hint="__('Use your official university email.')"/>
                    <x-field name="phone" :label="__('Phone (optional)')"/>
                    <x-field name="password" type="password" :label="__('Password')" required :hint="__('At least 10 characters, with letters and numbers.')"/>
                    <x-field name="password_confirmation" type="password" :label="__('Confirm password')" required/>
                    <x-field class="sm:col-span-2" name="message" :label="__('Anything we should know? (optional)')" rows="3"/>
                </div>
            </section>

            <div class="panel flex flex-col items-center gap-3 p-6 text-center">
                <p class="text-sm text-muted">{{ __('A UniGuide admin will check your request. Once approved, you can sign in with this email and password.') }}</p>
                <button class="btn btn-primary px-8">{{ __('Send request') }}</button>
                <p class="text-sm text-muted">{{ __('Already have an account?') }} <a href="{{ route('login') }}" class="font-semibold text-ink underline">{{ __('Sign in') }}</a></p>
            </div>
        </form>
    </div>

    <script>
    function toggleUni() {
        const listed = document.querySelector('input[name=listed]:checked').value === 'yes';
        document.getElementById('existingUni').classList.toggle('hidden', !listed);
        document.getElementById('newUni').classList.toggle('hidden', listed);
    }
    toggleUni();
    </script>
</x-layout>
