<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku</title>
</head>
<body>
    <h1>Detail Buku</h1>

    <p>ID: {{ $buku->id }}</p>
    <p>Judul: {{ $buku->judul }}</p>
    <p>Penulis: {{ $buku->penulis }}</p>
    <p>Tahun: {{ $buku->tahun }}</p>

    <a href="/buku">Kembali</a>
</body>
</html>