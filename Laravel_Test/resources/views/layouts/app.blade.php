<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management & Online Blood Donation System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background:#fafafa; font-family: "Segoe UI", sans-serif; }

        .top-bar {
            background:#ffffff;
            border-bottom:3px solid #c40000;
            padding:18px 0;
            position:relative;
        }

        .logo-text {
            font-size:24px;
            font-weight:800;
            color:#c40000;
        }

        .sub-text {
            font-size:13px;
            color:#555;
        }

        .menu-bar {
            background:#c40000;
            padding:10px 0;
        }

        .menu-bar a {
            color:#fff;
            font-weight:500;
            margin:0 14px;
            text-decoration:none;
            transition:0.3s;
        }

        .menu-bar a:hover {
            color:#ffecec;
            transform:scale(1.1);
        }

        .login-buttons {
            position:absolute;
            right:20px;
            top:50%;
            transform:translateY(-50%);
            display:flex;
            gap:8px;
        }

        .btn-login-custom {
            background:#fff!important;
            color:#c40000!important;
            border:2px solid #c40000;
            padding:7px 14px;
            border-radius:20px;
            font-weight:600;
            transition:0.2s ease-in-out;
        }

        .btn-login-custom:hover {
            background:#c40000!important;
            color:#fff!important;
        }

        .footer {
            background:#c40000;
            color:#fff;
            padding:15px 0;
            margin-top:40px;
            text-align:center;
            font-size:14px;
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- HEADER --}}
    <div class="top-bar text-center">

        <div class="logo-text">Hospital Management & Online Blood Donation System</div>
        <div class="sub-text">Donate Blood • Save Lives • Create Hope</div>

        {{-- Login Buttons --}}
        <div class="login-buttons">

            {{-- Admin Login --}}
            <a href="{{ url('/admin/login') }}" class="btn-login-custom">
                <i class="fa-solid fa-user-shield"></i> Admin Login
            </a>

            {{-- User/Donor Login or Logout --}}
            @if(auth()->check())
                <a href="{{ url('/logout') }}" class="btn-login-custom">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            @else
                <a href="{{ url('/login') }}" class="btn-login-custom">
                    <i class="fa-solid fa-user"></i> User Login
                </a>
            @endif
        </div>

    </div>

    {{-- NAV --}}
    <div class="menu-bar text-center">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/register-donor') }}">Become a Donor</a>
        <a href="{{ url('/search-donor') }}">Search Donor</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/contact') }}">Contact</a>
    </div>

    {{-- CONTENT --}}
    <div class="container mt-4 mb-5">
        @yield('content')
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        © {{ date('Y') }} Hospital Management & Online Blood Donation System — All Rights Reserved.
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.querySelectorAll('.btn-login-custom').forEach(btn => {
            btn.addEventListener('mouseover', () => btn.style.transform = "scale(1.08)");
            btn.addEventListener('mouseout', () => btn.style.transform = "scale(1)");
        });
    </script>

    @stack('scripts')
</body>
</html>
