<div class="mb-3">
    <label for="nim" class="form-label">NIM <span class="text-danger">*</span></label>
    <input type="text" name="nim" id="nim"
           class="form-control @error('nim') is-invalid @enderror"
           value="{{ old('nim', $mahasiswa->nim ?? '') }}">
    @error('nim')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
    <input type="text" name="nama" id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $mahasiswa->nama ?? '') }}">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
    <input type="email" name="email" id="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $mahasiswa->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="jurusan" class="form-label">Jurusan <span class="text-danger">*</span></label>
    <input type="text" name="jurusan" id="jurusan"
           class="form-control @error('jurusan') is-invalid @enderror"
           value="{{ old('jurusan', $mahasiswa->jurusan ?? '') }}">
    @error('jurusan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="mb-3">
    <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
    <input type="number" name="angkatan" id="angkatan"
           class="form-control @error('angkatan') is-invalid @enderror"
           value="{{ old('angkatan', $mahasiswa->angkatan ?? '') }}"
           min="2000" max="{{ date('Y') }}">
    @error('angkatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
