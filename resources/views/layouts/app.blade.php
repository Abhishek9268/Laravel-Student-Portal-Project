<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Management System')</title>
    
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
            --text-muted: #6c757d;
            --border-color: #dee2e6;
            --sidebar-bg: #1e293b;
            --sidebar-text: #cbd5e1;
            --sidebar-active-bg: #3b82f6;
            --sidebar-active-text: #ffffff;
            --header-bg: #ffffff;
            --primary-accent: #3b82f6;
            --shadow-sm: 0 .125rem .25rem rgba(0,0,0,.075);
            --shadow-md: 0 .5rem 1rem rgba(0,0,0,.05);
        }

        [data-bs-theme="dark"] {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --text-color: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active-bg: #3b82f6;
            --sidebar-active-text: #ffffff;
            --header-bg: #1e293b;
            --primary-accent: #3b82f6;
            --shadow-sm: 0 .125rem .25rem rgba(0,0,0,.15);
            --shadow-md: 0 .5rem 1rem rgba(0,0,0,.15);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Layout Structure */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            flex-grow: 1;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            transition: all 0.3s;
            z-index: 1000;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        #sidebar .components {
            padding: 15px 0;
            list-style: none;
            margin-bottom: 0;
            flex-grow: 1;
        }

        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            color: var(--sidebar-text);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }

        #sidebar ul li a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary-accent);
        }

        #sidebar ul li.active a {
            color: var(--sidebar-active-text);
            background: var(--sidebar-active-bg);
            border-left-color: var(--sidebar-active-bg);
            font-weight: 500;
        }

        #sidebar .sidebar-footer {
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.1);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Content Area Styling */
        #content {
            width: 100%;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Top Navbar Header */
        .top-navbar {
            background-color: var(--header-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 15px 25px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .main-container {
            padding: 30px;
            flex-grow: 1;
        }

        /* Card Customization */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: transform 0.2s, box-shadow 0.2s, background-color 0.3s;
            margin-bottom: 24px;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background-color: rgba(0, 0, 0, 0.02);
            border-bottom: 1px solid var(--border-color);
            font-weight: 600;
            padding: 16px 20px;
        }

        .card-body {
            padding: 20px;
        }

        /* Input Controls */
        .form-control, .form-select {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--card-bg);
            color: var(--text-color);
            border-color: var(--primary-accent);
            box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.15);
        }

        /* Table custom styling */
        .table {
            color: var(--text-color);
            border-color: var(--border-color);
        }

        .table th {
            background-color: rgba(0, 0, 0, 0.02);
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
        }

        /* Custom buttons */
        .btn-primary {
            background-color: var(--primary-accent);
            border-color: var(--primary-accent);
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .btn-outline-secondary {
            border-color: var(--border-color);
            color: var(--text-color);
        }

        .btn-outline-secondary:hover {
            background-color: rgba(0,0,0,0.05);
            color: var(--text-color);
        }

        /* Pagination custom design */
        .pagination .page-link {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-accent);
            border-color: var(--primary-accent);
            color: #ffffff;
        }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            background: none;
            border: none;
            color: var(--text-color);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
        }

        .theme-toggle-btn:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -260px;
                position: fixed;
                height: 100vh;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #sidebarCollapse span {
                display: none;
            }
        }

        /* Profile image avatar helper */
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-accent);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            overflow: hidden;
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-lg {
            width: 120px;
            height: 120px;
            font-size: 3rem;
            border: 4px solid var(--border-color);
            box-shadow: var(--shadow-sm);
        }
    </style>
</head>
<body>

    <div id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="mb-0 text-white"><i class="fa-solid fa-graduation-cap me-2 text-primary"></i>EduManage</h4>
            </div>

            <ul class="components">
                <li class="{{ Request::routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fa-solid fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li class="{{ Request::routeIs('students.index') || Request::routeIs('students.edit') ? 'active' : '' }}">
                    <a href="{{ route('students.index') }}">
                        <i class="fa-solid fa-users"></i> Students List
                    </a>
                </li>
                <li class="{{ Request::routeIs('students.create') ? 'active' : '' }}">
                    <a href="{{ route('students.create') }}">
                        <i class="fa-solid fa-user-plus"></i> Add Student
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer text-center">
                <small class="d-block text-muted">Signed in as:</small>
                <span class="d-block text-truncate text-white font-weight-medium" style="max-width: 220px;" title="{{ Auth::user()->name }}">
                    {{ Auth::user()->name }}
                </span>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content">
            
            <!-- Top Navbar Header -->
            <header class="top-navbar">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary d-md-none">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div class="d-none d-md-block">
                    <h5 class="mb-0 font-weight-semibold">Student Management System</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle Switch -->
                    <button class="theme-toggle-btn" id="theme-toggle" title="Toggle Theme">
                        <i class="fa-solid fa-moon" id="theme-icon"></i>
                    </button>

                    <!-- User Account Dropdown -->
                    <div class="dropdown">
                        <a class="d-flex align-items-center gap-2 text-decoration-none text-reset dropdown-toggle" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="avatar-circle">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="d-none d-lg-inline">{{ Auth::user()->name }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userDropdown" style="background-color: var(--card-bg); border: 1px solid var(--border-color);">
                            <li><h6 class="dropdown-header text-muted">Manage Account</h6></li>
                            <li><hr class="dropdown-divider" style="border-top: 1px solid var(--border-color);"></li>
                            <li>
                                <a class="dropdown-item text-danger d-flex align-items-center gap-2" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <!-- Main Layout Content -->
            <main class="main-container">
                <!-- Session Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-left: 4px solid #10b981 !important;">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-left: 4px solid #ef4444 !important;">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle with Popper JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom theme toggle & sidebar toggle JS script -->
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

        // Sidebar Toggle for Mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarCollapseBtn = document.getElementById('sidebarCollapse');

        if (sidebarCollapseBtn) {
            sidebarCollapseBtn.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
    </script>
    
    @yield('scripts')
</body>
</html>
