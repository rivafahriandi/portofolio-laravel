<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->paginate(5);
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mahasiswa.create', [
            'mahasiswa' => new Mahasiswa(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        Mahasiswa::create($data);
        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $this->validasi($request, $mahasiswa->id);
        $mahasiswa->update($data);
        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }



    private function validasi(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nim'      => [
                'required',
                'string',
                'max:15',
                Rule::unique('mahasiswas', 'nim')->ignore($id)
            ],
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', Rule::unique(
                'mahasiswas',
                'email'
            )->ignore($id)],
            'jurusan'  => ['required', 'string', 'max:50'],
            'angkatan' => ['required', 'integer', 'min:2000', 'max:' .
                date('Y')],
        ], [
            'required'    => ':attribute wajib diisi.',
            'unique'      => ':attribute sudah terdaftar.',
            'email'       => 'Format email tidak valid.',
            'integer'     => ':attribute harus berupa angka.',
            'max.string'  => ':attribute maksimal :max karakter.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
        ], [
            'nim'      => 'NIM',
            'nama'     => 'Nama',
            'email'
            => 'Email',
            'jurusan'  => 'Jurusan',
            'angkatan' => 'Angkatan',
        ]);
    }
}
