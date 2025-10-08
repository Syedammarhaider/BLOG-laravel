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


.animated-description {
    font-size: clamp(1.75rem, 5.5vw, 2rem); /* Increased font size */
    font-weight: 700;
    color: #000000; /* Black text in light mode */
    background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee, #f9d423, #4f46e5);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    background-clip: text;
    text-shadow: 0 0 8px rgba(79, 70, 229, 0.5), 0 0 12px rgba(236, 72, 153, 0.4);
    animation: gradientFlow 5s ease-in-out infinite, subtlePulse 2s ease-in-out infinite alternate;
    display: block; /* Changed to block for justification */
    text-align: justify; /* Justify text for equal left/right alignment */
    text-justify: inter-word; /* Better spacing for justified text */
    max-width: 800px; /* Limit width for better justification */
    margin: 0 auto; /* Center the text block */
    position: relative;
    user-select: none;
    padding: 4px 12px; /* Adjusted padding for larger text */
    border-radius: 8px;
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
    border-radius: 8px;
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
    border-radius: 8px;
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
        font-size: clamp(1.5rem, 4.5vw, 1.75rem);
        padding: 3px 8px;
        max-width: 90%;
    }
}

@media screen and (max-width: 480px) {
    .animated-description {
        font-size: clamp(1.25rem, 4vw, 1.5rem);
        padding: 2px 6px;
        max-width: 95%;
    }
}

