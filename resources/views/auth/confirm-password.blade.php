<x-guest-layout title="Confirm Password">
    <div class="mb-4 text-sm text-gray-600">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="auth-form label">{{ __('Password') }}</label>
            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <div class="flex justify-end">
            <button type="submit" class="auth-button">{{ __('Confirm') }}</button>
        </div>
    </form>
</x-guest-layout>