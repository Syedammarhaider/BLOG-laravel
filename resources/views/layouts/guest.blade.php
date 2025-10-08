<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/syed1.png?{{ time() }}" type="image/png">
    <link rel="shortcut icon" href="/syed1.png?{{ time() }}" type="image/png">

    <title>AMMAR Blog</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Common styles for both themes */
        .theme-toggle {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #fff;
            border: none;
            border-radius: 40px;
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            cursor: pointer;
            box-shadow:
                0 0 10px rgba(79, 70, 229, 0.6),
                0 0 20px rgba(236, 72, 153, 0.5),
                0 0 30px rgba(34, 211, 238, 0.4);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
            z-index: 0;
            animation: gradientBG 6s ease infinite;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .theme-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: 0.5s;
        }
        .theme-toggle:hover::before {
            left: 100%;
        }
        .theme-toggle:hover {
            transform: translateY(-3px);
            box-shadow:
                0 0 15px rgba(79, 70, 229, 0.8),
                0 0 30px rgba(236, 72, 153, 0.7),
                0 0 45px rgba(34, 211, 238, 0.6);
            animation-play-state: paused;
        }
        .theme-toggle:focus {
            outline: none;
            box-shadow:
                0 0 0 4px rgba(79, 70, 229, 0.3),
                0 0 20px rgba(236, 72, 153, 0.5);
        }
        .theme-toggle[data-state="light"]::after {
            content: '🌙 Dark';
            font-size: 0.9rem;
        }
        [data-theme="dark"] .theme-toggle {
            background: linear-gradient(45deg, #6b21a8, #db2777, #06b6d4, #6b21a8);
            box-shadow:
                0 0 10px rgba(107, 33, 168, 0.6),
                0 0 20px rgba(219, 39, 119, 0.5),
                0 0 30px rgba(6, 182, 212, 0.4);
        }
        [data-theme="dark"] .theme-toggle[data-state="dark"]::after {
            content: '☀️ Light';
            font-size: 0.9rem;
        }
        [data-theme="dark"] .theme-toggle:hover {
            box-shadow:
                0 0 15px rgba(107, 33, 168, 0.8),
                0 0 30px rgba(219, 39, 119, 0.7),
                0 0 45px rgba(6, 182, 212, 0.6);
        }

        /* Profile Section Styling */
        body {
            font-family: 'Figtree', sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.4s ease-in-out;
            margin: 0;
        }

        .auth-section {
            background: linear-gradient(135deg, #f0f9ff, #f9f0ff, #f0f9ff);
            background-size: 400% 400%;
            animation: gradientShift 10s ease infinite;
            min-height: 100vh;
            padding: 5rem 0 3rem 0;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 10%, rgba(236, 72, 153, 0.05) 20%, transparent 50%);
            animation: pulse 12s ease infinite;
            z-index: -1;
        }

        .auth-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%234f46e5" fill-opacity="0.05"%3E%3Cpath d="M0 0h20v20H0z"/%3E%3Ccircle cx="10" cy="10" r="2"/%3E%3C/g%3E%3C/svg%3E');
            z-index: -1;
        }

        .auth-card {
            background: linear-gradient(135deg, #ffffff, #f0f9ff, #f9f0ff);
            border: 3px solid transparent;
            border-image: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5) 1;
            border-radius: 30px;
            box-shadow: 0 15px 40px rgba(79, 70, 229, 0.2), 0 0 20px rgba(236, 72, 153, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: sparkle 8s ease infinite;
            margin: 2rem auto;
            padding: 3rem;
            max-width: 600px;
            width: 90%;
        }

        .auth-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(79, 70, 229, 0.3), 0 0 30px rgba(236, 72, 153, 0.2);
        }

        .auth-header {
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            animation: gradientShift 6s ease infinite;
            border-radius: 28px 28px 0 0;
            position: relative;
            overflow: hidden;
            padding: 2rem;
            text-align: center;
        }

        .auth-header::before {
            content: '';
            position: absolute;
            top: -100%;
            left: -100%;
            width: 200%;
            height: 200%;
            background: linear-gradient(60deg, transparent 30%, rgba(255, 255, 255, 0.3) 50%, transparent 70%);
            animation: shine 8s linear infinite;
            transform: rotate(25deg);
            pointer-events: none;
            z-index: 0;
        }

        .auth-title {
            font-size: 2.5rem;
            font-weight: 900;
            color: white;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1;
        }

        .auth-content {
            padding: 2rem;
            background: white;
            border-radius: 0 0 28px 28px;
        }

        .auth-form label {
            display: block;
            font-size: 1.2rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.8rem;
        }

        .auth-input {
            border: 2px solid #d1d5db;
            border-radius: 16px;
            padding: 1.2rem;
            background: linear-gradient(135deg, #ffffff, #f0f9ff);
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            font-size: 1.1rem;
            color: #1f2937;
            width: 100%;
        }

        .auth-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.3);
            background: #f8fafc;
            outline: none;
        }

        .auth-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .auth-button {
            padding: 1.2rem 2.5rem;
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #fff;
            border: none;
            border-radius: 40px;
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            cursor: pointer;
            box-shadow: 0 0 5px rgba(79, 70, 229, 0.5), 0 0 15px rgba(236, 72, 153, 0.4);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            z-index: 1;
            animation: gradientShift 6s ease infinite;
            width: 100%;
            justify-content: center;
        }

        .auth-button:hover,
        .auth-button:focus {
            box-shadow: 0 0 10px rgba(79, 70, 229, 0.7), 0 0 20px rgba(236, 72, 153, 0.6);
            transform: translateY(-3px);
            animation-play-state: paused;
        }

        .auth-link {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: all 0.3s ease;
        }

        .auth-link:hover {
            color: #ec4899;
            text-shadow: 0 0 5px rgba(79, 70, 229, 0.4);
        }

        .auth-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4f46e5, #ec4899);
            transition: width 0.3s ease;
        }

        .auth-link:hover::after {
            width: 100%;
        }

        .auth-error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .auth-checkbox {
            border: 2px solid #d1d5db;
            border-radius: 4px;
            width: 1.25rem;
            height: 1.25rem;
            transition: all 0.3s ease;
        }

        .auth-checkbox:checked {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }

        .auth-checkbox-label {
            font-size: 1rem;
            color: #1f2937;
            margin-left: 0.5rem;
        }

        .back-button {
            padding: 0.75rem 2rem;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #fff;
            border: none;
            border-radius: 40px;
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            cursor: pointer;
            box-shadow:
                0 0 5px #4f46e5,
                0 0 25px #ec4899,
                0 0 50px #22d3ee;
            transition: all 0.4s ease;
            user-select: none;
            position: relative;
            overflow: hidden;
            z-index: 0;
            animation: gradientBG 8s ease infinite;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-button:hover,
        .back-button:focus {
            box-shadow:
                0 0 20px #ec4899,
                0 0 40px #4f46e5,
                0 0 60px #22d3ee,
                0 0 80px #ec4899;
            outline: none;
            animation-play-state: paused;
            transform: translateY(-3px);
        }

        .back-button svg {
            width: 0.8rem;
            height: 0.6rem;
            stroke: currentColor;
            stroke-width: 2;
        }

        .buttons-container {
            position: fixed;
            top: 20px;
            left: 20px;
            display: flex;
            gap: 1rem;
            z-index: 1000;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 249, 255, 0.9));
            padding: 0.5rem 1rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.2);
            backdrop-filter: blur(8px);
        }

        [data-theme="dark"] .buttons-container {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95), rgba(55, 65, 81, 0.9));
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.2);
        }

        /* Dark theme adjustments */
        [data-theme="dark"] body {
            background: linear-gradient(135deg, #1e293b, #0f172a, #2d3748, #1e293b);
        }

        [data-theme="dark"] .auth-section {
            background: linear-gradient(135deg, #1e293b, #0f172a, #2d3748, #1e293b);
        }

        [data-theme="dark"] .auth-section::before {
            background: radial-gradient(circle, rgba(124, 58, 237, 0.4) 10%, rgba(219, 39, 119, 0.3) 20%, transparent 50%);
        }

        [data-theme="dark"] .auth-section::after {
            background: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%237c3aed" fill-opacity="0.1"%3E%3Cpath d="M0 0h20v20H0z"/%3E%3Ccircle cx="10" cy="10" r="2"/%3E%3C/g%3E%3C/svg%3E');
        }

        [data-theme="dark"] .auth-card {
            background: linear-gradient(135deg, #1e293b, #374151);
            border-image: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed) 1;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(124, 58, 237, 0.2);
            border-radius: 30px;
        }

        [data-theme="dark"] .auth-header {
            background: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed);
        }

        [data-theme="dark"] .auth-content {
            background: #1e293b;
        }

        [data-theme="dark"] .auth-form label {
            color: #e0e0e0;
        }

        [data-theme="dark"] .auth-input {
            border-color: #475569;
            background: linear-gradient(135deg, #1e293b, #374151);
            color: #e0e0e0;
        }

        [data-theme="dark"] .auth-input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.3);
            background: #1e293b;
        }

        [data-theme="dark"] .auth-button {
            background: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed);
            box-shadow: 0 0 5px rgba(124, 58, 237, 0.5), 0 0 15px rgba(219, 39, 119, 0.4);
        }

        [data-theme="dark"] .auth-button:hover,
        [data-theme="dark"] .auth-button:focus {
            box-shadow: 0 0 10px rgba(124, 58, 237, 0.7), 0 0 20px rgba(219, 39, 119, 0.6);
        }

        [data-theme="dark"] .auth-link {
            color: #db2777;
        }

        [data-theme="dark"] .auth-link:hover {
            color: #f9d423;
        }

        [data-theme="dark"] .auth-link::after {
            background: linear-gradient(90deg, #7c3aed, #db2777);
        }

        [data-theme="dark"] .auth-checkbox {
            border-color: #475569;
        }

        [data-theme="dark"] .auth-checkbox:checked {
            background-color: #7c3aed;
            border-color: #7c3aed;
        }

        [data-theme="dark"] .auth-checkbox-label {
            color: #e0e0e0;
        }

        [data-theme="dark"] .back-button {
            background: linear-gradient(45deg, #6b21a8, #db2777, #06b6d4, #6b21a8);
            box-shadow:
                0 0 10px rgba(107, 33, 168, 0.6),
                0 0 20px rgba(219, 39, 119, 0.5),
                0 0 30px rgba(6, 182, 212, 0.4);
        }

        [data-theme="dark"] .back-button:hover {
            box-shadow:
                0 0 15px rgba(107, 33, 168, 0.8),
                0 0 30px rgba(219, 39, 119, 0.7),
                0 0 45px rgba(6, 182, 212, 0.6);
        }

        /* Text visibility fixes */
        [data-theme="light"] .auth-content,
        [data-theme="light"] .auth-form {
            color: #1f2937;
        }

        [data-theme="dark"] .auth-content,
        [data-theme="dark"] .auth-form {
            color: #e0e0e0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .auth-section {
                padding: 4rem 0 2rem 0;
            }

            .auth-card {
                padding: 1.5rem;
                margin: 1rem auto;
            }

            .auth-header {
                padding: 1.5rem;
            }

            .auth-title {
                font-size: 2rem;
            }

            .auth-content {
                padding: 1.5rem;
            }

            .auth-form label {
                font-size: 1.1rem;
            }

            .auth-input {
                padding: 1rem;
                font-size: 1rem;
            }

            .auth-button {
                padding: 1rem 2rem;
                font-size: 1.1rem;
            }

            .auth-checkbox {
                width: 1.1rem;
                height: 1.1rem;
            }

            .auth-checkbox-label {
                font-size: 0.9rem;
            }

            .back-button {
                padding: 0.6rem 1.5rem;
                font-size: 1rem;
            }

            .back-button svg {
                width: 0.9rem;
                height: 0.9rem;
            }

            .buttons-container {
                padding: 0.4rem 0.8rem;
            }
        }

        @media (max-width: 480px) {
            .auth-section {
                padding: 3rem 0 1rem 0;
            }

            .auth-card {
                margin: 0.5rem auto;
                padding: 1rem;
                border-radius: 20px;
            }

            .auth-header {
                padding: 1rem;
            }

            .auth-title {
                font-size: 1.75rem;
            }

            .auth-content {
                padding: 1rem;
            }

            .auth-form label {
                font-size: 1rem;
            }

            .auth-input {
                padding: 0.75rem;
                font-size: 0.9rem;
            }

            .auth-button {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }

            .auth-checkbox {
                width: 1rem;
                height: 1rem;
            }

            .auth-checkbox-label {
                font-size: 0.85rem;
            }

            .back-button {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }

            .back-button svg {
                width: 0.8rem;
                height: 0.8rem;
            }

            .buttons-container {
                flex-direction: column;
                gap: 0.5rem;
                padding: 0.3rem 0.6rem;
            }
        }

        @media (max-width: 320px) {
            .auth-header {
                padding: 0.75rem;
            }

            .auth-title {
                font-size: 1.5rem;
            }

            .auth-content {
                padding: 0.75rem;
            }

            .auth-form label {
                font-size: 0.9rem;
            }

            .auth-input {
                padding: 0.5rem;
                font-size: 0.85rem;
            }

            .auth-button {
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            .auth-checkbox {
                width: 0.9rem;
                height: 0.9rem;
            }

            .auth-checkbox-label {
                font-size: 0.8rem;
            }

            .back-button {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }

            .back-button svg {
                width: 0.7rem;
                height: 0.7rem;
            }

            .buttons-container {
                padding: 0.2rem 0.5rem;
            }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes pulse {
            0% { transform: scale(0.8); opacity: 0.2; }
            50% { transform: scale(1); opacity: 0.4; }
            100% { transform: scale(0.8); opacity: 0.2; }
        }

        @keyframes sparkle {
            0% { box-shadow: 0 0 5px rgba(79, 70, 229, 0.5), 0 0 10px rgba(236, 72, 153, 0.4); }
            50% { box-shadow: 0 0 15px rgba(79, 70, 229, 0.8), 0 0 20px rgba(236, 72, 153, 0.6), 0 0 30px rgba(34, 211, 238, 0.5); }
            100% { box-shadow: 0 0 5px rgba(79, 70, 229, 0.5), 0 0 10px rgba(236, 72, 153, 0.4); }
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes shine {
            0% { transform: translateX(-100%) rotate(25deg); }
            100% { transform: translateX(100%) rotate(25deg); }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen" id="app" x-data="{ theme: localStorage.getItem('theme') || 'light' }" x-init="document.documentElement.setAttribute('data-theme', theme)">
        <div class="buttons-container">
            <div x-data="{ canGoBack: false }" x-init="
                canGoBack = window.history.length > 1 || document.referrer !== '';
            ">
                <button x-show="canGoBack" @click="window.history.back()" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back
                </button>
                <button @click="theme = theme === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-theme', theme); localStorage.setItem('theme', theme); $el.setAttribute('data-state', theme)" class="theme-toggle" :data-state="theme" type="button"></button>
            </div>
        </div>
        <div class="auth-section">
            <div class="auth-card">
                <div class="auth-header">
                    <h1 class="auth-title">{{ $title ?? 'Authentication' }}</h1>
                </div>
                <div class="auth-content">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
    @livewireScripts
</body>
</html>