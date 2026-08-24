@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="text-uppercase fw-bold mb-0" style="color: #664930;">DASHBOARD</h5>
    <div class="text-muted small fw-medium">
        <span>Home</span> / <span style="color: #997E67;">Dashboard</span>
    </div>
</div>

<div class="row mt-4 g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #ffffff;">
            <div class="card-body p-4 p-md-5 d-flex align-items-center">
                <div>
                    <h3 class="mb-3 fw-bold" style="color: #664930;">Selamat Datang, Admin!</h3>
                    <p class="text-muted" style="line-height: 1.8; font-size: 1.05rem;">
                        Anda berada di panel pengelolaan aplikasi <strong style="color: #997E67;">Web Pelatihan</strong>. 
                        Pantau dan kelola seluruh entri <em>Data Pelatihan Online</em> Anda dengan mudah.
                    </p>
                    <a href="{{ route('pelatihan.index') }}" class="btn px-4 py-2 mt-3 rounded-pill shadow-sm" style="background-color: #664930; color: #FFDBBB; font-weight: 500; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#997E67'; this.style.color='#ffffff';" onmouseout="this.style.backgroundColor='#664930'; this.style.color='#FFDBBB';">
                        <i class="fa-solid fa-folder-open me-2"></i> Kelola Data Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden" style="background: linear-gradient(135deg, #997E67, #664930);">
            
            <div class="position-absolute" style="width: 150px; height: 150px; background: rgba(255, 219, 187, 0.08); border-radius: 50%; top: -30px; right: -30px;"></div>
            <div class="position-absolute" style="width: 80px; height: 80px; background: rgba(255, 219, 187, 0.1); border-radius: 50%; bottom: 20px; right: 80px;"></div>
            
            <div class="card-body p-4 p-md-5 text-white d-flex flex-column justify-content-center position-relative" style="z-index: 1;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0 fw-bold" style="color: #FFDBBB; letter-spacing: 0.5px;">TOTAL PELATIHAN</h6>
                    <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 45px; height: 45px; background-color: rgba(255, 255, 255, 0.15);">
                        <i class="fa-solid fa-chalkboard-user fs-5 text-white"></i>
                    </div>
                </div>
                
                <h1 class="display-3 fw-bold mb-1" style="color: #ffffff;">
                    {{ \App\Models\PelatihanOnline::count() }}
                </h1>
                
                <span class="fw-medium mt-2" style="color: #CCBEB1; font-size: 0.95rem;">
                    <i class="fa-solid fa-chart-line me-1"></i> Data Tersedia di Sistem
                </span>
            </div>
        </div>
    </div>
</div>
@endsection