<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'StressPredict' }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f5f7fa;
        }

        /* Sidebar styling */
        .sidebar {
            width: 220px;
            background-color: #4f46e5;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
        }

        .sidebar .nav-link {
            color: #ffffff;
            margin-bottom: 5px;
            border-radius: 6px;
        }

        .sidebar .nav-link:hover {
            background-color: #6366f1;
            text-decoration: none;
        }

        main {
            margin-left: 220px;
            padding: 20px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #4f46e5, #3b82f6);
            color: white;
            border-radius: 16px;
            padding: 30px;
        }
    </style>
</head>

<body>

    {{-- Include Sidebar --}}
    @include('layouts.sidebar')

    {{-- Konten utama --}}
    <main>
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>