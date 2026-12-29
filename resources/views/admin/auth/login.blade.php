<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Tibet Trekking Tour</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #111827;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 410px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
        }
        .brand-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
        }
        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }
        .brand-title {
            font-weight: 700;
            font-size: 17px;
            color: #111827;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 21px;
            font-weight: 700;
        }
        .subtitle {
            margin: 0 0 22px;
            font-size: 13.5px;
            color: #6b7280;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        input[type="email"],
        input[type="password"],
        input[type="text"].tt-pass-input {
            width: 100%;
            height: 40px;
            padding: 0 38px 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            color: #111827;
            background: #ffffff;
            outline: none;
        }
        .tt-password-wrap {
            position: relative;
        }
        .tt-password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #6b7280;
            cursor: pointer;
            padding: 4px;
            font-size: 14px;
        }
        .tt-password-toggle:hover {
            color: #111827;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 13px;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: #4b5563;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            margin: 0;
            font-weight: 500;
        }
        .submit-btn {
            width: 100%;
            height: 42px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .submit-btn:hover {
            background: #1d4ed8;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
        }
        .back-link:hover {
            color: #111827;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-row">
            <img src="{{ asset('logo.png') }}" alt="Tibet Trekking Tour" style="height: 42px; width: auto; object-fit: contain; display: block;">
            <span class="brand-title">Tibet Trekking</span>
        </div>

        <h1>Sign in to Dashboard</h1>
        <p class="subtitle">Enter your administrator email and password to continue.</p>

        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@mail.com" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="tt-password-wrap">
                    <input type="password" id="password" name="password" class="tt-pass-input" placeholder="••••••••" required>
                    <button type="button" class="tt-password-toggle" id="loginPassToggle" aria-label="Toggle password visibility"><i class="fa fa-eye"></i></button>
                </div>
            </div>

            <div class="remember-row">
                <label class="remember-label">
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>

            <button type="submit" class="submit-btn">Sign In</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">&larr; Back to Tibet Trekking Tour</a>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('loginPassToggle');
            var input = document.getElementById('password');
            if (btn && input) {
                btn.addEventListener('click', function () {
                    var isPass = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPass ? 'text' : 'password');
                    var icon = btn.querySelector('i');
                    if (icon) icon.className = isPass ? 'fa fa-eye-slash' : 'fa fa-eye';
                });
            }
        })();
    </script>
</body>
</html>
