<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NodePilot RMM</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
        }
        [data-bs-theme="light"] {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.4);
            body {
                background: linear-gradient(135deg, #e0eafc, #cfdef3);
            }
        }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            margin: 0;
            padding: 2rem 0;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .auth-wrapper {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            z-index: 10;
        }
        .auth-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
        }
        .form-floating > .form-control {
            background-color: transparent !important;
            border: 1px solid var(--glass-border);
            color: var(--bs-body-color);
        }
        .form-floating > .form-control:focus {
            border-color: var(--bs-info);
            box-shadow: 0 0 0 0.25rem rgba(13, 202, 240, 0.15);
        }
        .form-floating > label {
            color: var(--bs-secondary);
        }
        .btn-google {
            background-color: transparent;
            border: 1px solid var(--glass-border);
            color: var(--bs-body-color);
            transition: all 0.3s ease;
        }
        .btn-google:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        .btn-primary-custom {
            background: linear-gradient(45deg, #0dcaf0, #0d6efd);
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(13, 202, 240, 0.5);
            color: white;
        }
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Brand Header -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info rounded-circle mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-person-plus-fill fs-1"></i>
            </div>
            <h3 class="fw-bold mb-1">Create Account</h3>
            <p class="text-secondary-emphasis fs-7">Join NodePilot RMM Platform</p>
        </div>
        
        <!-- Form Error Alerts -->
        @if ($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger py-2 px-3 mb-4 rounded-3 small" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Register Form -->
        <form action="{{ route('register') }}" method="POST" autocomplete="off">
            @csrf
            
            <!-- Name Input -->
            <div class="form-floating mb-3">
                <input type="text" name="name" id="name" 
                       class="form-control @error('name') is-invalid @enderror" 
                       placeholder="John Doe" 
                       value="{{ old('name') }}" 
                       required autofocus autocomplete="name">
                <label for="name"><i class="bi bi-person me-2"></i>Full Name</label>
            </div>

            <!-- Email Input -->
            <div class="form-floating mb-3">
                <input type="email" name="email" id="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       placeholder="name@example.com" 
                       value="{{ old('email') }}" 
                       required autocomplete="username">
                <label for="email"><i class="bi bi-envelope me-2"></i>Email Address</label>
            </div>

            <!-- Password Input -->
            <div class="form-floating mb-3">
                <input type="password" name="password" id="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Password" 
                       required autocomplete="new-password">
                <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
            </div>

            <!-- Confirm Password Input -->
            <div class="form-floating mb-4">
                <input type="password" name="password_confirmation" id="password_confirmation" 
                       class="form-control" 
                       placeholder="Confirm Password" 
                       required autocomplete="new-password">
                <label for="password_confirmation"><i class="bi bi-shield-lock me-2"></i>Confirm Password</label>
            </div>

            <!-- Register Button -->
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary-custom py-2 fw-bold rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <span>Create Account</span>
                    <i class="bi bi-arrow-right-short fs-5"></i>
                </button>
            </div>

            <!-- OR Divider -->
            <div class="d-flex align-items-center my-3">
                <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
                <span class="px-3 text-secondary small text-uppercase fw-semibold">Or</span>
                <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
            </div>

            <!-- Google Sign Up Button -->
            <div class="d-grid mb-3">
                <a href="/auth/google/redirect" class="btn btn-google py-2 rounded-3 d-flex align-items-center justify-content-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-google text-danger" viewBox="0 0 16 16">
                        <path d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0c2.204 0 4.07.813 5.485 2.128l-2.436 2.436C10.04 3.52 9.176 3 8 3C5.163 3 2.87 5.283 2.87 8s2.293 5 5.13 5c3.293 0 5.47-2.31 5.47-5.58 0-.374-.031-.726-.088-1.066H8V6.55H15.545z"/>
                    </svg>
                    <span class="fw-semibold">Sign Up with Google</span>
                </a>
            </div>
            
            <div class="text-center mt-4 small text-secondary">
                Already have an account? <a href="{{ route('login') }}" class="text-info text-decoration-none">Sign in</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Simple theme persistence logic
    document.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    });
</script>
</body>
</html>
