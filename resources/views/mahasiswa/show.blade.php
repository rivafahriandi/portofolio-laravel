@extends('layouts.app')
@section('title', 'Detail Mahasiswa')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Detail Mahasiswa</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless w-auto">
                <tr>
                    <th>NIM</th>
                    <td>: {{ $mahasiswa->nim }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>: {{ $mahasiswa->nama }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>: {{ $mahasiswa->email }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>: {{ $mahasiswa->jurusan }}</td>
                </tr>
                <tr>
                    <th>Angkatan</th>
                    <td>: {{ $mahasiswa->angkatan }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>: {{ $mahasiswa->created_at->format('d-m-Y
                    H:i') }}</td>
                </tr>
            </table>
            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn
warning">Edit</a>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn
secondary">Kembali</a>
        </div>
    </div>
@endsection
