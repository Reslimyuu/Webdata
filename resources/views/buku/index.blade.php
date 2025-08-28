<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Buku</title>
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
    <h3>Buku</h3>
    <a href=" {{ route('buku.create') }}" class="tombol">Tambah</a>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Buku</th>
                <th>Pengarang</th>
                <th>Tahun Terbit</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($allBuku as $key => $buku)

            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $buku->nama_buku }}</td>
                <td>{{ $buku->pengarang }}</td>
                <td>{{ $buku->tahun_terbit }}</td>
                <td>{{ $buku->kategori->nama_kategori }}</td>
                <td>{{ $buku->penerbit->nama_penerbit }}</td>
                <td>
                    <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                        <a href="{{ route('buku.show', $buku->id) }}" class="tombol">Detail</a>
                        <a href="{{ route('buku.edit', $buku->id) }}" class="tombol">Edit</a>
                        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">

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