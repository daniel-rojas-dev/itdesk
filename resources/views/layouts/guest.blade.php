<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sign In') — IT Desk Manager</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --itd-graphite: #09090b;
            --itd-graphite-soft: #141417;
            --itd-border: #27272a;
            --itd-red: #FF2D20;
            --itd-red-hover: #e02418;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--itd-graphite);
            background-image: radial-gradient(circle at top right, rgba(255, 45, 32, 0.14), transparent 42%);
            color: #e4e4e7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .itd-auth-card {
            background-color: var(--itd-graphite-soft);
            border: 1px solid var(--itd-border);
            border-radius: 1rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .itd-auth-input {
            background-color: var(--itd-graphite);
            border: 1px solid var(--itd-border);
            color: #fff;
        }

        .itd-auth-input:focus {
            background-color: var(--itd-graphite);
            border-color: var(--itd-red);
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(255, 45, 32, 0.2);
        }

        .btn-itd-primary {
            background-color: var(--itd-red);
            border-color: var(--itd-red);
            color: #fff;
            font-weight: 600;
        }

        .btn-itd-primary:hover {
            background-color: var(--itd-red-hover);
            border-color: var(--itd-red-hover);
            color: #fff;
        }
    </style>
</head>
<body>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>