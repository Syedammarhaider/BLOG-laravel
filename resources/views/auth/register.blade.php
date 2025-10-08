<x-guest-layout title="Register">
    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="auth-form label">{{ __('Name') }}</label>
            <input id="name"
                   class="auth-input"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   required
                   autofocus
                   autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="auth-error" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="auth-form label">{{ __('Email') }}</label>
            <input id="email"
                   class="auth-input"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="auth-error" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="auth-form label">{{ __('Password') }}</label>
            <input id="password"
                   class="auth-input"
                   type="password"
                   name="password"
                   required
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="auth-form label">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation"
                   class="auth-input"
                   type="password"
                   name="password_confirmation"
                   required
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="auth-error" />
        </div>

        <div class="flex items-center justify-end">
            <a class="auth-link" href="{{ route('login') }}">{{ __('Already registered?') }}</a>
            <button type="submit" class="auth-button ms-4">{{ __('Register') }}</button>
        </div>
    </form>
</x-guest-layout>