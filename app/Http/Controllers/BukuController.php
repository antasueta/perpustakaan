<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();

        return view('buku.index', ['buku' => $buku]);
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.show', ['buku' => $buku]);
    }

    public function create()
    {
        return view('buku.create');
    }

    


public function store(Request $request)
{
    $validated = $request->validate([
        'judul' => 'required|string|max:86|unique:bukus,judul',
        'penulis' => 'required|string|max:255',
        'tahun' => 'required|integer|min:1900|max:2100',
        'email_penerbit' => 'nullable|email',
        'isbn' => 'required|digits:13|unique:bukus,isbn',
    ], [
        'judul.required' => 'Judul buku wajib diisi.',
        'judul.string' => 'Judul buku harus berupa teks.',
        'judul.max' => 'Judul maksimal :max karakter.',
        'judul.unique' => 'Judul buku sudah digunakan.',

        'penulis.required' => 'Nama penulis wajib diisi.',
        'penulis.string' => 'Nama penulis harus berupa teks.',
        'penulis.max' => 'Nama penulis maksimal :max karakter.',

        'tahun.required' => 'Tahun terbit wajib diisi.',
        'tahun.integer' => 'Tahun terbit harus berupa angka bulat.',
        'tahun.min' => 'Tahun terbit minimal :min.',
        'tahun.max' => 'Tahun terbit maksimal :max.',

        'email_penerbit.email' => 'Format email penerbit tidak valid.',

        'isbn.required' => 'ISBN wajib diisi.',
        'isbn.digits' => 'ISBN harus terdiri dari 13 digit.',
        'isbn.unique' => 'ISBN sudah digunakan.',
    ]);

    Buku::create($validated);

    return redirect('/buku')
        ->with('sukses', 'Buku berhasil ditambahkan!');
}




    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', ['buku' => $buku]);
    }

    


public function update(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $validated = $request->validate([
        'judul' => [
            'required',
            'string',
            'max:86',
            Rule::unique('bukus', 'judul')->ignore($id),
        ],
        'penulis' => 'required|string|max:255',
        'tahun' => 'required|integer|min:1900|max:2100',
        'email_penerbit' => 'nullable|email',
        'isbn' => [
            'required',
            'digits:13',
            Rule::unique('bukus', 'isbn')->ignore($id),
        ],
    ], [
        'judul.required' => 'Judul buku wajib diisi.',
        'judul.string' => 'Judul buku harus berupa teks.',
        'judul.max' => 'Judul maksimal :max karakter.',
        'judul.unique' => 'Judul buku sudah digunakan.',

        'penulis.required' => 'Nama penulis wajib diisi.',
        'penulis.string' => 'Nama penulis harus berupa teks.',
        'penulis.max' => 'Nama penulis maksimal :max karakter.',

        'tahun.required' => 'Tahun terbit wajib diisi.',
        'tahun.integer' => 'Tahun terbit harus berupa angka bulat.',
        'tahun.min' => 'Tahun terbit minimal :min.',
        'tahun.max' => 'Tahun terbit maksimal :max.',

        'email_penerbit.email' => 'Format email penerbit tidak valid.',

        'isbn.required' => 'ISBN wajib diisi.',
        'isbn.digits' => 'ISBN harus terdiri dari 13 digit.',
        'isbn.unique' => 'ISBN sudah digunakan.',
    ]);

    $buku->update($validated);

    return redirect('/buku')
        ->with('sukses', 'Buku berhasil diperbarui!');
}




    public function destroy($id)
{
    $buku = Buku::findOrFail($id);

    $buku->delete();

    return redirect('/buku')
        ->with('sukses', 'Buku berhasil dihapus!');
}
}