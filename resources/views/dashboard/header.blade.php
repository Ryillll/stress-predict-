<!-- resources/views/dashboard/header.blade.php -->

<section>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top mb-4">
        <div class="container-lg">
            <!-- Logo / Brand -->
            <a class="navbar-brand" href="">
                <i class="bi bi-graph-up"></i> StressPredict
            </a>

            <!-- Hamburger menu untuk mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">

                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link" href="">Home</a>
                    </li>

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link" href="">Dashboard</a>
                    </li>

                    <!-- Self Assessment -->
                    <li class="nav-item">
                        <a class="nav-link" href="">Self-Assessment</a>
                    </li>

                    <!-- Report -->
                    <li class="nav-item">
                        <a class="nav-link" href="">Report</a>
                    </li>

                    <!-- Login / Logout -->
                    @if(Auth::check())
                    <!-- Jika user sudah login -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li>
                                <a class="dropdown-item" href="">
                                    <i class="bi bi-person-square"></i> Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> Log out
                                </a>
                                <form id="logout-form" action="#" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <!-- Jika user belum login -->
                    <li class="nav-item">
                        <a class="nav-link" href="">Login</a>
                    </li>
                    @endif
                </ul>

            </div>
        </div>
    </nav>
</section>

<!-- Bootstrap Icons & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>