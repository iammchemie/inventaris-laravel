<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #175446 0%, #1f6f5c 55%, #2d8a72 100%);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .login-card {
            max-width: 420px;
            width: 100%;
            border: 0;
            border-radius: 1rem;
        }
        .brand-icon {
            width: 56px;
            height: 56px;
            border-radius: .9rem;
            background: #e3f2ed;
            color: #1f6f5c;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
        }
        .btn-primary {
            background-color: #1f6f5c;
            border-color: #1f6f5c;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #175446;
            border-color: #175446;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    @yield('content')
</body>
</html>
