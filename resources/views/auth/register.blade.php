<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Student Management System</title>
    
    <!-- Google Fonts: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        :root {
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-color: #333333;
            --border-color: #dee2e6;
            --primary-accent: #3b82f6;
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }

        [data-bs-theme="dark"] {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --text-color: #f8fafc;
            --border-color: #334155;
            --primary-accent: #3b82f6;
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.3), 0 4px 6px -2px rgba(0,0,0,0.2);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .auth-card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            width: 100%;
            max-width: 440px;
            padding: 40px;
            transition: background-color 0.3s ease;
        }

        .brand-logo {
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary-accent);
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-control {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            border-radius: 8px;
            padding: 10px 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            background-color: var(--card-bg);
            color: var(--text-color);
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        }

        .btn-primary {
            background-color: var(--primary-accent);
            border-color: var(--primary-accent);
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .theme-toggler {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            color: var(--text-color);
            font-size: 1.25rem;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            transition: all 0.2s;
        }
    </style>
</head>
<body>

    <!-- Theme Toggle Switch -->
    <button class="theme-toggler" id="theme-toggle" title="Toggle Theme">
        <i class="fa-solid fa-moon" id="theme-icon"></i>
    </button>

    <div class="auth-card">
        <div class="brand-logo">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>EduManage</span>
        </div>

        <h4 class="text-center mb-4 font-weight-bold">Create Account</h4>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label font-weight-medium">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-color);">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label font-weight-medium">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-color);">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label font-weight-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-color);">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="password-confirm" class="form-label font-weight-medium">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="background-color: var(--bg-color); border: 1px solid var(--border-color); color: var(--text-color);">
                        <i class="fa-solid fa-lock-open"></i>
                    </span>
                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mb-3">
                Register
            </button>

            <div class="text-center">
                <span class="text-muted" style="font-size: 0.9rem;">Already have an account? </span>
                <a href="{{ route('login') }}" class="text-decoration-none font-weight-semibold" style="color: var(--primary-accent); font-size: 0.9rem;">Login here</a>
            </div>
        </form>
    </div>

    <script>
        // Theme switching logic
        const themeToggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');
        const currentTheme = localStorage.getItem('theme') || 'light';

        // Set initial theme
        document.documentElement.setAttribute('data-bs-theme', currentTheme);
        updateThemeIcon(currentTheme);

        themeToggleBtn.addEventListener('click', () => {
            const activeTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = activeTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });

        function updateThemeIcon(theme) {
            if (theme === 'dark') {
                themeIcon.className = 'fa-solid fa-sun text-warning';
            } else {
                themeIcon.className = 'fa-solid fa-moon';
            }
        }
    </script>
</body>
</html>
