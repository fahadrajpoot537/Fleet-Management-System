<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Arrow Car Hire') }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('arrowlogo1.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('arrowlogo1.png') }}">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #ffffff;
            min-height: 100vh;
        }
        
        .login-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Left Side - Image */
        .login-image-side {
            flex: 1;
            position: relative;
            display: none;
            overflow: hidden;
        }
        
        @media (min-width: 992px) {
            .login-image-side {
                display: block;
            }
        }
        
        .login-image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .login-image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(76, 178, 134, 0.85) 0%, rgba(0, 120, 125, 0.9) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            color: #fff;
        }
        
        .login-image-overlay h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .login-image-overlay p {
            font-size: 1.1rem;
            opacity: 0.9;
            text-align: center;
            max-width: 400px;
        }
        
        .login-image-overlay .logo-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
        }
        
        .login-image-overlay .logo-icon i {
            font-size: 2.5rem;
        }
        
        /* Right Side - Form */
        .login-form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: #ffffff;
        }
        
        .login-form-wrapper {
            width: 100%;
            max-width: 420px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .login-header .brand-logo {
            width: 100px;
            height: auto;
            margin-bottom: 1.5rem;
        }
        
        .login-header h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1a1d20;
            margin-bottom: 0.5rem;
        }
        
        .login-header p {
            color: #6c757d;
            font-size: 0.95rem;
        }
        
        .form-floating {
            margin-bottom: 1rem;
        }
        
        .form-floating .form-control {
            height: 56px;
            padding: 1rem 1rem;
            font-size: 0.95rem;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            background: #f8f9fa;
            transition: all 0.3s ease;
        }
        
        .form-floating .form-control:focus {
            border-color: #4cb286;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(76, 178, 134, 0.1);
        }
        
        .form-floating label {
            padding: 1rem;
            color: #6c757d;
        }
        
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #4cb286;
        }
        
        .form-check {
            margin: 1.25rem 0;
        }
        
        .form-check-input {
            width: 1.1rem;
            height: 1.1rem;
            margin-top: 0.15rem;
            border: 2px solid #d1d5db;
            border-radius: 4px;
        }
        
        .form-check-input:checked {
            background-color: #4cb286;
            border-color: #4cb286;
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(76, 178, 134, 0.2);
        }
        
        .form-check-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-left: 0.25rem;
        }
        
        .btn-login {
            width: 100%;
            height: 52px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #4cb286 0%, #00787d 100%);
            color: #fff;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(76, 178, 134, 0.35);
            color: #fff;
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e9ecef;
        }
        
        .divider span {
            padding: 0 1rem;
            color: #adb5bd;
            font-size: 0.85rem;
        }
        
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-danger {
            background: #fff5f5;
            color: #c53030;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f1f3f4;
        }
        
        .login-footer p {
            color: #9ca3af;
            font-size: 0.85rem;
            margin: 0;
        }
        
        .login-footer .credentials {
            background: linear-gradient(135deg, rgba(76, 178, 134, 0.08) 0%, rgba(0, 120, 125, 0.08) 100%);
            border-radius: 10px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .login-footer .credentials code {
            background: transparent;
            color: #00787d;
            font-weight: 500;
        }
        
        /* Password Toggle */
        .password-wrapper {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 0.25rem;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #4cb286;
        }
        
        /* Features List */
        .features-list {
            margin-top: 3rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .feature-item .icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .feature-item span {
            font-size: 0.95rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Image -->
        <div class="login-image-side">
            <img src="{{ asset('BMW.jpg') }}" alt="Arrow Car Hire">
            <div class="login-image-overlay">
                <div class="logo-icon">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <h1>Arrow Car Hire</h1>
                <p>Professional car rental management system for your business</p>
                
                <div class="features-list">
                    <div class="feature-item">
                        <div class="icon"><i class="bi bi-speedometer2"></i></div>
                        <span>Real-time Dashboard</span>
                    </div>
                    <div class="feature-item">
                        <div class="icon"><i class="bi bi-people"></i></div>
                        <span>Driver Management</span>
                    </div>
                    <div class="feature-item">
                        <div class="icon"><i class="bi bi-receipt"></i></div>
                        <span>Invoice & Payments</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Form -->
        <div class="login-form-side">
            <div class="login-form-wrapper">
                <div class="login-header">
                    <img src="{{ asset('arrowlogo1.png') }}" alt="Logo" class="brand-logo">
                    <h2>Welcome Back</h2>
                    <p>Sign in to continue to your dashboard</p>
                </div>
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-circle me-2"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    {{ $error }}@if(!$loop->last)<br>@endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    
                    <div class="form-floating">
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               placeholder="name@example.com"
                               required 
                               autofocus>
                        <label for="email">
                            <i class="bi bi-envelope me-2"></i>Email Address
                        </label>
                    </div>
                    
                    <div class="form-floating password-wrapper">
                        <input type="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               name="password" 
                               placeholder="Password"
                               required>
                        <label for="password">
                            <i class="bi bi-lock me-2"></i>Password
                        </label>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            Keep me signed in
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Sign In
                    </button>
                </form>
                
                <div class="login-footer">
                    <p>Need help? Contact your administrator</p>
                    <div class="credentials">
                        <small>Demo: <code>admin@arrowcarhire.com</code> / <code>password</code></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
