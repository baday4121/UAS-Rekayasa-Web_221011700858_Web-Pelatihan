@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(rgba(102, 73, 48, 0.8), rgba(102, 73, 48, 0.8)), url('{{ asset('unpam.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    
    main.container {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 80vh;
    }

    .login-card {
        background-color: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 1.5rem;
        border: 1px solid rgba(255, 219, 187, 0.5);
        box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 420px;
        padding: 2.5rem 2rem;
    }
    
    .login-title { color: #664930; font-weight: 700; letter-spacing: 0.5px; }
    
    .form-control:focus {
        border-color: #997E67;
        box-shadow: 0 0 0 0.25rem rgba(153, 126, 103, 0.25);
    }
    .input-group-text { color: #997E67; }
    
    .btn-login {
        background-color: #664930; color: #FFDBBB;
        border: none; padding: 12px; font-weight: 600; transition: all 0.3s ease;
    }
    .btn-login:hover {
        background-color: #997E67; color: #ffffff; transform: translateY(-2px);
    }
    
    .info-box {
        background-color: rgba(255, 219, 187, 0.4);
        color: #664930;
        border: 1px dashed #997E67;
        border-radius: 0.75rem;
        padding: 12px 15px;
        font-size: 0.9rem;
    }
</style>

<div class="login-card mx-auto my-4 my-md-0">
    <div class="text-center mb-4">
        <i class="fa-solid fa-circle-user shadow-sm rounded-circle bg-white" style="font-size: 3.5rem; color: #997E67; padding: 2px;"></i>
        <h4 class="login-title mt-3">Admin Panel</h4>
        <p class="text-muted small">Silakan masuk untuk mengelola data aplikasi</p>
    </div>

    <div class="info-box mb-4 text-center shadow-sm">
        Username: <strong style="user-select: all;">admin</strong><br>
        Password: <strong style="user-select: all;">password</strong>
    </div>

    @if($errors->any()) 
        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center" style="border-radius: 10px; font-size: 0.9rem;">
            <i class="fa-solid fa-triangle-exclamation me-2 fs-5"></i> 
            <div>{{ $errors->first() }}</div>
        </div> 
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label" style="color: #664930; font-weight: 600;">Username</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-user"></i></span>
                <input type="text" name="username" class="form-control border-start-0 ps-0 bg-white" required placeholder="Masukkan username">
            </div>
        </div>
        
        <div class="mb-4">
            <label class="form-label" style="color: #664930; font-weight: 600;">Password</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" class="form-control border-start-0 ps-0 bg-white" required placeholder="Masukkan password">
            </div>
        </div>
        
        <button type="submit" class="btn btn-login w-100 rounded-pill shadow">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Login Sekarang
        </button>
        
        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none fw-medium" style="color: #997E67; font-size: 0.9rem;">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </form>
</div>
@endsection