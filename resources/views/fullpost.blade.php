<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/syed1.png?{{ time() }}" type="image/png">
    <link rel="shortcut icon" href="/syed1.png?{{ time() }}" type="image/png">

    <title>AMMAR Blog</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @livewireStyles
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

        /* Common Layout Structure for Both Themes */
        body {
            font-family: 'Figtree', sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.4s ease-in-out;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            background: transparent;
        }

        /* Light Theme Styles */
        body[data-theme="light"] {
            background-color: #f9fafb;
            color: #1f2937;
        }

        header {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            margin: 10px;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        a {
            transition: all 0.3s ease-in-out;
        }
        a:hover {
            color: #6366f1;
        }

        /* Light theme navigation */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            flex-wrap: wrap;
            background: transparent;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 900;
            color: #4f46e5;
            letter-spacing: 2px;
            text-decoration: none;
            background: linear-gradient(45deg, #4f46e5, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: pointer;
            user-select: none;
            position: relative;
            overflow: hidden;
        }

        .logo span {
            color: #1f2937;
            font-weight: 700;
            margin-left: 5px;
            text-shadow: 0 0 5px #f9d423;
            font-style: italic;
        }

        .logo:hover {
            animation: flicker 1.5s infinite alternate;
        }

        @keyframes flicker {
            0%, 19% {
                text-shadow:
                    0 0 5px #4f46e5,
                    0 0 10px #4f46e5,
                    0 0 20px #4f46e5,
                    0 0 40px #4f46e5,
                    0 0 80px #4f46e5;
                opacity: 1;
            }
            20%, 24% {
                text-shadow: none;
                opacity: 0.8;
            }
            25%, 54% {
                text-shadow:
                    0 0 5px #4f46e5,
                    0 0 10px #4f46e5,
                    0 0 20px #4f46e5,
                    0 0 40px #4f46e5,
                    0 0 80px #4f46e5;
                opacity: 1;
            }
            55%, 100% {
                text-shadow: none;
                opacity: 0.9;
            }
        }

        .nav-links {
            display: flex;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #4b5563;
            text-decoration: none;
            font-weight: 600;
            padding: 0.5em 0.8em;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            user-select: none;
        }

        .nav-links a::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            border-radius: 3px;
            transition: all 0.4s ease;
            transform: translateX(-50%);
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-links a.inline-block {
            border: 2px solid transparent;
            background: linear-gradient(45deg, #4f46e5, #ec4899);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 0 20px rgb(79 70 229 / 0.5);
            position: relative;
            overflow: hidden;
            border-radius: 6px;
        }

        .nav-links a.inline-block:hover {
            color: #fff;
            background: linear-gradient(45deg, #ec4899, #4f46e5);
            box-shadow:
                0 0 5px #fff,
                0 0 20px #ec4899,
                0 0 30px #4f46e5;
            border-color: #fff;
        }

        /* Light theme hero section */
        .hero {
            background: linear-gradient(135deg, #ffffff, #f0f9ff);
            color: #1f2937;
            min-height: 60vh;
            display: flex;
            align-items: center;
            padding: 3rem 0;
            text-align: center;
            border-radius: 12px;
            box-shadow:
                inset 0 0 40px #e5e7eb,
                inset 0 0 80px #f3f4f6;
            position: relative;
            overflow: hidden;
            margin: 10px;
        }

        .hero::before {
            content: "";
            position: absolute;
            top: -100%;
            left: -100%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                60deg,
                transparent 30%,
                rgba(79, 70, 229, 0.1) 50%,
                transparent 70%
            );
            animation: shine 6s linear infinite;
            transform: rotate(25deg);
            pointer-events: none;
            z-index: 0;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%) rotate(25deg);
            }
            100% {
                transform: translateX(100%) rotate(25deg);
            }
        }

        .hero .container {
            position: relative;
            z-index: 1;
            max-width: 720px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 2.75rem;
            margin-bottom: 1rem;
            font-weight: 900;
            letter-spacing: 2px;
            text-shadow:
                0 2px 4px rgba(0,0,0,0.1),
                0 0 10px #4f46e5;
            user-select: none;
            background: linear-gradient(90deg, #4f46e5, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientText 4s ease infinite alternate;
        }

        @keyframes gradientText {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            text-shadow: 0 2px 6px rgba(0,0,0,0.05);
            font-style: italic;
            color: #4b5563;
        }

        .btn-primary {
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
            transition: box-shadow 0.4s ease;
            user-select: none;
            position: relative;
            overflow: hidden;
            z-index: 0;
            animation: gradientBG 8s ease infinite;
            display: inline-block;
            text-decoration: none;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            box-shadow:
                0 0 20px #ec4899,
                0 0 40px #4f46e5,
                0 0 60px #22d3ee,
                0 0 80px #ec4899;
            outline: none;
            animation-play-state: paused;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .section-title {
            font-size: 2.4rem;
            color: #4f46e5;
            margin: 3rem 0 2rem 0;
            font-weight: 900;
            letter-spacing: 1.2px;
            text-align: center;
            text-shadow: 0 0 10px #4f46e577;
            user-select: none;
        }

        .post-title {
            font-size: 1.8rem;
            font-weight: 900;
            color: #4f46e5;
            margin: 0.3rem 0 0.6rem 0;
            transition: background-position 0.8s ease;
            user-select: text;
            background: linear-gradient(270deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            cursor: default;
        }

        .post-meta {
            font-size: 0.85rem;
            font-weight: 500;
            color: #6b7280;
            line-height: 1.3;
            overflow-wrap: break-word;
            user-select: text;
            font-family: 'Courier New', Courier, monospace;
        }

        .prose {
            color: #4b5563;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* Comment Section Styling (Fixed for both themes) */
        .comment-section {
            background: #ffffff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            animation: fadeIn 0.5s ease;
        }

        .comment-section h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .comment-section p {
            font-size: 1rem;
            color: #1f2937;
            margin-bottom: 1rem;
        }

        .comment-input {
            border: 2px solid #d1d5db;
            border-radius: 12px;
            padding: 1.2rem;
            background: #ffffff;
            color: #1f2937;
            width: 100%;
            font-size: 1.1rem;
            resize: vertical;
            min-height: 120px;
        }

        .comment-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
            outline: none;
        }

        .comment-button {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #fff;
            border: none;
            border-radius: 30px;
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee);
            background-size: 400% 400%;
            cursor: pointer;
            box-shadow: 0 0 5px rgba(79, 70, 229, 0.5), 0 0 15px rgba(236, 72, 153, 0.4);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            z-index: 1;
            animation: gradientShift 6s ease infinite;
            margin-top: 1rem;
        }

        .comment-button:hover,
        .comment-button:focus {
            box-shadow: 0 0 10px rgba(79, 70, 229, 0.7), 0 0 20px rgba(236, 72, 153, 0.6);
            transform: translateY(-2px);
            animation-play-state: paused;
        }

        /* Back button styles */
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
            bottom: 20px;
            left: 20px;
            display: flex;
            gap: 1rem;
            z-index: 1000;
        }

        /* Dark theme styles - with same layout structure */
        [data-theme="dark"] body {
            background: linear-gradient(135deg, #0f0f0f, #1c1c1c);
            color: #e0e0e0;
        }

        [data-theme="dark"] header {
            background: rgba(0, 0, 0, 0.85);
            box-shadow: 0 2px 10px rgb(0 0 0 / 0.6);
            border-radius: 12px;
            margin: 10px;
        }

        [data-theme="dark"] .logo {
            background: linear-gradient(45deg, #ff6a00, #ee0979);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        [data-theme="dark"] .logo span {
            color: #fff;
        }

        [data-theme="dark"] .nav-links a {
            color: #ccc;
        }

        [data-theme="dark"] .nav-links a::after {
            background: linear-gradient(90deg, #ff0080, #ff8c00, #40e0d0, #ff0080);
        }

        [data-theme="dark"] .nav-links a.inline-block {
            background: linear-gradient(45deg, #ff4e50, #f9d423);
            color: #111;
        }

        [data-theme="dark"] .nav-links a.inline-block:hover {
            background: linear-gradient(45deg, #f9d423, #ff4e50);
            color: #fff;
        }

        [data-theme="dark"] .hero {
            background: linear-gradient(135deg, #1a1a1a, #2b2b2b);
            color: #fafafa;
            box-shadow:
                inset 0 0 40px #222,
                inset 0 0 80px #111;
        }

        [data-theme="dark"] .hero::before {
            background: linear-gradient(
                60deg,
                transparent 30%,
                rgba(255, 255, 255, 0.25) 50%,
                transparent 70%
            );
        }

        [data-theme="dark"] .hero h1 {
            background: linear-gradient(90deg, #ff8a00, #f9d423);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow:
                0 2px 4px rgba(255,255,255,0.2),
                0 0 10px #f9d423;
        }

        [data-theme="dark"] .hero p {
            color: #ddd;
        }

        [data-theme="dark"] .section-title {
            color: #f9d423;
            text-shadow: 0 0 10px #f9d42377;
        }

        [data-theme="dark"] .post-title {
            color: #f9d423;
            background: linear-gradient(270deg, #ff416c, #833ab4, #40e0d0, #ff416c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        [data-theme="dark"] .post-meta {
            color: #666;
        }

        [data-theme="dark"] .prose {
            color: #ccc;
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

        /* Ensure comment section remains consistent in both themes */
        [data-theme="light"] .comment-section,
        [data-theme="dark"] .comment-section {
            background: #ffffff;
            color: #1f2937;
        }

        [data-theme="light"] .comment-section h3,
        [data-theme="dark"] .comment-section h3 {
            color: #1f2937;
        }

        [data-theme="light"] .comment-section p,
        [data-theme="dark"] .comment-section p {
            color: #1f2937;
        }

        [data-theme="light"] .comment-input,
        [data-theme="dark"] .comment-input {
            background: #ffffff;
            color: #1f2937;
            border-color: #d1d5db;
        }

        [data-theme="light"] .comment-input:focus,
        [data-theme="dark"] .comment-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
            background: #ffffff;
        }

        /* Responsive styles */
        @media screen and (max-width: 768px) {
            .hero h1, [data-theme="dark"] .hero h1 {
                font-size: 2.2rem;
            }
            .hero p, [data-theme="dark"] .hero p {
                font-size: 1.1rem;
            }
            .nav-links a, [data-theme="dark"] .nav-links a {
                font-size: 0.9rem;
                padding: 0.4em 0.7em;
            }
            .theme-toggle, .back-button {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
            .back-button svg {
                width: 0.9rem;
                height: 0.9rem;
            }
            .post-title {
                font-size: 1.5rem;
            }
            .comment-section {
                padding: 2rem;
            }
            .comment-input {
                padding: 1rem;
                font-size: 1rem;
            }
            .comment-button {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
        }

        @media screen and (max-width: 480px) {
            .navbar, [data-theme="dark"] .navbar {
                flex-direction: column;
                gap: 0.5rem;
            }
            .nav-links, [data-theme="dark"] .nav-links {
                justify-content: center;
                width: 100%;
            }
            .nav-links a, [data-theme="dark"] .nav-links a {
                font-size: 0.87rem;
                padding: 0.45em 0.9em;
            }
            .hero, [data-theme="dark"] .hero {
                padding: 2.5rem 1rem;
            }
            .hero h1, [data-theme="dark"] .hero h1 {
                font-size: 1.75rem;
            }
            .hero p, [data-theme="dark"] .hero p {
                font-size: 1rem;
            }
            .theme-toggle, .btn-primary, .back-button {
                padding: 0.6rem 1.5rem;
                font-size: 1rem;
            }
            .post-title {
                font-size: 1.3rem;
            }
            .comment-section {
                padding: 1.5rem;
            }
            .comment-input {
                padding: 0.75rem;
                font-size: 0.9rem;
            }
            .comment-button {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
            .buttons-container {
                flex-direction: column;
                gap: 0.5rem;
            }
        }

        @media screen and (max-width: 320px) {
            .hero p, [data-theme="dark"] .hero p {
                font-size: 0.9rem;
            }
            .theme-toggle, .back-button {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            .back-button svg {
                width: 0.8rem;
                height: 0.8rem;
            }
            .post-title {
                font-size: 1.2rem;
            }
            .comment-section {
                padding: 1rem;
            }
            .comment-input {
                padding: 0.5rem;
                font-size: 0.85rem;
            }
            .comment-button {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

      /* Theme Variables */
:root {
  --primary: #6c63ff;
  --primary-dark: #5a52d5;
  --secondary: #ff6584;
  --accent: #36d1dc;
  --text-primary: #2d3748;
  --text-secondary: #718096;
  --bg-primary: #ffffff;
  --bg-secondary: #f7fafc;
  --border: #e2e8f0;
  --shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
  --radius: 16px;
}

[data-theme="dark"] {
  --primary: #8b85ff;
  --primary-dark: #7a74e6;
  --secondary: #ff7b94;
  --accent: #5bd1dc;
  --text-primary: #f7fafc;
  --text-secondary: #cbd5e0;
  --bg-primary: #1a202c;
  --bg-secondary: #2d3748;
  --border: #4a5568;
  --shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

/* Comment Section Styling */
.comment-section {
  position: relative;
  background: linear-gradient(135deg, var(--bg-primary), var(--bg-secondary));
  border-radius: var(--radius);
  padding: 3rem 2.5rem; /* Increased padding for spacious feel */
  box-shadow: var(--shadow);
  margin-top: 3rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
  background-clip: padding-box;
  overflow: hidden;
}

.comment-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: var(--radius);
  padding: 2px;
  background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent), var(--primary));
  background-size: 400% 400%;
  animation: gradientBorder 8s ease infinite;
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  z-index: -1;
}

/* Header Styling */
.comment-section h3 {
  background: linear-gradient(135deg, var(--primary), var(--secondary));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 700;
  font-size: 2rem;
  margin-bottom: 0.75rem;
  text-transform: uppercase;
  letter-spacing: 1.2px;
  text-shadow: 0 0 8px rgba(108, 99, 255, 0.3);
  animation: textGlow 2s ease-in-out infinite alternate;
}

/* Paragraph Styling */
.comment-section > p {
  color: var(--text-secondary);
  font-size: 1.1rem;
  margin-bottom: 2rem;
  font-style: italic;
}

/* Discussion Header */
.comment-section .flex.justify-between.items-center {
  border-bottom: 2px solid var(--border);
  padding-bottom: 1.5rem;
  margin-bottom: 2.5rem;
}

.comment-section .text-lg.lg\\:text-2xl {
  position: relative;
  color: var(--text-primary);
  font-weight: 700;
}

.comment-section .text-lg.lg\\:text-2xl::after {
  content: '';
  position: absolute;
  bottom: -12px;
  left: 0;
  width: 50px;
  height: 4px;
  background: linear-gradient(90deg, var(--primary), var(--secondary));
  border-radius: 2px;
}

/* Form Styling */
.comment-section form {
  background: var(--bg-secondary);
  padding: 2.5rem; /* Increased padding */
  border-radius: var(--radius);
  border: 2px solid var(--border);
  transition: all 0.3s ease;
  margin-bottom: 2.5rem;
}

.comment-section form:hover {
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

/* Textarea Styling */
.comment-section .py-2.px-4.mb-4 {
  background: var(--bg-primary) !important;
  border: 2px solid var(--border) !important;
  border-radius: 12px !important;
  padding: 1.5rem !important; /* Increased padding */
  transition: all 0.3s ease;
  position: relative;
}

.comment-section .py-2.px-4.mb-4::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: 12px;
  padding: 2px;
  background: linear-gradient(45deg, var(--primary), var(--secondary), var(--accent));
  background-size: 400% 400%;
  animation: gradientBorder 6s ease infinite;
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  z-index: -1;
}

.comment-section .py-2.px-4.mb-4:focus-within {
  border-color: var(--primary) !important;
  box-shadow: 0 0 0 4px rgba(108, 99, 255, 0.2) !important;
}

.comment-section textarea {
  background: transparent !important;
  color: var(--text-primary) !important;
  font-size: 1rem !important;
  line-height: 1.6 !important;
  min-height: 140px !important; /* Increased height */
  resize: vertical !important;
  width: 100% !important;
}

.comment-section textarea::placeholder {
  color: var(--text-secondary) !important;
  opacity: 0.7 !important;
}

.comment-section textarea:focus {
  outline: none !important;
  box-shadow: none !important;
}

/* Submit Button Styling */
.comment-section button[type="submit"] {
  background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
  border: none !important;
  border-radius: 50px !important;
  padding: 1rem 2.5rem !important; /* Increased padding */
  font-weight: 600 !important;
  font-size: 1rem !important;
  color: #ffffff !important;
  transition: all 0.3s ease !important;
  position: relative !important;
  overflow: hidden !important;
  box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3) !important;
  margin: 1rem 0 !important; /* Added margin */
}

.comment-section button[type="submit"]::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: 0.5s;
}

.comment-section button[type="submit"]:hover:not(:disabled)::before {
  left: 100%;
}

.comment-section button[type="submit"]:hover:not(:disabled) {
  transform: translateY(-2px) !important;
  box-shadow: 0 8px 25px rgba(108, 99, 255, 0.4) !important;
}

.comment-section button[type="submit"]:active:not(:disabled) {
  transform: translateY(0) !important;
}

.comment-section button[type="submit"]:disabled {
  opacity: 0.7 !important;
  cursor: not-allowed !important;
  transform: none !important;
}

/* Reply and Like Button Styling */
.comment-section .reply-button,
.comment-section .like-button {
  background: linear-gradient(135deg, var(--accent), var(--primary)) !important;
  border: none !important;
  border-radius: 40px !important;
  padding: 0.75rem 2rem !important; /* Added padding */
  font-weight: 600 !important;
  font-size: 0.875rem !important;
  color: #ffffff !important;
  transition: all 0.3s ease !important;
  position: relative !important;
  overflow: hidden !important;
  box-shadow: 0 4px 12px rgba(54, 209, 220, 0.3) !important;
  margin: 0.5rem 1rem !important; /* Added margin */
  display: inline-flex !important;
  align-items: center !important;
  gap: 0.5rem !important;
}

.comment-section .reply-button::before,
.comment-section .like-button::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
  transition: 0.5s;
}

.comment-section .reply-button:hover:not(:disabled)::before,
.comment-section .like-button:hover:not(:disabled)::before {
  left: 100%;
}

.comment-section .reply-button:hover:not(:disabled),
.comment-section .like-button:hover:not(:disabled) {
  transform: translateY(-2px) !important;
  box-shadow: 0 8px 20px rgba(54, 209, 220, 0.4) !important;
}

.comment-section .reply-button:active:not(:disabled),
.comment-section .like-button:active:not(:disabled) {
  transform: translateY(0) !important;
}

.comment-section .reply-button:disabled,
.comment-section .like-button:disabled {
  opacity: 0.7 !important;
  cursor: not-allowed !important;
  transform: none !important;
}

/* Loading Animation */
.comment-section .animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Empty State */
.comment-section > div > p {
  text-align: center;
  padding: 3.5rem 2.5rem; /* Increased padding */
  background: var(--bg-secondary);
  border-radius: var(--radius);
  border: 2px dashed var(--border);
  color: var(--text-secondary);
  font-size: 1.2rem;
  transition: all 0.3s ease;
}

.comment-section > div > p:hover {
  border-color: var(--primary);
  transform: scale(1.02);
}

/* Responsive Design */
@media (max-width: 768px) {
  .comment-section {
    padding: 2rem 1.5rem;
  }
  .comment-section h3 {
    font-size: 1.5rem;
  }
  .comment-section > p {
    font-size: 1rem;
  }
  .comment-section form {
    padding: 2rem;
  }
  .comment-section .py-2.px-4.mb-4 {
    padding: 1.2rem !important;
  }
  .comment-section button[type="submit"],
  .comment-section .reply-button,
  .comment-section .like-button {
    width: 100%;
    margin: 0.5rem 0 !important;
  }
}

@media (max-width: 480px) {
  .comment-section {
    padding: 1.5rem 1rem;
  }
  .comment-section h3 {
    font-size: 1.3rem;
  }
  .comment-section > p {
    font-size: 0.9rem;
  }
  .comment-section form {
    padding: 1.5rem;
  }
  .comment-section .py-2.px-4.mb-4 {
    padding: 1rem !important;
  }
  .comment-section button[type="submit"],
  .comment-section .reply-button,
  .comment-section .like-button {
    padding: 0.75rem 1.5rem !important;
    font-size: 0.875rem !important;
  }
}

@media (max-width: 320px) {
  .comment-section {
    padding: 1rem 0.75rem;
  }
  .comment-section h3 {
    font-size: 1.2rem;
  }
  .comment-section > p {
    font-size: 0.85rem;
  }
  .comment-section form {
    padding: 1rem;
  }
  .comment-section .py-2.px-4.mb-4 {
    padding: 0.75rem !important;
  }
}

/* Focus States for Accessibility */
.comment-section textarea:focus-visible,
.comment-section button[type="submit"]:focus-visible,
.comment-section .reply-button:focus-visible,
.comment-section .like-button:focus-visible {
  outline: 2px solid var(--primary) !important;
  outline-offset: 2px !important;
}

/* Custom Scrollbar */
.comment-section textarea::-webkit-scrollbar {
  width: 6px;
}

.comment-section textarea::-webkit-scrollbar-track {
  background: var(--bg-secondary);
}

.comment-section textarea::-webkit-scrollbar-thumb {
  background: var(--primary);
  border-radius: 3px;
}

.comment-section textarea::-webkit-scrollbar-thumb:hover {
  background: var(--primary-dark);
}

/* Animation Keyframes */
@keyframes gradientBorder {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}

@keyframes textGlow {
  0% { text-shadow: 0 0 8px rgba(108, 99, 255, 0.3); }
  100% { text-shadow: 0 0 12px rgba(108, 99, 255, 0.5); }
}





.animated-description {
    font-size: clamp(1.5rem, 5vw, 1.75rem); /* Responsive font size */
    font-weight: 700;
    color: #000000; /* Black text in light mode */
    background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee, #f9d423, #4f46e5);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    background-clip: text;
    text-shadow: 0 0 8px rgba(79, 70, 229, 0.5), 0 0 12px rgba(236, 72, 153, 0.4);
    animation: gradientFlow 5s ease-in-out infinite, subtlePulse 2s ease-in-out infinite alternate;
    display: inline-block;
    position: relative;
    user-select: none;
    padding: 2px 8px;
    border-radius: 6px;
    transition: all 0.3s ease;
}

@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes subtlePulse {
    0% { 
        transform: scale(1); 
        text-shadow: 0 0 8px rgba(79, 70, 229, 0.5), 0 0 12px rgba(236, 72, 153, 0.4); 
    }
    100% { 
        transform: scale(1.03); 
        text-shadow: 0 0 12px rgba(79, 70, 229, 0.7), 0 0 18px rgba(236, 72, 153, 0.6); 
    }
}

/* Light Mode Adjustments */
[data-theme="light"] .animated-description {
    color: #000000; /* Black text for light mode */
    background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee, #f9d423, #4f46e5);
    text-shadow: 0 0 8px rgba(79, 70, 229, 0.5), 0 0 12px rgba(236, 72, 153, 0.4);
    border: 2px solid transparent;
    background-clip: padding-box;
    position: relative;
}

[data-theme="light"] .animated-description::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 6px;
    padding: 2px;
    background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee);
    background-size: 400% 400%;
    animation: gradientBorder 6s ease infinite;
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    z-index: -1;
}

/* Dark Mode Adjustments */
[data-theme="dark"] .animated-description {
    color: #ffffff; /* White text for dark mode */
    background: linear-gradient(90deg, #833ab4, #ff416c, #40e0d0, #f9d423, #833ab4);
    text-shadow: 0 0 8px rgba(131, 58, 180, 0.6), 0 0 12px rgba(255, 65, 108, 0.5);
    border: 2px solid transparent;
    background-clip: padding-box;
    position: relative;
}

[data-theme="dark"] .animated-description::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    border-radius: 6px;
    padding: 2px;
    background: linear-gradient(45deg, #833ab4, #ff416c, #40e0d0);
    background-size: 400% 400%;
    animation: gradientBorder 6s ease infinite;
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    z-index: -1;
}

@keyframes gradientBorder {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Responsive Adjustments */
@media screen and (max-width: 768px) {
    .animated-description {
        font-size: clamp(1.25rem, 4vw, 1.5rem);
        padding: 2px 6px;
    }
}

@media screen and (max-width: 480px) {
    .animated-description {
        font-size: clamp(1rem, 3.5vw, 1.25rem);
        padding: 1px 4px;
    }
}

@media screen and (max-width: 320px) {
    .animated-description {
        font-size: clamp(0.875rem, 3vw, 1rem);
        padding: 1px 3px;
    }
}



    </style>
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
            </div>
        </div>
        @isset($header)
            @if(trim($header) != '')
                <header class="shadow">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                        <button @click="theme = theme === 'dark' ? 'light' : 'dark'; document.documentElement.setAttribute('data-theme', theme); localStorage.setItem('theme', theme); $el.setAttribute('data-state', theme)" class="theme-toggle" :data-state="theme" type="button"></button>
                    </div>
                </header>
            @endif
        @endisset
        @include('layouts.navigation')
        <main>
            <div class="container">
                <!-- Hero Section -->
                <section id="blog" class="hero">
                    <div class="container">
                        <h1>Welcome to AMMAR Blog</h1>
                        <p>Discover amazing articles, tutorials, and insights about web development, Laravel, and modern PHP practices.</p>
                        <a href="#post1" class="btn-primary">Blogs</a>
                    </div>
                </section>

                <!-- Full Post Section -->
                <div id="post1" class="posts-dark-section">
                    <h2 class="section-title">{{ $post->post_title }}</h2>
                    <div class="max-w-4xl mx-auto px-4 py-8">
                        <div class="mb-8">
                            <h1 class="animated-description">Title :</h1><br>
                            <h1 class="post-title">{{ $post->post_title }}</h1>
                            <div class="post-meta">
                                <span>Published on {{ $post->created_at->format('F j, Y') }}</span>
                            </div>
                        </div>

                        <br><br>
                        <h1 class="animated-description">Image :</h1><br><br>
                        @if($post->image)
                            <div class="mb-8 rounded-lg overflow-hidden">
                                <img style="width: 800px;" src="{{ $post->image_url }}" alt="{{ $post->post_title }}" class="w-full h-auto object-cover">
                            </div>
                        @endif

                        <br><br>
                        <h1 class="animated-description">Description :</h1><br>
                        <br>
                        <div class="prose max-w-none mb-12">
                            {!! $post->description !!}
                        </div>
                    </div>
                </div>

               
            </div>
        </main>
    </div>
    @livewireScripts
</body>
</html>

 
    <!-- Livewire Scripts -->
<script src="/livewire/livewire.js?id=df3a17f2"   data-csrf="vOfkjF4dF5cIkJokbvNJThoUOZiXGdiHckk1cqpr" data-update-uri="/livewire/update" data-navigate-once="true"></script>
</body>
</html>

 <!-- Comment Section -->
                <div class="container mt-16 pt-8">
                    <div class="max-w-4xl mx-auto px-4">
                        <div class="comment-section">
                            <h3>Comments Section</h3>
                    <livewire:comments :model="$post"/>
