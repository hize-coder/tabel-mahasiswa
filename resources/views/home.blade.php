@extends('layouts.main')

@section('title', 'Home')

@section('content')

<div class="py-3">
    <section class="hero-panel mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="text-primary mb-2 small fw-bold">Sistem Akademik Jurusan TI</p>
                <h1 class="hero-title mb-3">
                    Kelola data kampus dengan tampilan yang lebih ringkas dan nyaman.
                </h1>
                <p class="hero-copy mb-4">
                    Pantau data mahasiswa, dosen, dan program studi dari satu dashboard yang bersih,
                    modern, dan mudah dipakai setiap hari.
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">
                        Data Mahasiswa
                    </a>
                    <a href="{{ route('dosen.index') }}" class="btn btn-outline-primary">
                        Data Dosen
                    </a>
                </div>
            </div>

            <div class="col-lg-4 text-center">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"
                     class="img-fluid hero-visual"
                     alt="Ilustrasi akademik">
            </div>
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Mahasiswa</div>
                <p class="value">CRUD</p>
                <small class="text-muted">Input dan kelola biodata mahasiswa.</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Dosen</div>
                <p class="value">Aktif</p>
                <small class="text-muted">Data dosen siap ditambah dari form.</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="mini-stat">
                <div class="label">Program Studi</div>
                <p class="value">3</p>
                <small class="text-muted">TRPL, MI, dan TK tersedia sebagai data awal.</small>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card feature-card">
                <div class="card-body">
                    <span class="feature-mark mark-blue">M</span>
                    <h3>Mahasiswa</h3>
                    <p class="text-muted mb-3">Tambah, lihat detail, ubah, dan hapus data mahasiswa.</p>
                    <a href="{{ route('mahasiswa.create') }}" class="btn btn-sm btn-primary">
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card">
                <div class="card-body">
                    <span class="feature-mark mark-teal">D</span>
                    <h3>Dosen</h3>
                    <p class="text-muted mb-3">Simpan identitas dosen, email, nomor telepon, dan prodi.</p>
                    <a href="{{ route('dosen.create') }}" class="btn btn-sm btn-primary">
                        Tambah Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card">
                <div class="card-body">
                    <span class="feature-mark mark-amber">P</span>
                    <h3>Prodi</h3>
                    <p class="text-muted mb-3">Data master prodi sudah tersedia lewat seeder.</p>
                    <button class="btn btn-sm btn-outline-secondary" disabled>
                        Segera Hadir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="mb-3">Alur Kerja</h3>
                    <ul class="activity-list">
                        <li>
                            <span class="activity-dot"></span>
                            <div>
                                <strong>Input data baru</strong>
                                <p class="text-muted mb-0">Tambahkan mahasiswa atau dosen melalui form yang tersedia.</p>
                            </div>
                        </li>
                        <li>
                            <span class="activity-dot"></span>
                            <div>
                                <strong>Periksa data</strong>
                                <p class="text-muted mb-0">Gunakan halaman daftar untuk melihat data yang sudah tersimpan.</p>
                            </div>
                        </li>
                        <li>
                            <span class="activity-dot"></span>
                            <div>
                                <strong>Perbarui bila perlu</strong>
                                <p class="text-muted mb-0">Edit atau hapus data langsung dari tombol aksi pada tabel.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h3 class="mb-3">Fokus Sistem</h3>
                    <p class="text-muted">
                        Tampilan ini dibuat untuk tugas CRUD akademik: sederhana, jelas, dan tetap enak dilihat.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-primary">Laravel</span>
                        <span class="badge bg-success">Bootstrap</span>
                        <span class="badge bg-warning text-dark">CRUD</span>
                        <span class="badge bg-secondary">MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
