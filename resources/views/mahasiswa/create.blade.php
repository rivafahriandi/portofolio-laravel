@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Tambah Mahasiswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('mahasiswa.store') }}" method="POST">
                @csrf
                @include('mahasiswa._form', ['tombol' => 'Simpan'])
            </form>
        </div>
    </div>
@endsection
