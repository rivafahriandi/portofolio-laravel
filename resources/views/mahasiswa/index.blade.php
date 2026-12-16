@extends('layouts.app')
@section('title', 'Daftar Mahasiswa')
@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items
center">
            <h5 class="mb-0">Daftar Mahasiswa</h5>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn
sm">+ Tambah Mahasiswa</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th>Angkatan</th>
                        <th width="230">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswas as $mhs)
                        <tr>
                            <td>{{ $mahasiswas->firstItem() + $loop->index }}
                            </td>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->nama }}</td>
                            <td>{{ $mhs->jurusan }}</td>
                            <td>{{ $mhs->angkatan }}</td>
                            <td>
                                <a href="{{ route('mahasiswa.show', $mhs) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('mahasiswa.edit', $mhs) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $mhs) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin 
menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger 
btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum
                                ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $mahasiswas->links() }}
        </div>
    </div>
@endsection