@media screen and (max-width: 320px) {
    .animated-description {
        font-size: clamp(1rem, 3.5vw, 1.25rem);
        padding: 2px 4px;
        max-width: 100%;
    }
}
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
        
        footer {
            background: #f3f4f6;
            padding: 1rem 0;
            text-align: center;
            font-size: 0.875rem;
            color: #6b7280;
            border-radius: 12px;
            margin: 10px;
        }
        
        .social-icons a {
            margin: 0 0.5rem;
            color: #6b7280;
        }
        .social-icons a:hover {
            color: #1d4ed8;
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
        
        .featured-posts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            padding-bottom: 3rem;
            background: transparent;
        }
        
        .post-card {
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow:
                0 4px 8px rgb(0 0 0 / 0.05),
                0 8px 20px rgb(79 70 229 / 0.15);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            user-select: none;
        }
        
        .post-card:hover {
            box-shadow:
                0 10px 20px rgb(79 70 229 / 0.6),
                0 0 40px rgb(236 72 153 / 0.7),
                0 0 60px rgb(34 211 238 / 0.8);
            transform: scale(1.04) translateY(-8px);
            z-index: 5;
        }
        
        .post-image {
            overflow: hidden;
            position: relative;
            flex-shrink: 0;
            height: 180px;
            border-bottom: 4px solid transparent;
            border-image: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee) 1;
            border-radius: 14px 14px 0 0;
            transition: border-color 0.3s ease;
        }
        
        .post-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s ease;
            display: block;
            border-radius: 0;
        }
        
        .post-card:hover .post-image img {
            transform: scale(1.12) rotate(2deg);
        }
        
        .post-card:hover .post-image {
            border-color: #ec4899;
            box-shadow:
                0 0 15px #4f46e5,
                0 0 40px #ec4899,
                0 0 70px #22d3ee;
            border-radius: 14px 14px 0 0;
        }
        
        .post-content {
            padding: 1rem 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            background: transparent;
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
        
        .post-title {
            font-size: 1.3rem;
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
        
        .post-card:hover .post-title {
            animation: gradientText 6s ease infinite;
            background-position: 100% 50%;
        }
        
        .post-excerpt {
            color: #4b5563;
            font-size: 1rem;
            flex-grow: 1;
            user-select: text;
            line-height: 1.45;
        }
        
        .read-more {
            font-weight: 700;
            font-size: 0.95rem;
            color: #4f46e5;
            text-decoration: none;
            align-self: flex-start;
            position: relative;
            overflow: hidden;
            padding-bottom: 3px;
            border-bottom: 2px solid transparent;
        }
        
        .read-more:hover {
            color: #ec4899;
            border-bottom-color: #22d3ee;
            text-shadow:
                0 0 8px #4f46e5,
                0 0 14px #ec4899;
            transition: all 0.3s ease;
        }
        
        .read-more::after {
            content: '→';
            margin-left: 8px;
            font-weight: 900;
            display: inline-block;
            position: relative;
            transition: transform 0.3s ease;
        }
        
        .read-more:hover::after {
            transform: translateX(4px);
        }
        
        /* Light theme footer */
        footer {
            background: #f3f4f6;
            color: #4b5563;
            padding: 3rem 0 1.5rem 0;
            user-select: none;
            box-shadow: inset 0 3px 20px rgba(0 0 0 / 0.05);
            border-radius: 12px;
            margin: 10px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 2rem;
            background: transparent;
        }
        
        .footer-column {
            flex: 1 1 250px;
            min-width: 240px;
            max-width: 350px;
        }
        
        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 800;
            letter-spacing: 1.3px;
            color: #4f46e5;
            text-shadow: 0 0 6px #4f46e599;
        }
        
        .footer-column p {
            font-style: italic;
            line-height: 1.5;
            color: #4b5563;
        }
        
        .footer-links {
            list-style: none;
            padding-left: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.6rem;
        }
        
        .footer-links a {
            color: #6b7280;
            text-decoration: none;
            font-weight: 600;
            position: relative;
            transition: color 0.3s ease;
            cursor: pointer;
        }
        
        .footer-links a::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #4f46e5, #ec4899);
            bottom: -3px;
            left: 0;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.25s ease;
        }
        
        .footer-links a:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        
        .footer-links a:hover {
            color: #1f2937;
            text-shadow: 0 0 8px #4f46e5;
        }
        
        .social-links a {
            color: #6b7280;
            font-size: 1.8rem;
            margin-right: 1rem;
            transition: transform 0.4s ease, color 0.4s ease;
            display: inline-block;
            cursor: pointer;
            text-shadow:
                0 0 5px #4f46e5,
                0 0 10px #4f46e5;
        }
        
        .social-links a:hover {
            color: #4f46e5;
            transform: rotate(10deg) scale(1.15);
            text-shadow:
                0 0 8px #4f46e5,
                0 0 15px #ec4899;
            filter: drop-shadow(0 0 5px #4f46e5);
        }
        
        .copyright {
            text-align: center;
            margin-top: 2.5rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #6b7280;
            font-style: italic;
            user-select: text;
        }
        
        /* Light theme profile section */
        .profile-section {
            background: linear-gradient(135deg, #f0f9ff, #f9f0ff, #f0f9ff);
            background-size: 400% 400%;
            animation: gradientShift 10s ease infinite;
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
            background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 10%, rgba(236, 72, 153, 0.05) 20%, transparent 50%);
            animation: pulse 12s ease infinite;
            z-index: -1;
        }
        
        .profile-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%234f46e5" fill-opacity="0.05"%3E%3Cpath d="M0 0h20v20H0z"/%3E%3Ccircle cx="10" cy="10" r="2"/%3E%3C/g%3E%3C/svg%3E');
            z-index: -1;
        }
        
        .profile-card {
            background: linear-gradient(135deg, #ffffff, #f0f9ff, #f9f0ff);
            border: 3px solid transparent;
            border-image: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5) 1;
            border-radius: 30px;
            box-shadow: 0 15px 40px rgba(79, 70, 229, 0.2), 0 0 20px rgba(236, 72, 153, 0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: sparkle 8s ease infinite;
        }
        
        .profile-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(79, 70, 229, 0.3), 0 0 30px rgba(236, 72, 153, 0.2);
        }
        
        .profile-header {
            background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
            background-size: 400% 400%;
            animation: gradientShift 6s ease infinite;
            border-radius: 28px 28px 0 0;
            position: relative;
            overflow: hidden;
        }
        
        .profile-header::before {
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
        
        .profile-avatar {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }
        
        .profile-avatar:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 0 20px rgba(79, 70, 229, 0.5);
        }
        
        .profile-tab-button {
            color: #1f2937;
            background: transparent;
            border: none;
            position: relative;
            transition: color 0.3s ease;
            font-weight: 600;
        }
        
        .profile-tab-button::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee);
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        
        .profile-tab-button:hover::after {
            width: 100%;
        }
        
        .profile-tab-button:hover {
            color: #4f46e5;
            text-shadow: 0 0 5px rgba(79, 70, 229, 0.4);
        }
        
        .profile-tab-button-active {
            color: #4f46e5;
            font-weight: 800;
            border-bottom: 4px solid transparent;
            background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .profile-tab-button-active::after {
            width: 100%;
        }
        
        .profile-input {
            border: 2px solid #d1d5db;
            border-radius: 16px;
            padding: 1rem;
            background: linear-gradient(135deg, #ffffff, #f0f9ff);
            box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            font-size: 1rem;
            color: #1f2937;
        }
        
        .profile-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.3);
            background: #f8fafc;
            outline: none;
        }
        
        .profile-form label {
            color: #1f2937;
        }
        
        .comment-section {
            background: linear-gradient(135deg, #f0f9ff, #ffffff);
            border-radius: 20px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            animation: fadeIn 0.5s ease;
        }
        
        .comment-input {
            border: 2px solid #d1d5db;
            border-radius: 12px;
            padding: 0.75rem;
            background: linear-gradient(135deg, #ffffff, #f0f9ff);
            color: #1f2937;
            width: 100%;
            font-size: 1rem;
            resize: vertical;
        }
        
        .comment-input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
            outline: none;
        }
        
        .comment-button {
            padding: 0.5rem 1.5rem;
            font-size: 1rem;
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
            gap: 0.5rem;
            z-index: 1;
            animation: gradientShift 6s ease infinite;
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
        
        [data-theme="dark"] .post-card {
            background: #1e1e1e;
            box-shadow:
                0 4px 8px rgb(255 255 255 / 0.05),
                0 8px 20px rgb(249 212 35 / 0.15);
        }
        
        [data-theme="dark"] .post-card:hover {
            box-shadow:
                0 10px 20px rgb(255 74 73 / 0.6),
                0 0 40px rgb(249 212 35 / 0.7),
                0 0 60px rgb(64 224 208 / 0.8);
        }
        
        [data-theme="dark"] .post-image {
            border-image: linear-gradient(45deg, #ff416c, #833ab4, #40e0d0) 1;
        }
        
        [data-theme="dark"] .post-card:hover .post-image {
            border-color: #f9d423;
            box-shadow:
                0 0 15px #ff4e50,
                0 0 40px #f9d423,
                0 0 70px #40e0d0;
        }
        
        [data-theme="dark"] .post-meta {
            color: #666;
        }
        
        [data-theme="dark"] .post-title {
            color: #f9d423;
            background: linear-gradient(270deg, #ff416c, #833ab4, #40e0d0, #ff416c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        [data-theme="dark"] .post-excerpt {
            color: #ccc;
        }
        
        [data-theme="dark"] .read-more {
            color: #f9d423;
        }
        
        [data-theme="dark"] .read-more:hover {
            color: #ff416c;
        }
        
        [data-theme="dark"] footer {
            background: #111;
            color: #ccc;
            box-shadow: inset 0 3px 20px rgba(255 255 255 / 0.05);
        }
        
        [data-theme="dark"] .footer-column h3 {
            color: #ff9a9e;
            text-shadow: 0 0 6px #ff9a9e99;
        }
        
        [data-theme="dark"] .footer-column p {
            color: #ddd;
        }
        
        [data-theme="dark"] .footer-links a {
            color: #aaa;
        }
        
        [data-theme="dark"] .footer-links a::after {
            background: linear-gradient(90deg, #ff6a00, #ee0979);
        }
        
        [data-theme="dark"] .footer-links a:hover {
            color: #fff;
        }
        
        [data-theme="dark"] .social-links a {
            color: #eee;
            text-shadow:
                0 0 5px #f9d423,
                0 0 10px #f9d423;
        }
        
        [data-theme="dark"] .social-links a:hover {
            color: #ff6a00;
            text-shadow:
                0 0 8px #ff6a00,
                0 0 15px #ee0979;
        }
        
        [data-theme="dark"] .copyright {
            color: #888;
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
        
        [data-theme="dark"] .profile-section {
            background: linear-gradient(135deg, #1e293b, #0f172a, #2d3748, #1e293b);
        }
        
        [data-theme="dark"] .profile-section::before {
            background: radial-gradient(circle, rgba(124, 58, 237, 0.4) 10%, rgba(219, 39, 119, 0.3) 20%, transparent 50%);
        }
        
        [data-theme="dark"] .profile-section::after {
            background: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%237c3aed" fill-opacity="0.1"%3E%3Cpath d="M0 0h20v20H0z"/%3E%3Ccircle cx="10" cy="10" r="2"/%3E%3C/g%3E%3C/svg%3E');
        }
        
        [data-theme="dark"] .profile-card {
            background: linear-gradient(135deg, #1e293b, #374151);
            border-image: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed) 1;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(124, 58, 237, 0.2);
        }
        
        [data-theme="dark"] .profile-header {
            background: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed);
        }
        
        [data-theme="dark"] .profile-tab-button {
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .profile-tab-button:hover {
            color: #db2777;
        }
        
        [data-theme="dark"] .profile-tab-button-active {
            background: linear-gradient(90deg, #7c3aed, #db2777, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        [data-theme="dark"] .profile-tab-button-active::after {
            background: linear-gradient(90deg, #7c3aed, #db2777, #06b6d4);
        }
        
        [data-theme="dark"] .profile-input {
            border-color: #475569;
            background: linear-gradient(135deg, #1e293b, #374151);
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .profile-input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.3);
            background: #1e293b;
        }
        
        [data-theme="dark"] .profile-form label {
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .comment-section {
            background: linear-gradient(135deg, #1e293b, #374151);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
        }
        
        [data-theme="dark"] .comment-input {
            border-color: #475569;
            background: linear-gradient(135deg, #1e293b, #374151);
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .comment-input:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.3);
        }
        
        [data-theme="dark"] .comment-button {
            background: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4);
            box-shadow: 0 0 5px rgba(124, 58, 237, 0.5), 0 0 15px rgba(219, 39, 119, 0.4);
        }
        
        [data-theme="dark"] .comment-button:hover {
            box-shadow: 0 0 10px rgba(124, 58, 237, 0.7), 0 0 20px rgba(219, 39, 119, 0.6);
        }
        
        /* FIXES FOR TEXT VISIBILITY IN BOTH MODES */
        
        /* Ensure all text is visible in both modes */
        [data-theme="light"] .text-content,
        [data-theme="light"] .post-content,
        [data-theme="light"] .form-content,
        [data-theme="light"] .profile-content,
        [data-theme="light"] .comment-content {
            color: #1f2937;
        }
        
        [data-theme="dark"] .text-content,
        [data-theme="dark"] .post-content,
        [data-theme="dark"] .form-content,
        [data-theme="dark"] .profile-content,
        [data-theme="dark"] .comment-content {
            color: #e0e0e0;
        }
        
        /* Fix for input fields and textareas */
        [data-theme="light"] input,
        [data-theme="light"] textarea,
        [data-theme="light"] select {
            color: #1f2937;
            background-color: #ffffff;
        }
        
        [data-theme="dark"] input,
        [data-theme="dark"] textarea,
        [data-theme="dark"] select {
            color: #e0e0e0;
            background-color: #1e293b;
        }
        
        /* Fix for form labels */
        [data-theme="light"] label {
            color: #1f2937;
        }
        
        [data-theme="dark"] label {
            color: #e0e0e0;
        }
        
        /* Fix for buttons in both modes */
        [data-theme="light"] .btn-secondary {
            background-color: #f3f4f6;
            color: #1f2937;
            border: 1px solid #d1d5db;
        }
        
        [data-theme="dark"] .btn-secondary {
            background-color: #374151;
            color: #e0e0e0;
            border: 1px solid #4b5563;
        }
        
        /* Fix for profile section in dark mode */
        [data-theme="dark"] .profile-section .container {
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .profile-card .text-gray-900 {
            color: #e0e0e0 !important;
        }
        
        [data-theme="dark"] .profile-card .text-gray-700 {
            color: #d1d5db !important;
        }
        
        [data-theme="dark"] .profile-card .text-gray-500 {
            color: #9ca3af !important;
        }
        
        /* Fix for form elements in profile section */
        [data-theme="dark"] .profile-form .text-gray-700 {
            color: #d1d5db !important;
        }
        
        [data-theme="dark"] .profile-form .text-gray-900 {
            color: #e0e0e0 !important;
        }
        
        /* Fix for pending status in both modes */
        [data-theme="light"] .pending-status {
            color: #d97706;
            background-color: #fef3c7;
        }
        
        [data-theme="dark"] .pending-status {
            color: #fbbf24;
            background-color: #451a03;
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
            .post-image, [data-theme="dark"] .post-image {
                height: 140px;
            }
            .theme-toggle, .back-button {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
            .back-button svg {
                width: 0.9rem;
                height: 0.9rem;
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
            .featured-posts, [data-theme="dark"] .featured-posts {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .post-image, [data-theme="dark"] .post-image {
                height: 180px;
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
            .footer-column, [data-theme="dark"] .footer-column {
                flex-basis: 100%;
            }
            .footer-content, [data-theme="dark"] .footer-content {
                gap: 1.5rem;
            }
            .theme-toggle, .back-button {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            .back-button svg {
                width: 0.8rem;
                height: 0.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .profile-section, [data-theme="dark"] .profile-section {
                padding-top: 1.5rem;
            }
            .profile-header, [data-theme="dark"] .profile-header {
                flex-direction: column;
                text-align: center;
                padding: 2rem;
            }
            .profile-avatar, [data-theme="dark"] .profile-avatar {
                width: 80px;
                height: 80px;
            }
            .profile-tabs, [data-theme="dark"] .profile-tabs {
                flex-direction: column;
                gap: 0.5rem;
                padding: 0 1.5rem;
            }
            .profile-tab-button, .profile-tab-button-active, [data-theme="dark"] .profile-tab-button, [data-theme="dark"] .profile-tab-button-active {
                width: 100%;
                text-align: center;
                padding: 0.75rem;
                border-radius: 12px;
            }
            .profile-tab-button::after, [data-theme="dark"] .profile-tab-button::after {
                display: none;
            }
            .profile-form, [data-theme="dark"] .profile-form {
                padding: 1.5rem;
            }
            .profile-input, .comment-input, [data-theme="dark"] .profile-input, [data-theme="dark"] .comment-input {
                padding: 0.875rem;
            }
            .comment-section, [data-theme="dark"] .comment-section {
                padding: 1rem;
            }
            .comment-button, [data-theme="dark"] .comment-button {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 480px) {
            .profile-section, [data-theme="dark"] .profile-section {
                padding-top: 1rem;
            }
            .profile-card, [data-theme="dark"] .profile-card {
                margin: 0 0.5rem;
                border-radius: 20px;
            }
            .profile-header, [data-theme="dark"] .profile-header {
                padding: 1.5rem;
            }
            .profile-avatar, [data-theme="dark"] .profile-avatar {
                width: 64px;
                height: 64px;
            }
            .profile-input, .comment-input, [data-theme="dark"] .profile-input, [data-theme="dark"] .comment-input {
                font-size: 16px;
                padding: 0.75rem;
            }
            .profile-tabs, [data-theme="dark"] .profile-tabs {
                gap: 0.25rem;
            }
            .profile-tab-button, .profile-tab-button-active, [data-theme="dark"] .profile-tab-button, [data-theme="dark"] .profile-tab-button-active {
                font-size: 0.9rem;
                padding: 0.5rem;
            }
            .comment-button, [data-theme="dark"] .comment-button {
                font-size: 0.85rem;
                padding: 0.4rem 0.8rem;
            }
        }
        
        @media (max-width: 320px) {
            .profile-header, [data-theme="dark"] .profile-header {
                padding: 1rem;
            }
            .profile-avatar, [data-theme="dark"] .profile-avatar {
                width: 56px;
                height: 56px;
            }
            .profile-input, .comment-input, [data-theme="dark"] .profile-input, [data-theme="dark"] .comment-input {
                padding: 0.5rem;
            }
            .profile-tab-button, .profile-tab-button-active, [data-theme="dark"] .profile-tab-button, [data-theme="dark"] .profile-tab-button-active {
                font-size: 0.85rem;
                padding: 0.4rem;
            }
            .comment-button, [data-theme="dark"] .comment-button {
                font-size: 0.8rem;
                padding: 0.3rem 0.6rem;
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


        /* Profile Section Styling */
.profile-section {
    background: linear-gradient(135deg, #f0f9ff, #f9f0ff, #f0f9ff);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    min-height: 100vh;
    padding: 3rem 0; /* Increased padding */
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
    background: radial-gradient(circle, rgba(79, 70, 229, 0.1) 10%, rgba(236, 72, 153, 0.05) 20%, transparent 50%);
    animation: pulse 12s ease infinite;
    z-index: -1;
}

.profile-section::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('data:image/svg+xml,%3Csvg width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%234f46e5" fill-opacity="0.05"%3E%3Cpath d="M0 0h20v20H0z"/%3E%3Ccircle cx="10" cy="10" r="2"/%3E%3C/g%3E%3C/svg%3E');
    z-index: -1;
}

.profile-card {
    background: linear-gradient(135deg, #ffffff, #f0f9ff, #f9f0ff);
    border: 3px solid transparent;
    border-image: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5) 1;
    border-radius: 30px;
    box-shadow: 0 15px 40px rgba(79, 70, 229, 0.2), 0 0 20px rgba(236, 72, 153, 0.1);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    position: relative;
    overflow: hidden;
    animation: sparkle 8s ease infinite;
    margin: 2rem auto; /* Added margin */
    padding: 2rem; /* Increased padding */
}

.profile-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(79, 70, 229, 0.3), 0 0 30px rgba(236, 72, 153, 0.2);
}

.profile-header {
    background: linear-gradient(45deg, #4f46e5, #ec4899, #22d3ee, #4f46e5);
    background-size: 400% 400%;
    animation: gradientShift 6s ease infinite;
    border-radius: 28px 28px 0 0;
    position: relative;
    overflow: hidden;
    padding: 3rem 2rem; /* Increased padding */
    text-align: center;
}

.profile-header::before {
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

.profile-avatar {
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    width: 120px; /* Increased size */
    height: 120px; /* Increased size */
    border-radius: 50%;
    border: 4px solid white;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    margin: 0 auto 1.5rem;
}

.profile-avatar:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 0 20px rgba(79, 70, 229, 0.5);
}

.profile-name {
    font-size: 2.5rem; /* Increased font size */
    font-weight: 900;
    color: white;
    margin-bottom: 0.5rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.profile-bio {
    font-size: 1.3rem; /* Increased font size */
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 1rem;
    line-height: 1.6;
}

.profile-stats {
    display: flex;
    justify-content: center;
    gap: 3rem; /* Increased gap */
    margin-top: 1.5rem;
}

.profile-stat {
    text-align: center;
}

.profile-stat-number {
    font-size: 2rem; /* Increased font size */
    font-weight: 800;
    color: white;
    display: block;
}

.profile-stat-label {
    font-size: 1.1rem; /* Increased font size */
    color: rgba(255, 255, 255, 0.8);
    margin-top: 0.5rem;
}

.profile-tabs {
    display: flex;
    justify-content: center;
    gap: 2rem; /* Increased gap */
    padding: 2rem; /* Increased padding */
    border-bottom: 2px solid #e5e7eb;
    background: white;
}

.profile-tab-button {
    color: #1f2937;
    background: transparent;
    border: none;
    position: relative;
    transition: color 0.3s ease;
    font-weight: 600;
    font-size: 1.2rem; /* Increased font size */
    padding: 1rem 1.5rem; /* Increased padding */
    border-radius: 12px;
    cursor: pointer;
}

.profile-tab-button::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 4px;
    background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee);
    border-radius: 2px;
    transition: width 0.3s ease;
}

.profile-tab-button:hover::after {
    width: 100%;
}

.profile-tab-button:hover {
    color: #4f46e5;
    text-shadow: 0 0 5px rgba(79, 70, 229, 0.4);
    background: rgba(79, 70, 229, 0.1);
}

.profile-tab-button-active {
    color: #4f46e5;
    font-weight: 800;
    border-bottom: 4px solid transparent;
    background: linear-gradient(90deg, #4f46e5, #ec4899, #22d3ee);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-color: rgba(79, 70, 229, 0.1);
}

.profile-tab-button-active::after {
    width: 100%;
}

.profile-content {
    padding: 3rem; /* Increased padding */
    background: white;
    border-radius: 0 0 28px 28px;
}

.profile-form {
    max-width: 600px;
    margin: 0 auto;
}

.profile-form-group {
    margin-bottom: 2rem; /* Increased margin */
}

.profile-form label {
    display: block;
    font-size: 1.2rem; /* Increased font size */
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.8rem; /* Increased margin */
}

.profile-input {
    border: 2px solid #d1d5db;
    border-radius: 16px;
    padding: 1.2rem; /* Increased padding */
    background: linear-gradient(135deg, #ffffff, #f0f9ff);
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    font-size: 1.1rem; /* Increased font size */
    color: #1f2937;
    width: 100%;
}

.profile-input:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.3);
    background: #f8fafc;
    outline: none;
}

.profile-textarea {
    min-height: 150px; /* Increased height */
    resize: vertical;
}

.profile-button {
    padding: 1.2rem 2.5rem; /* Increased padding */
    font-size: 1.2rem; /* Increased font size */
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
    gap: 0.8rem; /* Increased gap */
    z-index: 1;
    animation: gradientShift 6s ease infinite;
    margin-top: 1rem;
}

.profile-button:hover,
.profile-button:focus {
    box-shadow: 0 0 10px rgba(79, 70, 229, 0.7), 0 0 20px rgba(236, 72, 153, 0.6);
    transform: translateY(-3px);
    animation-play-state: paused;
}

/* Comment Section */
.comment-section {
    background: linear-gradient(135deg, #f0f9ff, #ffffff);
    border-radius: 20px;
    padding: 2.5rem; /* Increased padding */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    margin-top: 2rem;
    animation: fadeIn 0.5s ease;
}

.comment-input {
    border: 2px solid #d1d5db;
    border-radius: 12px;
    padding: 1.2rem; /* Increased padding */
    background: linear-gradient(135deg, #ffffff, #f0f9ff);
    color: #1f2937;
    width: 100%;
    font-size: 1.1rem; /* Increased font size */
    resize: vertical;
    min-height: 120px; /* Increased height */
}

.comment-input:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.3);
    outline: none;
}

.comment-button {
    padding: 1rem 2rem; /* Increased padding */
    font-size: 1.1rem; /* Increased font size */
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
    gap: 0.8rem; /* Increased gap */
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

/* Dark theme adjustments */
[data-theme="dark"] .profile-section {
    background: linear-gradient(135deg, #1e293b, #0f172a, #2d3748, #1e293b);
}

[data-theme="dark"] .profile-card {
    background: linear-gradient(135deg, #1e293b, #374151);
    border-image: linear-gradient(45deg, #7c3aed, #db2777, #06b6d4, #7c3aed) 1;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(124, 58, 237, 0.2);
}

[data-theme="dark"] .profile-tabs {
    background: #1e293b;
    border-bottom-color: #374151;
}

[data-theme="dark"] .profile-tab-button {
    color: #e0e0e0;
}

[data-theme="dark"] .profile-tab-button:hover {
    color: #db2777;
    background: rgba(219, 39, 119, 0.1);
}

[data-theme="dark"] .profile-tab-button-active {
    background: linear-gradient(90deg, #7c3aed, #db2777, #06b6d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-color: rgba(124, 58, 237, 0.1);
}

[data-theme="dark"] .profile-content {
    background: #1e293b;
}

[data-theme="dark"] .profile-form label {
    color: #e0e0e0;
}

[data-theme="dark"] .profile-input {
    border-color: #475569;
    background: linear-gradient(135deg, #1e293b, #374151);
    color: #e0e0e0;
}

[data-theme="dark"] .profile-input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.3);
    background: #1e293b;
}

[data-theme="dark"] .comment-section {
    background: linear-gradient(135deg, #1e293b, #374151);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
}

[data-theme="dark"] .comment-input {
    border-color: #475569;
    background: linear-gradient(135deg, #1e293b, #374151);
    color: #e0e0e0;
}

[data-theme="dark"] .comment-input:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .profile-section {
        padding: 2rem 0;
    }
    
    .profile-card {
        padding: 1.5rem;
        margin: 1rem auto;
    }
    
    .profile-header {
        padding: 2rem 1rem;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
    }
    
    .profile-name {
        font-size: 2rem;
    }
    
    .profile-bio {
        font-size: 1.1rem;
    }
    
    .profile-stats {
        gap: 2rem;
    }
    
    .profile-stat-number {
        font-size: 1.5rem;
    }
    
    .profile-stat-label {
        font-size: 1rem;
    }
    
    .profile-tabs {
        padding: 1.5rem;
        gap: 1rem;
    }
    
    .profile-tab-button {
        font-size: 1rem;
        padding: 0.8rem 1rem;
    }
    
    .profile-content {
        padding: 2rem;
    }
    
    .profile-form label {
        font-size: 1.1rem;
    }
    
    .profile-input {
        padding: 1rem;
        font-size: 1rem;
    }
    
    .profile-button {
        padding: 1rem 2rem;
        font-size: 1.1rem;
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
            @yield('content')
        </main>
        <footer>
            <div id="contact1" class="container">
                <div class="footer-content">
                    <div class="footer-column">
                        <h3>About AMMAR Blog</h3>
                        <p>Helping developers grow with hands-on Laravel tutorials, clean PHP code, and real-world web dev insights.</p>
                        <div class="social-links">
                            <a href="https://www.instagram.com/ammar_sigma1" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://github.com/Syedammarhaider?tab=repositories" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-github"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/ammar-haider-61136b27b" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        </div>
                    </div>
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="#post1">Blog Posts</a></li>
                            <li><a href="#section1">Contact</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="footer-column">
                        <h3>Categories</h3>
                        <ul class="footer-links">
                            <li><a href="#">Laravel</a></li>
                            <li><a href="#">PHP</a></li>
                            <li><a href="#">JavaScript</a></li>
                            <li><a href="#">CSS</a></li>
                        </ul>
                    </div>
                </div>
                <div class="copyright">
                    &copy; {{ date('Y') }} AMMAR Blog. All rights reserved. Built with Laravel.
                </div>
            </div>
        </footer>
    </div>
    @livewireScripts
</body>
</html>