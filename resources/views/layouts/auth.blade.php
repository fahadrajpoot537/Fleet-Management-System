<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Login') - {{ config('app.name', 'Arrow Car Hire') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('arrowlogo1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('arrowlogo1.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    @stack('styles')
    
    <script>
        // Set theme immediately to prevent flash
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    
    <style>
        /* Light Mode (Default) */
        [data-theme="light"] {
            --body-bg: #f5f7fa;
            --body-text: #1a1d20;
            --card-bg: #ffffff;
            --card-text: #1a1d20;
            --card-border: #e5e7eb;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        /* Dark Mode */
        [data-theme="dark"] {
            --body-bg: #0f1114;
            --body-text: #f9fafb;
            --card-bg: #1a1d20;
            --card-text: #f9fafb;
            --card-border: #2d3135;
            --card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3), 0 1px 2px 0 rgba(0, 0, 0, 0.2);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--body-bg);
            color: var(--body-text);
            transition: background-color 0.3s ease, color 0.3s ease;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 2rem;
        }

        .card {
            background-color: var(--card-bg);
            color: var(--card-text);
            border-color: var(--card-border);
            border-radius: 0.75rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .form-control {
            background-color: var(--card-bg);
            color: var(--body-text);
            border-color: var(--card-border);
        }

        .form-control:focus {
            background-color: var(--card-bg);
            color: var(--body-text);
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }

        .form-label {
            color: var(--body-text);
            font-weight: 500;
        }

        /* Override Bootstrap text utility classes */
        [data-theme="dark"] .text-dark,
        [data-theme="dark"] .text-black,
        [data-theme="dark"] .text-light,
        [data-theme="dark"] .text-white,
        [data-theme="dark"] .text-muted {
            color: var(--body-text) !important;
        }

        [data-theme="light"] .text-dark,
        [data-theme="light"] .text-black,
        [data-theme="light"] .text-light,
        [data-theme="light"] .text-white {
            color: var(--body-text) !important;
        }

        /* Override Bootstrap background utility classes */
        [data-theme="dark"] .bg-light,
        [data-theme="dark"] .bg-white {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        [data-theme="light"] .bg-dark,
        [data-theme="light"] .bg-black {
            background-color: var(--card-bg) !important;
            color: var(--body-text) !important;
        }

        /* Ensure all text elements use theme colors */
        [data-theme="dark"] h1,
        [data-theme="dark"] h2,
        [data-theme="dark"] h3,
        [data-theme="dark"] h4,
        [data-theme="dark"] h5,
        [data-theme="dark"] h6,
        [data-theme="dark"] p,
        [data-theme="dark"] span,
        [data-theme="dark"] label,
        [data-theme="dark"] small {
            color: var(--body-text) !important;
        }

        [data-theme="light"] h1,
        [data-theme="light"] h2,
        [data-theme="light"] h3,
        [data-theme="light"] h4,
        [data-theme="light"] h5,
        [data-theme="light"] h6,
        [data-theme="light"] p,
        [data-theme="light"] span,
        [data-theme="light"] label,
        [data-theme="light"] small {
            color: var(--body-text) !important;
        }

        /* Dark mode input fields */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: var(--card-bg) !important;
            color: #f9fafb !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: var(--card-bg) !important;
            color: #f9fafb !important;
            border-color: #4cb286 !important;
            box-shadow: 0 0 0 0.2rem rgba(76, 178, 134, 0.25) !important;
        }

        [data-theme="dark"] .form-control::placeholder,
        [data-theme="dark"] .form-select::placeholder {
            color: #9ca3af !important;
            opacity: 0.7;
        }

        /* Theme Toggle Button */
        .theme-toggle {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            color: var(--body-text);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: var(--card-shadow);
        }

        .theme-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .theme-toggle:active {
            transform: scale(0.95);
        }
    </style>
</head>
<body>
    <!-- Theme Toggle -->
    <button class="theme-toggle" id="themeToggle" type="button" title="Toggle Theme">
        <i class="bi bi-moon"></i>
    </button>

    <!-- Auth Content -->
    <div class="auth-container">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Theme Management
        function getTheme() {
            return localStorage.getItem('theme') || 'light';
        }

        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
            updateThemeIcon(theme);
        }

        function updateThemeIcon(theme) {
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                if (theme === 'dark') {
                    themeToggle.innerHTML = '<i class="bi bi-sun"></i>';
                } else {
                    themeToggle.innerHTML = '<i class="bi bi-moon"></i>';
                }
            }
        }

        function toggleTheme() {
            const currentTheme = getTheme();
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            setTheme(newTheme);
        }

        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = getTheme();
            setTheme(savedTheme);

            // Theme toggle button
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', toggleTheme);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>

