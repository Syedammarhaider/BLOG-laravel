<x-guest-layout title="Forgot Password">
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm text-gray-600" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="auth-form label">{{ __('Email') }}</label>
            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus />
            <x-input-error :messages="$errors->get('email')" class="auth-error" />
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="auth-button">{{ __('Email Password Reset Link') }}</button>
        </div>
    </form>
</x-guest-layout>