
@extends('layouts.app')

@section('content')
<div class="profile-section py-12">
    <div class="container max-w-4xl mx-auto">
        @auth
        <div class="profile-card">

            <!-- Profile Header -->
            <div class="profile-header relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600 to-cyan-500 opacity-90 z-0 animate-gradient-pulse"></div>
                <div class="relative z-10 p-8 text-white">
                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                        <div class="flex-shrink-0 relative">
                            <img class="profile-avatar w-28 h-28 rounded-full border-4 border-white shadow-2xl"
                                 src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=ffffff&background=9333EA"
                                 alt="{{ Auth::user()->name }}">
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <h1 class="text-4xl font-extrabold mb-2 text-white">{{ Auth::user()->name }}</h1>
                            <p class="text-cyan-100 mb-4 text-lg">{{ Auth::user()->email }}</p>
                            <div class="flex flex-wrap justify-center md:justify-start gap-4 text-sm">
                                <span class="bg-white/20 px-4 py-2 rounded-full text-white">Joined {{ Auth::user()->created_at->format('M Y') }}</span>
                                <span class="bg-white/20 px-4 py-2 rounded-full text-white">User Type: {{ ucfirst(Auth::user()->usertype) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<br><br>
            <!-- PROFILE INFO UPDATE -->
            <div class="p-8">
                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Update Profile Information</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Edit your name and email address below.</p>

                <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" 
                                      :value="old('name', $user->name)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" 
                                      :value="old('email', $user->email)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            {{ __('Your email address is unverified.') }}
                            <form method="post" action="{{ route('verification.send') }}" class="inline">
                                @csrf
                                <button type="submit" class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400">
                                    {{ __('Click here to re-send the verification email.') }}
                                </button>
                            </form>
                        </div>
                    @endif

                    <button type="submit" class="btn-primary">
                        {{ __('Save Changes') }}
                    </button>
                </form>
            </div>

            <br><br>
            <!-- PASSWORD UPDATE -->
            <div class="p-8 border-t border-gray-200 dark:border-gray-700 mt-6">
                <br><br>
                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Update Password</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Ensure your password is secure and easy to remember.</p>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-4">
                        <x-input-label for="current_password" :value="__('Current Password')" />
                        <x-text-input id="current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                        <x-input-error class="mt-2" :messages="$errors->updatePassword->get('current_password')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password" :value="__('New Password')" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password')" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error class="mt-2" :messages="$errors->updatePassword->get('password_confirmation')" />
                    </div>

                    <button type="submit" class="btn-primary">
                        {{ __('Update Password') }}
                    </button>
                </form>
            </div>

            <br><br>
            <!-- DELETE ACCOUNT -->
            <div class="p-8 border-t border-gray-200 dark:border-gray-700 mt-6">
                <br><br>
                <h2 class="text-xl font-bold text-red-600 dark:text-red-400 mb-2">Delete Account</h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">Once your account is deleted, all data will be permanently removed.</p>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="mb-4">
                        <x-input-label for="delete_password" :value="__('Confirm Password')" />
                        <x-text-input id="delete_password" name="password" type="password" class="mt-1 block w-full" />
                        <x-input-error class="mt-2" :messages="$errors->userDeletion->get('password')" />
                    </div>

                    <button type="submit" class="btn-danger">
                        {{ __('Delete Account') }}
                    </button>
                </form>
            </div>

        </div>
        @endauth
    </div>
</div>

<style>
    /* Animations */
    @keyframes gradientPulse {
        0% { background-position: 0% 50%; opacity: 0.9; }
        50% { background-position: 100% 50%; opacity: 1; }
        100% { background-position: 0% 50%; opacity: 0.9; }
    }

    @keyframes glowPulse {
        0% { box-shadow: 0 0 10px rgba(147, 51, 234, 0.5), 0 0 20px rgba(59, 130, 246, 0.4); }
        50% { box-shadow: 0 0 20px rgba(147, 51, 234, 0.7), 0 0 40px rgba(59, 130, 246, 0.6); }
        100% { box-shadow: 0 0 10px rgba(147, 51, 234, 0.5), 0 0 20px rgba(59, 130, 246, 0.4); }
    }

    @keyframes textGlow {
        0% { text-shadow: 0 0 5px rgba(255, 255, 255, 0.5); }
        50% { text-shadow: 0 0 15px rgba(255, 255, 255, 0.8), 0 0 25px rgba(147, 51, 234, 0.5); }
        100% { text-shadow: 0 0 5px rgba(255, 255, 255, 0.5); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0% { transform: scale(0.8); opacity: 0.3; }
        50% { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(0.8); opacity: 0.3; }
    }

    /* Profile Header Styles */
    .profile-header {
        background: linear-gradient(45deg, #9333EA, #EC4899, #3B82F6, #22D3EE);
        background-size: 400% 400%;
        animation: gradientPulse 10s ease infinite;
        border-radius: 20px 20px 0 0;
        position: relative;
        overflow: hidden;
    }

    [data-theme="dark"] .profile-header {
        background: linear-gradient(45deg, #7E22CE, #DB2777, #2563EB, #0891B2);
        animation: gradientPulse 10s ease infinite;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.15), transparent 70%);
        opacity: 0.3;
        z-index: 1;
        animation: pulse 12s ease infinite;
    }

    .profile-header::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 20px 20px 0 0;
        box-shadow: inset 0 0 30px rgba(147, 51, 234, 0.6), inset 0 0 60px rgba(59, 130, 246, 0.4);
        z-index: 2;
        pointer-events: none;
    }

    [data-theme="dark"] .profile-header::after {
        box-shadow: inset 0 0 30px rgba(126, 34, 206, 0.6), inset 0 0 60px rgba(37, 99, 235, 0.4);
    }

    .profile-avatar {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-avatar:hover {
        box-shadow: 0 0 20px rgba(147, 51, 234, 0.7), 0 0 40px rgba(59, 130, 246, 0.5);
    }

    [data-theme="dark"] .profile-avatar:hover {
        box-shadow: 0 0 20px rgba(126, 34, 206, 0.7), 0 0 40px rgba(37, 99, 235, 0.5);
    }

    /* Profile Section Styles */
    .profile-section {
        background: linear-gradient(135deg, #f3f4f6, #e0e7ff, #f0f9ff, #f3f4f6);
        background-size: 400% 400%;
        animation: gradientShift 12s ease infinite;
        min-height: 100vh;
        padding-top: 2rem;
        position: relative;
        overflow: hidden;
    }

    .profile-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(147, 51, 234, 0.15) 10%, transparent 50%);
        animation: pulse 15s ease infinite;
        z-index: -1;
    }

    [data-theme="dark"] .profile-section {
        background: linear-gradient(135deg, #1f2937, #111827, #374151, #1f2937);
        background-size: 400% 400%;
        animation: gradientShift 12s ease infinite;
    }

    [data-theme="dark"] .profile-section::before {
        background: radial-gradient(circle, rgba(126, 34, 206, 0.25) 10%, transparent 50%);
    }

    .profile-card {
        background: linear-gradient(135deg, #ffffff, #f1f5f9);
        border: 4px solid transparent;
        border-image: linear-gradient(45deg, #9333EA, #EC4899, #3B82F6) 1;
        border-radius: 24px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(147, 51, 234, 0.2);
    }

    [data-theme="dark"] .profile-card {
        background: linear-gradient(135deg, #1f2937, #374151);
        border-image: linear-gradient(45deg, #7E22CE, #DB2777, #2563EB) 1;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }

    .profile-tab-button {
        color: #1f2937;
        background: transparent;
        border: none;
        position: relative;
        transition: color 0.3s ease;
    }

    .profile-tab-button::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #9333EA, #EC4899);
        transition: width 0.3s ease;
    }

    .profile-tab-button:hover::after {
        width: 100%;
    }

    .profile-tab-button:hover {
        color: #9333EA;
    }

    .profile-tab-button-active {
        color: #9333EA;
        font-weight: 700;
        border-bottom: 3px solid transparent;
        background: linear-gradient(90deg, #9333EA, #EC4899);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .profile-tab-button-active::after {
        width: 100%;
    }

    [data-theme="dark"] .profile-tab-button {
        color: #d1d5db;
    }

    [data-theme="dark"] .profile-tab-button:hover {
        color: #DB2777;
    }

    [data-theme="dark"] .profile-tab-button-active {
        color: #DB2777;
        background: linear-gradient(90deg, #7E22CE, #DB2777);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    [data-theme="dark"] .profile-tab-button-active::after {
        background: linear-gradient(90deg, #7E22CE, #DB2777);
    }

    .profile-input {
        border: 2px solid #d1d5db;
        border-radius: 16px;
        padding: 1rem;
        background: #ffffff;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        font-size: 1rem;
        color: #1f2937;
    }

    .profile-input:focus {
        border-color: #9333EA;
        box-shadow: 0 0 0 4px rgba(147, 51, 234, 0.2);
        background: #f8fafc;
        outline: none;
    }

    [data-theme="dark"] .profile-input {
        border-color: #4b5563;
        background: #1f2937;
        color: #d1d5db;
    }

    [data-theme="dark"] .profile-input:focus {
        border-color: #7E22CE;
        box-shadow: 0 0 0 4px rgba(126, 34, 206, 0.2);
        background: #1f2937;
    }

    /* Button Styles */
    .btn-primary, .btn-danger, .btn-secondary {
        padding: 0.75rem 2rem;
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #ffffff;
        border: none;
        border-radius: 40px;
        cursor: pointer;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
        z-index: 0;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary {
        background: linear-gradient(45deg, #9333EA, #EC4899, #3B82F6, #9333EA);
        background-size: 400% 400%;
        box-shadow: 0 0 5px rgba(147, 51, 234, 0.5), 0 0 25px rgba(59, 130, 246, 0.4);
        animation: gradientShift 8s ease infinite;
    }

    .btn-primary:hover, .btn-primary:focus {
        box-shadow: 0 0 20px rgba(147, 51, 234, 0.7), 0 0 40px rgba(59, 130, 246, 0.6);
        transform: translateY(-3px);
        animation-play-state: paused;
    }

    [data-theme="dark"] .btn-primary {
        background: linear-gradient(45deg, #7E22CE, #DB2777, #2563EB, #7E22CE);
        box-shadow: 0 0 5px rgba(126, 34, 206, 0.5), 0 0 25px rgba(37, 99, 235, 0.4);
    }

    [data-theme="dark"] .btn-primary:hover, [data-theme="dark"] .btn-primary:focus {
        box-shadow: 0 0 20px rgba(126, 34, 206, 0.7), 0 0 40px rgba(37, 99, 235, 0.6);
    }

    .btn-danger {
        background: linear-gradient(45deg, #EF4444, #F87171, #DC2626, #EF4444);
        background-size: 400% 400%;
        box-shadow: 0 0 5px rgba(239, 68, 68, 0.5), 0 0 25px rgba(248, 113, 113, 0.4);
        animation: gradientShift 8s ease infinite;
    }

    .btn-danger:hover, .btn-danger:focus {
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.7), 0 0 40px rgba(248, 113, 113, 0.6);
        transform: translateY(-3px);
        animation-play-state: paused;
    }

    [data-theme="dark"] .btn-danger {
        background: linear-gradient(45deg, #B91C1C, #DC2626, #991B1B, #B91C1C);
        box-shadow: 0 0 5px rgba(185, 28, 28, 0.5), 0 0 25px rgba(220, 38, 38, 0.4);
    }

    [data-theme="dark"] .btn-danger:hover, [data-theme="dark"] .btn-danger:focus {
        box-shadow: 0 0 20px rgba(185, 28, 28, 0.7), 0 0 40px rgba(220, 38, 38, 0.6);
    }

    .btn-secondary {
        background: linear-gradient(45deg, #6B7280, #9CA3AF, #4B5563, #6B7280);
        background-size: 400% 400%;
        box-shadow: 0 0 5px rgba(107, 114, 128, 0.5), 0 0 25px rgba(156, 163, 175, 0.4);
        animation: gradientShift 8s ease infinite;
    }

    .btn-secondary:hover, .btn-secondary:focus {
        box-shadow: 0 0 20px rgba(107, 114, 128, 0.7), 0 0 40px rgba(156, 163, 175, 0.6);
        transform: translateY(-3px);
        animation-play-state: paused;
    }

    [data-theme="dark"] .btn-secondary {
        background: linear-gradient(45deg, #4B5563, #6B7280, #374151, #4B5563);
        box-shadow: 0 0 5px rgba(75, 85, 99, 0.5), 0 0 25px rgba(107, 114, 128, 0.4);
    }

    [data-theme="dark"] .btn-secondary:hover, [data-theme="dark"] .btn-secondary:focus {
        box-shadow: 0 0 20px rgba(75, 85, 99, 0.7), 0 0 40px rgba(107, 114, 128, 0.6);
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
        .profile-header {
            padding: 2rem;
            text-align: center;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
        }
    }

    @media (max-width: 480px) {
        .profile-header {
            padding: 1.5rem;
        }

        .profile-avatar {
            width: 64px;
            height: 64px;
        }
    }

    @media (max-width: 320px) {
        .profile-header {
            padding: 1rem;
        }

        .profile-avatar {
            width: 56px;
            height: 56px;
        }
    }
</style>
@endsection