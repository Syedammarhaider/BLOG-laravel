<x-guest-layout title="Log In">
    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-sm text-gray-600" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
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
                   autofocus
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
                   autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="auth-error" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me"
                   type="checkbox"
                   class="auth-checkbox"
                   name="remember">
            <label for="remember_me" class="auth-checkbox-label">{{ __('Remember me') }}</label>
        </div>

        <div class="flex justify-between items-center">
            @if (Route::has('register'))
                <div>
                    <a class="auth-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                </div>
            @endif

            @if (Route::has('password.request'))
                <div>
                    <a class="auth-link" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                </div>
            @endif
        </div>

        <div class="mt-4">
            <button type="submit" class="auth-button">{{ __('Log in') }}</button>
        </div>
    </form>
</x-guest-layout>