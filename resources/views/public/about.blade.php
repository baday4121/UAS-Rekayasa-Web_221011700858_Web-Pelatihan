@extends('layouts.app')

@section('content')
<style>
    .profile-card {
        background-color: #ffffff;
        border: 1px solid rgba(204, 190, 177, 0.4);
        border-radius: 1.25rem;
    }
    .profile-img-container {
        width: 150px;
        height: 150px;
        margin: 0 auto;
        padding: 6px;
        background: linear-gradient(135deg, #997E67, #FFDBBB);
        border-radius: 50%;
    }
    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #ffffff;
    }
    .section-title {
        color: #664930;
        font-weight: 700;
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .section-title i {
        color: #997E67;
        margin-right: 12px;
    }

    .timeline {
        position: relative;
        padding-left: 28px;
        border-left: 2px solid #CCBEB1;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
    }
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    .timeline-dot {
        position: absolute;
        left: -35px;
        top: 4px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #664930;
        border: 3px solid #FFDBBB;
    }
    .timeline-date {
        font-size: 0.82rem;
        background-color: #FFDBBB;
        color: #664930;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        display: inline-block;
        margin-bottom: 6px;
    }
    .list li {
        margin-bottom: 6px;
        color: #555555;
        line-height: 1.6;
    }
</style>

<div class="row justify-content-center mt-2 mb-5">
    <div class="col-lg-9">

        <div class="card profile-card shadow-sm mb-4 p-4 p-md-5 text-center">
            <div class="profile-img-container shadow-sm mb-3">
                <img src="{{ asset('arigunawan.jfif') }}" alt="Ari Gunawan" class="profile-img">
            </div>
            
            <h2 class="fw-bold mb-1" style="color: #664930;">Ari Gunawan</h2>
            <p class="fw-medium mb-3" style="color: #997E67;">NIM: 221011700858 &bull; Sistem Informasi S-1</p>
            
            <hr class="w-25 mx-auto mb-4" style="border-color: #CCBEB1;">
            
            <p class="text-muted mx-auto col-md-10 fs-6" style="line-height: 1.8;">
                Di luar pekerjaan, saya menikmati mengeksplorasi teknologi terbaru, berpartisipasi dalam komunitas teknologi, dan berbagi pengetahuan melalui blog dan forum. Saya percaya bahwa belajar dan berkembang adalah proses yang tidak pernah berhenti, dan saya selalu mencari kesempatan untuk meningkatkan keterampilan dan pengetahuan saya.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="card profile-card shadow-sm p-4 p-md-4">
                    <h4 class="section-title">
                        <i class="fa-solid fa-briefcase"></i> Pengalaman Kerja
                    </h4>
                    
                    <div class="timeline ms-2">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Nov 2022 - Apr 2026</span>
                            <h5 class="fw-bold mb-2" style="color: #664930;">IT Support</h5>
                            <h6 class="text-muted mb-3">PT Nafeeza Radhya Bogatama</h6>
                            <ul class="list ps-3 mb-0">
                                <li>Mengidentifikasi, mendiagnosis, dan menyelesaikan masalah hardware, software, dan network issues.</li>
                                <li>Memberikan pelatihan kepada pengguna mengenai perangkat keras, perangkat lunak, dan aplikasi.</li>
                                <li>Memastikan performa jaringan berfungsi dengan baik dan mengatasi gangguan yang terjadi.</li>
                                <li>Melakukan pemeliharaan rutin pada komputer, server, jaringan, dan perangkat lainnya.</li>
                                <li>Menginstal, mengonfigurasi, dan memperbarui perangkat keras dan perangkat lunak.</li>
                                <li>Mendukung proyek IT, termasuk implementasi perangkat lunak baru, pemasangan dan konfigurasi server, CCTV, dan jaringan.</li>
                                <li>Melaporkan insiden teknis dan langkah-langkah yang diambil untuk mengatasinya.</li>
                                <li>Mengelola inventaris aset IT perusahaan.</li>
                            </ul>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Mei 2022 - Sep 2022</span>
                            <h5 class="fw-bold mb-2" style="color: #664930;">Teknisi Maintenance</h5>
                            <h6 class="text-muted mb-3">PT Satria Cipta Karya</h6>
                            <ul class="list ps-3 mb-0">
                                <li>Pemeliharaan rutin dan perbaikan pada peralatan dan fasilitas perusahaan.</li>
                                <li>Mendiagnosis dan menyelesaikan masalah teknis pada mesin dan peralatan.</li>
                                <li>Bekerja sama dengan tim untuk perbaikan dan peningkatan fasilitas.</li>
                                <li>Melaporkan dan mencatat semua pekerjaan pemeliharaan yang telah dilakukan.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card profile-card shadow-sm p-4 p-md-4">
                    <h4 class="section-title">
                        <i class="fa-solid fa-graduation-cap"></i> Riwayat Pendidikan
                    </h4>
                    
                    <div class="timeline ms-2">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">2022 - Saat ini</span>
                            <h5 class="fw-bold mb-1" style="color: #664930;">Universitas Pamulang</h5>
                            <h6 class="text-muted mb-2">S-1 Sistem Informasi</h6>
                            <p class="text-secondary mb-0" style="line-height: 1.7; font-size: 0.95rem;">
                                Saya sedang menempuh pendidikan di Universitas Pamulang, jurusan Sistem Informasi, di mana saya mempelajari berbagai aspek teknologi informasi, termasuk pengembangan sistem, manajemen database, jaringan, dan keamanan informasi. Ini telah membantu saya mengembangkan keterampilan analitis dan teknis, serta pemahaman yang mendalam tentang bagaimana teknologi dapat diimplementasikan untuk memecahkan masalah bisnis.
                            </p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">2019 - 2022</span>
                            <h5 class="fw-bold mb-1" style="color: #664930;">SMAN 1 Tambelang</h5>
                            <h6 class="text-muted mb-2">Ilmu Pengetahuan Alam (IPA)</h6>
                            <p class="text-secondary mb-0" style="line-height: 1.7; font-size: 0.95rem;">
                                Di SMA, saya belajar mengasah logika dan pola berpikir terstruktur, yang hingga kini sangat bermanfaat dalam kehidupan sehari-hari.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection