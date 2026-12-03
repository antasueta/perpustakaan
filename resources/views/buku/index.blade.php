
@extends('layouts.app')
@section('title', 'Daftar Buku')

@section('content')
    <h1 class="mb-3">Daftar Buku</h1>

    <a href="/buku/create" class="btn btn-primary mb-3">
        + Tambah Buku
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tahun</th>
                <th>Email Penerbit</th>
                <th>ISBN</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($buku as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->tahun }}</td>
                    <td>{{ $b->email_penerbit ?? '-' }}</td>
                    <td>{{ $b->isbn ?? '-' }}</td>
                    <td>
                        <a href="/buku/{{ $b->id }}"
                           class="btn btn-info btn-sm">
                            Detail
                        </a>

                        <a href="/buku/{{ $b->id }}/edit"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/buku/{{ $b->id }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
