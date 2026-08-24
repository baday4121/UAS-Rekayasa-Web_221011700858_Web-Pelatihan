@extends('layouts.admin')
@section('content')
<style>
    .table th { background-color: #664930 !important; color: #FFDBBB !important; font-weight: 600; white-space: nowrap; font-size: 0.95rem; letter-spacing: 0.5px; }
    .table td { color: #2d2d2d; font-weight: 500; vertical-align: middle; font-size: 0.95rem; }
    .btn-primary { background-color: #664930; color: #FFDBBB; border: none; transition: 0.3s; font-weight: 500; }
    .btn-primary:hover { background-color: #997E67; color: #fff; }
    .btn-pdf { background-color: #CCBEB1; color: #664930; border: none; font-weight: 600; transition: 0.3s; }
    .btn-pdf:hover { background-color: #997E67; color: #fff; }
    .card-header { background-color: #fff; border-bottom: 2px solid #CCBEB1; }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
    <h5 class="fw-bold mb-0" style="color: #664930;">DATA PELATIHAN ONLINE</h5>
    <div class="text-muted small fw-medium">
        <span>Kelola Data</span> / <span style="color: #997E67;">Daftar Pelatihan</span>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #d4edda; color: #155724;">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-header card-header p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <h6 class="mb-0 fw-bold w-100 text-center text-md-start" style="color: #664930;">
        </h6>
        <div class="d-flex flex-column flex-sm-row gap-2 w-100 justify-content-md-end">
            <a href="{{ route('pelatihan.pdf') }}" class="btn btn-pdf px-4 py-2 shadow-sm text-center rounded-pill">
                <i class="fa-solid fa-file-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('pelatihan.create') }}" class="btn btn-primary px-4 py-2 shadow-sm text-center rounded-pill">
                <i class="fa-solid fa-plus me-1"></i> Tambah Data
            </a>
        </div>
    </div>
    
    <div class="card-body p-3 p-md-4 bg-white">
        <div class="table-responsive">
            <table class="table table-hover table-bordered table datatable w-100">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="12%" class="text-center">Poster</th>
                        <th>Tema Pelatihan</th>
                        <th>Mentor</th>
                        <th>Platform</th>
                        <th>Jadwal</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pelatihans as $index => $p)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">
                            <img src="{{ asset('storage/'.$p->gambar) }}" alt="Img" class="rounded shadow-sm" style="width: 70px; height: 50px; object-fit: cover;">
                        </td>
                        <td class="fw-bold" style="color: #664930;">{{ $p->tema }}</td>
                        <td>{{ $p->mentor }}</td>
                        <td>{{ $p->platform }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->waktu)->format('d M Y, H:i') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('pelatihan.edit', $p->id_pelatihan) }}" class="btn btn-sm text-white shadow-sm rounded-3 px-2" style="background-color: #997E67;">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('pelatihan.destroy', $p->id_pelatihan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm rounded-3 px-2">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection