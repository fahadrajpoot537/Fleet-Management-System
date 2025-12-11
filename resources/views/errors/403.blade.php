<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>403 - Unauthorized Access - Arrow Car Hire</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('fav.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('fav.png') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <script>
        // Set theme immediately to prevent flash
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    
    <style>
        :root {
            --body-bg: #f5f7fa;
            --body-text: #1a1d20;
            --card-bg: #ffffff;
            --card-text: #1a1d20;
            --border-color: #e5e7eb;
        }

        [data-theme="light"] {
            --body-bg: #f5f7fa;
            --body-text: #1a1d20;
            --card-bg: #ffffff;
            --card-text: #1a1d20;
            --border-color: #e5e7eb;
        }

        [data-theme="dark"] {
            --body-bg: #1a1d20;
            --body-text: #e5e7eb;
            --card-bg: #2d3136;
            --card-text: #e5e7eb;
            --border-color: #3d4146;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--body-bg);
            color: var(--body-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .error-container {
            text-align: center;
            padding: 2rem;
            max-width: 600px;
        }

        .error-code {
            font-size: 8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4cb286 0%, #00787d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 1rem;
        }

        .error-title {
            font-size: 2rem;
            font-weight: 600;
            color: var(--card-text);
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 1.125rem;
            color: var(--body-text);
            opacity: 0.8;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .error-icon {
            font-size: 6rem;
            color: #dc3545;
            margin-bottom: 1.5rem;
            opacity: 0.8;
        }

        .btn-home {
            background: linear-gradient(135deg, #4cb286 0%, #00787d 100%);
            border: none;
            color: white;
            padding: 0.75rem 2rem;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.5rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 178, 134, 0.3);
            color: white;
        }

        .btn-secondary {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--card-text);
            padding: 0.75rem 2rem;
            font-size: 1rem;
            font-weight: 500;
            border-radius: 0.5rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
            margin-left: 1rem;
        }

        .btn-secondary:hover {
            background-color: var(--border-color);
            color: var(--card-text);
        }

        @media (max-width: 768px) {
            .error-code {
                font-size: 5rem;
            }

            .error-title {
                font-size: 1.5rem;
            }

            .error-message {
                font-size: 1rem;
            }

            .error-icon {
                font-size: 4rem;
            }

            .btn-home,
            .btn-secondary {
                display: block;
                width: 100%;
                margin: 0.5rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="bi bi-shield-x"></i>
        </div>
        <div class="error-code">403</div>
        <h1 class="error-title">Unauthorized Access</h1>
        <p class="error-message">
            You don't have permission to access this page. Please contact your administrator if you believe this is an error.
        </p>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-home">
                    <i class="bi bi-house-door"></i>
                    Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-home">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Go to Login
                </a>
            @endauth
            <a href="javascript:history.back()" class="btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Go Back
            </a>
        </div>
    </div>
</body>
</html>

