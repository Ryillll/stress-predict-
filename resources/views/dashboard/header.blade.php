<!-- resources/views/dashboard/header.blade.php -->

<section>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top mb-4"
        style="background: linear-gradient(135deg, #28a745 0%, #1d7d34 100%) !important; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <div class="container-lg">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
                <i class="bi bi-graph-up me-2" style="font-size: 1.4rem; color: white;"></i>
                <span class="d-none d-sm-inline text-white">StressPredict</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-2 text-white" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-2 text-white" href="{{ route('dataset.index') }}">Self-Assessment</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-2 text-white" href="{{ route('report.index') }}">Report</a>
                    </li>

                    @if(Auth::check())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center px-3 py-2 rounded-2 text-white"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2 shadow">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person-square me-2 text-success"></i> Profile</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i> Log out
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 rounded-2 text-white" href="{{ route('login') }}">Login</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
</section>