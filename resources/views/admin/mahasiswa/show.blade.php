@extends('layouts.admin')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Detail Mahasiswa</h5>
                <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="150">NIM</th>
                        <td>{{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $mahasiswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $mahasiswa->email }}</td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td>{{ $mahasiswa->jurusan }}</td>
                    </tr>
                    <tr>
                        <th>Angkatan</th>
                        <td>{{ $mahasiswa->angkatan }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
