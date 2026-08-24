@extends('layouts.app')

@section('content')
<style>
    .hero-section {
        background-color: #FFDBBB;
        border-radius: 1.5rem;
        overflow: hidden;
    }
    .text-primary { color: #664930 !important; }
    .text-secondary { color: #997E67 !important; }
    .btn-primary {
        background-color: #664930;
        color: #FFDBBB;
        border: none;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background-color: #997E67;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(102, 73, 48, 0.3);
    }
    
    .ornament-circle {
        width: 280px; height: 280px;
        background-color: #CCBEB1;
        top: 0; right: 0;
    }
    .ornament-square {
        width: 220px; height: 220px;
        background-color: #997E67;
        bottom: 0; left: 0;
        display: flex; align-items: center; justify-content: center;
        backdrop-filter: blur(10px);
    }
</style>

<div class="row align-items-center hero-section shadow-sm border-0 mt-3 p-4 p-md-5 mx-1 mx-md-0">
    <div class="col-lg-7 text-center text-lg-start mb-5 mb-lg-0 mt-3 mt-lg-0">
        <span class="badge rounded-pill mb-3 px-3 py-2 shadow-sm" style="background-color: #CCBEB1; color: #664930; font-size: 0.85rem;">
            <i class="fa-solid fa-graduation-cap me-1"></i> Sistem Informasi S-1
        </span>
        <h1 class="display-5 fw-bold text-primary mb-3" style="line-height: 1.2;">
            Tingkatkan Kompetensi Anda Bersama Kami
        </h1>
        <p class="fs-5 text-secondary mb-4" style="line-height: 1.7;">
            Platform pengelolaan dan pusat informasi program pelatihan online.
        </p>
        <div class="d-grid d-sm-flex justify-content-center justify-content-lg-start gap-3">
            <a href="{{ route('public.pelatihan') }}" class="btn btn-primary btn-lg px-4 py-3 rounded-pill fw-medium">
                <i class="fa-solid fa-magnifying-glass me-2"></i> Jelajahi Pelatihan
            </a>
        </div>
    </div>
    
    <div class="col-lg-5 text-center d-none d-lg-block pb-3">
        <div class="position-relative mx-auto" style="width: 320px; height: 320px;">
            <div class="position-absolute rounded-circle shadow ornament-circle"></div>
            <div class="position-absolute rounded-4 shadow-lg ornament-square">
                <i class="fa-solid fa-laptop-code" style="font-size: 6rem; color: #FFDBBB;"></i>
            </div>
        </div>
    </div>
</div>
@endsection