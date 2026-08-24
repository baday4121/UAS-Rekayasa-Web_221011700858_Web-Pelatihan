@extends('layouts.app')

@section('content')
<style>
    .btn-back { background-color: #CCBEB1; color: #664930; font-weight: 600; border: none; transition: 0.3s; }
    .btn-back:hover { background-color: #997E67; color: #fff; transform: translateX(-3px); }
    .detail-card { border: 1px solid rgba(204, 190, 177, 0.4); border-radius: 1.5rem; overflow: hidden; }
    .img-detail { width: 100%; height: 100%; min-height: 400px; object-fit: cover; }
    .badge-detail { background-color: #FFDBBB; color: #664930; font-weight: 600; border: 1px solid #CCBEB1; }
    .icon-box { width: 50px; height: 50px; background-color: rgba(204, 190, 177, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
</style>

<div class="row justify-content-center mt-3 mb-5">
    <div class="col-lg-10">
        
        <a href="{{ route('public.pelatihan') }}" class="btn btn-back px-4 py-2 rounded-pill shadow-sm mb-4">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Daftar
        </a>

        <div class="card detail-card shadow-sm bg-white">
            <div class="row g-0 align-items-center">
                <div class="col-md-5">
                    <img src="{{ asset('storage/'.$pelatihan->gambar) }}" class="img-detail" alt="{{ $pelatihan->tema }}">
                </div>
  
                <div class="col-md-7 p-4 p-md-5">
                    <span class="badge badge-detail rounded-pill mb-3 px-3 py-2 shadow-sm">
                        <i class="fa-regular fa-calendar me-1"></i> {{ \Carbon\Carbon::parse($pelatihan->waktu)->format('d F Y') }}
                    </span>
                    
                    <h2 class="fw-bold mb-4" style="color: #664930; line-height: 1.3;">{{ $pelatihan->tema }}</h2>
                    
                    <hr style="border-color: #CCBEB1;" class="mb-4">

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3">
                            <i class="fa-solid fa-chalkboard-user fs-4" style="color: #997E67;"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0 small fw-medium">Mentor Pelatihan</p>
                            <h5 class="fw-bold mb-0" style="color: #664930;">{{ $pelatihan->mentor }}</h5>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3">
                            <i class="fa-solid fa-laptop fs-4" style="color: #997E67;"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0 small fw-medium">Platform / Media</p>
                            <h5 class="fw-bold mb-0" style="color: #664930;">{{ $pelatihan->platform }}</h5>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3">
                            <i class="fa-regular fa-clock fs-4" style="color: #997E67;"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-0 small fw-medium">Waktu Pelaksanaan</p>
                            <h5 class="fw-bold mb-0" style="color: #664930;">{{ \Carbon\Carbon::parse($pelatihan->waktu)->format('H:i') }} WIB</h5>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

    </div>
</div>
@endsection