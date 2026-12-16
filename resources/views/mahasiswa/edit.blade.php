@extends('layouts.app')
@section('title', 'Edit Mahasiswa')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Edit Mahasiswa</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST">
                @csrf
                @method('PUT')
                @include('mahasiswa._form', ['tombol' => 'Perbarui'])
            </form>
        </div>
    </div>
@endsection
