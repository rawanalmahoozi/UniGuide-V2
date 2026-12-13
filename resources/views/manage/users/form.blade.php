@php($editing = $user->exists)
<x-manage-layout :title="$editing ? __('Edit account') : __('Add account')">
    <x-manage-title :title="$editing ? $user->name : __('Add account')"/>
    <form method="POST" action="{{ $editing ? route('manage.users.update', $user) : route('manage.users.store') }}" class="panel">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="panel-body grid gap-5 md:grid-cols-2">
            <x-field name="name" :label="__('Full name')" :value="$user->name" required/>
            <x-field name="email" type="email" :label="__('Email address')" :value="$user->email" required/>
            <div>
                <label for="f_role" class="label">{{ __('Role') }}</label>
                <select id="f_role" name="role" class="input" onchange="document.getElementById('uniField').classList.toggle('hidden', this.value !== 'university')">
                    <option value="university" @selected(old('role', $user->role) === 'university')>{{ __('University representative') }}</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>{{ __('UniGuide reviewer') }}</option>
                </select>
            </div>
            <div id="uniField" class="{{ old('role', $user->role) === 'admin' ? 'hidden' : '' }}">
                <label for="f_university_id" class="label">{{ __('University') }}</label>
                <select id="f_university_id" name="university_id" class="input">
                    <option value="">—</option>
                    @foreach ($universities as $uni)
                        <option value="{{ $uni->id }}" @selected(old('university_id', $user->university_id) == $uni->id)>{{ $uni->t('name') }}</option>
                    @endforeach
                </select>
                @error('university_id')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <x-field name="password" type="password" :label="$editing ? __('New password') : __('Password')" :required="! $editing"
                :hint="$editing ? __('Leave empty to keep the current password.') : __('At least 10 characters, with letters and numbers.')"/>
            <label class="flex items-center gap-2 self-end pb-3 text-sm">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true)) class="accent-[#111111]"> {{ __('Account is active') }}
            </label>
        </div>
        <div class="flex gap-2 border-t border-line px-5 py-4">
            <button class="btn btn-primary">{{ __('Save') }}</button>
            <a href="{{ route('manage.users.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-manage-layout>
