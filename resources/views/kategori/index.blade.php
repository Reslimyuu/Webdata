<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Kategori</title>
</head>
<body>

<div class="container">
    <h1>Manajemen Data Buku</h1>
    <div class="nav">
        <ul>
            <li><a href="/kategori">Kategori</a></li>
            <li><a href="/penerbit">Penerbit</a></li>
            <li><a href="/buku">Buku</a></li>
        </ul>
    </div>
    <h3>Kategori</h3>
    <a href=" {{ route('kategori.create') }}" class="tombol">Tambah</a>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($allKategori as $key => $kategori)

            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td>
                    <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST">
                        <a href="{{ route('kategori.show', $kategori->id) }}" class="tombol">Detail</a>
                        <a href="{{ route('kategori.edit', $kategori->id) }}" class="tombol">Edit</a>
                        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST">

            @csrf
            @method('DELETE')
                <button type="submit" class="tombol">Hapus</button>
                        </form>
                </td>
            </tr>

            @endforeach
        </tbody>
    </table>
    <div class="footer">Footer</div>
</div>
</body>
</html>