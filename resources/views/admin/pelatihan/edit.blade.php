@extends('layouts.admin')
@section('content')
<style>
    .form-label { color: #664930; font-weight: 700; font-size: 0.95rem; }
    .form-control { border: 1px solid #CCBEB1; padding: 0.75rem 1rem; color: #2d2d2d; font-weight: 500; }
    .form-control:focus { border-color: #997E67; box-shadow: 0 0 0 0.25rem rgba(153, 126, 103, 0.25); background-color: #fff; }
    .btn-primary { background-color: #664930; color: #FFDBBB; transition: 0.3s; font-weight: 600; }
    .btn-primary:hover { background-color: #997E67; color: #fff; transform: translateY(-2px); }
    .btn-secondary { background-color: #CCBEB1; color: #664930; font-weight: 600; transition: 0.3s; border: none; }
    .btn-secondary:hover { background-color: #997E67; color: #fff; }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <h5 class="fw-bold mb-0" style="color: #664930;">EDIT DATA PELATIHAN</h5>
    <div class="text-muted small fw-medium">
        <span>Kelola Data</span> / <span style="color: #997E67;">Edit</span>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger shadow-sm border-0 rounded-3 d-flex align-items-center">
        <i class="fa-solid fa-triangle-exclamation fs-4 me-3"></i>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-4 p-md-5 bg-white rounded-4">
        <form action="{{ route('pelatihan.update', $pelatihan->id_pelatihan) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">Tema Pelatihan</label>
                    <input type="text" name="tema" class="form-control bg-light" value="{{ $pelatihan->tema }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Mentor</label>
                    <input type="text" name="mentor" class="form-control bg-light" value="{{ $pelatihan->mentor }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Platform</label>
                    <input type="text" name="platform" class="form-control bg-light" value="{{ $pelatihan->platform }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Waktu Pelaksanaan</label>
                    <input type="datetime-local" name="waktu" class="form-control bg-light" value="{{ \Carbon\Carbon::parse($pelatihan->waktu)->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Ubah Gambar Poster</label>
                    <input type="file" name="gambar" class="form-control bg-light" accept="image/*">
                    <div class="mt-3 p-3 bg-light rounded-3 d-inline-block border">
                        <span class="d-block text-muted small mb-2 fw-medium">Poster Tersimpan:</span>
                        <img src="{{ asset('storage/'.$pelatihan->gambar) }}" width="150" class="rounded shadow-sm">
                    </div>
                </div>
            </div>
            
            <hr class="mt-5 mb-4" style="border-color: #CCBEB1;">
            
            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-end">
                <a href="{{ route('pelatihan.index') }}" class="btn btn-secondary px-4 py-2 rounded-pill shadow-sm text-center">Batal</a>
                <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm text-center">
                    <i class="fa-solid fa-save me-2"></i>Update Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection