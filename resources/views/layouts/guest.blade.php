<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SERKOM')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }
        .auth-card {
            width: 100%;
            max-width: 440px;
            border: 1px solid #eef0f4;
            border-radius: 14px;
            box-shadow: 0 15px 45px rgba(20, 20, 43, .12);
        }
        .auth-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="card auth-card p-4 m-3">
        <div class="card-body">
            <div class="text-center mb-4">
                <div class="auth-brand"><i class="bi bi-shield-lock"></i> SERKOM</div>
                <p class="text-muted mb-0">Sistem Login &amp; Registrasi</p>
            </div>
            @yield('content')
        </div>
    </div>
</body>
</html>
