<div @class(['mb-3'])>
    <label for="nim" class="form-label">NIM</label>
    <input type="text" name="nim" id="nim" class="form-control @error('nim') is-invalid @enderror"
        value="{{ old('nim', $mahasiswa->nim) }}">
    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="nama" class="form-label">Nama Lengkap</label>
    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $mahasiswa->nama) }}">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
        value="{{ old('email', $mahasiswa->email) }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="jurusan" class="form-label">Jurusan</label>
    <select name="jurusan" id="jurusan" class="form-select @error('jurusan') is-invalid @enderror">
        <option value="">-- Pilih Jurusan --</option>
        @foreach ([
        'Teknik Informatika',
        'Sistem Informasi',
        'Teknik
Elektro',
        'Manajemen',
    ] as $j)
            <option value="{{ $j }}" @selected(old('jurusan', $mahasiswa->jurusan) == $j)>
                {{ $j }}
            </option>
        @endforeach
    </select>
    @error('jurusan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="angkatan" class="form-label">Angkatan</label>
    <input type="number" name="angkatan" id="angkatan" class="form-control @error('angkatan') is-invalid @enderror"
        value="{{ old('angkatan', $mahasiswa->angkatan) }}">
    @error('angkatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<button type="submit" class="btn btn-success">{{ $tombol }}</button>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
