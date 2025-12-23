<!-- resources/views/layouts/sidebar.blade.php -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<nav class="sidebar d-flex flex-column bg-primary vh-100 p-3">
    <h4 class="text-white mb-4">StressPredict</h4>

    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a class="nav-link text-white bg-indigo-600 px-3 py-2 rounded" href="/dashboard">
                <i class="bi bi-bar-chart-fill me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white px-3 py-2 rounded" href="/dataset">
                <i class="bi bi-pencil-square me-2"></i> Self Assessment
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white px-3 py-2 rounded" href="/dataset/import">
                <i class="bi bi-folder-fill me-2"></i> Import Data
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link text-white px-3 py-2 rounded" href="/report">
                <i class="bi bi-file-earmark-text-fill me-2"></i> Report
            </a>
        </li>
    </ul>

    <div class="mt-auto pt-4 border-top">
        @auth
        <div class="text-white mb-2"><i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}</div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
        @else
        <a href="/login" class="btn btn-success w-100">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
        @endauth
    </div>
</nav>