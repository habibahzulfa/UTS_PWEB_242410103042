<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fanmade Merch Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #da68a7, #a5b4fc);
            min-height: 100vh;
            background-attachment: fixed;
            color: #232323;
        }

        .navbar {
            background-color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: #da68a7 !important;
            font-weight: 700;
        }

        .nav-link {
            color: #232323 !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link.active,
        .nav-link:hover {
            color: #da68a7 !important;
        }

        .btn-primary {
            background-color: #da68a7;
            border-color: #da68a7;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #bf9ffa;
            border-color: #bf9ffa;
        }

        footer {
            background-color: #ffffffcc;
        }

        main {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    @if (!Request::is('/'))
        <x-navbar />
    @endif

    @if (Request::is('/'))
        <main class="flex-grow-1 p-0 m-0">
            @yield('content')
        </main>
    @else
        <main class="flex-grow-1 container py-4">
            @yield('content')
        </main>
    @endif

    @if (!Request::is('/'))
        <x-footer />
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
