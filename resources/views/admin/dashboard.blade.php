@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="bi bi-newspaper fs-3 text-primary"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Artikel</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalArticles }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="bi bi-people fs-3 text-success"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total User</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3">
                    <i class="bi bi-mortarboard fs-3 text-warning"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Mahasiswa</h6>
                    <h3 class="mb-0 fw-bold">{{ \App\Models\Mahasiswa::count() }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Selamat Datang, {{ Auth::user()->name }}!</h5>
    </div>
    <div class="card-body">
        <p>Anda sedang mengakses panel admin. Gunakan menu di sebelah kiri untuk mengelola konten website.</p>
        <div class="row g-3 mt-2">
            <div class="col-md-4">
                <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-plus-circle me-2"></i> Tulis Artikel Baru
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success w-100">
                    <i class="bi bi-people me-2"></i> Kelola User
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('beranda') }}" class="btn btn-outline-secondary w-100" target="_blank">
                    <i class="bi bi-globe me-2"></i> Lihat Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
