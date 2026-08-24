@extends('layouts.app')

@section('content')
<style>
    .header-pelatihan {
        background-color: #664930;
        border-radius: 1rem;
        padding: 2.5rem 2rem;
        position: relative;
        overflow: hidden;
    }
    .header-pelatihan::after {
        content: ''; position: absolute; top: -50%; right: -10%; width: 300px; height: 300px;
        background-color: rgba(204, 190, 177, 0.15); border-radius: 50%;
    }
    .search-input {
        border: 2px solid #CCBEB1;
        color: #664930;
        border-radius: 50px 0 0 50px !important;
        padding-left: 20px;
    }
    .search-input:focus { border-color: #997E67; box-shadow: none; }
    .btn-search {
        background-color: #997E67; color: #FFDBBB;
        border-radius: 0 50px 50px 0 !important;
        padding: 0 25px; transition: all 0.3s ease; border: 2px solid #997E67;
    }
    .btn-search:hover { background-color: #CCBEB1; color: #664930; border-color: #CCBEB1; }
    
    .card {
        border: 1px solid rgba(204, 190, 177, 0.4); border-radius: 1rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden;
    }
    .card:hover {
        transform: translateY(-5px); box-shadow: 0 10px 25px rgba(102, 73, 48, 0.15);
        border-color: #997E67;
    }
    .card-title { color: #664930; font-weight: 700; line-height: 1.4; }
    .badge { background-color: #FFDBBB; color: #664930; border: 1px solid #CCBEB1; }
    .icon { color: #997E67; width: 22px; text-align: center; }
</style>

<div class="header-pelatihan shadow-sm mb-5 mt-3">
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-lg-6 mb-4 mb-lg-0 text-center text-lg-start">
            <h2 class="fw-bold mb-2" style="color: #FFDBBB;">Jelajahi Pelatihan</h2>
        </div>
        <div class="col-lg-6">
            <!-- Form Pencarian -->
            <form action="{{ route('public.pelatihan') }}" method="GET">
                <div class="input-group input-group-lg shadow-sm rounded-pill bg-white">
                    <input type="text" name="search" class="form-control search-input bg-transparent" placeholder="Cari tema atau mentor..." value="{{ request('search') }}">
                    <button class="btn btn-search fw-medium" type="submit">
                        <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if(request('search'))
<div class="mb-4 text-center text-md-start">
    <span class="text-muted">Hasil pencarian untuk: <strong>"{{ request('search') }}"</strong></span>
    <a href="{{ route('public.pelatihan') }}" class="ms-2 text-decoration-none fw-bold" style="color: #997E67;">(Reset)</a>
</div>
@endif

<div class="row g-4">
    @forelse($pelatihans as $p)
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('public.pelatihan.show', $p->id_pelatihan) }}" class="text-decoration-none text-dark">
            <div class="card bg-white card h-100">
                <div class="position-relative">
                    <img src="{{ asset('storage/'.$p->gambar) }}" class="card-img-top" alt="{{ $p->tema }}" style="height: 220px; object-fit: cover;">
                    <div class="position-absolute top-0 end-0 m-3">
                        <span class="badge badge shadow-sm px-3 py-2 rounded-pill">
                            <i class="fa-regular fa-clock me-1"></i> {{ \Carbon\Carbon::parse($p->waktu)->format('d M Y') }}
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">{{ $p->tema }}</h5>
                    
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-chalkboard-user icon me-2"></i> 
                        <span class="text-muted me-1">Mentor:</span> 
                        <span class="fw-medium text-dark">{{ $p->mentor }}</span>
                    </div>
                    
                    <div class="d-flex align-items-center mb-2">
                        <i class="fa-solid fa-laptop icon me-2"></i> 
                        <span class="text-muted me-1">Platform:</span> 
                        <span class="fw-medium text-dark">{{ $p->platform }}</span>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <i class="fa-regular fa-calendar-check icon me-2"></i> 
                        <span class="text-muted me-1">Jam:</span> 
                        <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($p->waktu)->format('H:i') }} WIB</span>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="col-12 text-center py-5 mt-3">
        <div class="p-5 rounded-4 border-dashed" style="border: 2px dashed #CCBEB1; background-color: rgba(255, 219, 187, 0.2);">
            <i class="fa-solid fa-folder-open mb-3" style="font-size: 4rem; color: #CCBEB1;"></i>
            <h4 class="fw-bold" style="color: #664930;">Data Tidak Ditemukan</h4>
            <p class="text-muted mb-4">Belum ada pelatihan yang tersedia atau kata kunci pencarian tidak cocok.</p>
            @if(request('search'))
                <a href="{{ route('public.pelatihan') }}" class="btn px-4 py-2 rounded-pill shadow-sm" style="background-color: #CCBEB1; color: #664930; font-weight: 500;">
                    Tampilkan Semua Pelatihan
                </a>
            @endif
        </div>
    </div>
    @endforelse
</div>
@endsection