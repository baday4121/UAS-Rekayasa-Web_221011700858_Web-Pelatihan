<style>
    .navbar { background-color: #664930; }
    .navbar .nav-link { color: #CCBEB1; transition: color 0.3s ease; }
    .navbar .nav-link:hover, 
    .navbar .nav-link.active { color: #FFDBBB; font-weight: 600; }
    .navbar-toggler { border-color: rgba(255, 219, 187, 0.5); }
    .navbar-toggler-icon { 
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='%23FFDBBB' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E"); 
    }
    .btn-login {
        background-color: #997E67; color: #FFDBBB; border: none; transition: all 0.3s ease;
    }
    .btn-login:hover {
        background-color: #CCBEB1; color: #664930; transform: translateY(-1px);
    }
</style>

<nav class="navbar navbar-expand-lg navbar shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('logo.png') }}" alt="Logo UNPAM" height="40" class="me-2 drop-shadow">
            <span class="fw-bold" style="color: #FFDBBB; letter-spacing: 1px;">WEB PELATIHAN</span>
        </a>
        
        <button class="navbar-toggler navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('public.pelatihan') ? 'active' : '' }}" href="{{ route('public.pelatihan') }}">Pelatihan Online</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                </li>
            </ul>
            
            <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0 pb-2 pb-lg-0">
                @auth
                <li class="nav-item dropdown w-100 text-center text-lg-start">
                    <a class="nav-link dropdown-toggle d-flex align-items-center justify-content-center justify-content-lg-start px-0" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #FFDBBB;">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=FFDBBB&color=664930&size=32" class="rounded-circle me-2 shadow-sm" alt="Avatar">
                        <span class="fw-medium">Admin</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3 text-center text-lg-start" aria-labelledby="navbarDropdown">
                        <li>
                            <a class="dropdown-item py-2 fw-medium" href="{{ route('admin.dashboard') }}" style="color: #664930;">
                                <i class="fa-solid fa-gauge me-2"></i> Dashboard Admin
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item py-2 text-danger fw-medium" type="submit">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item w-100 text-center text-lg-start">
                    <a class="btn btn-login btn-sm px-4 py-2 rounded-pill shadow-sm w-100" href="{{ route('login') }}">
                        <i class="fa-solid fa-right-to-bracket me-2"></i> Login Admin
                    </a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>