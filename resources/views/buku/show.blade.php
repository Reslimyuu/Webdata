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

    <h3>Detail Buku</h3>

    <table>
        <tbody>
            <tr>
                <td width="140px">Nama Buku</td>
                <td width="2px">:</td>
                <td>{{ $buku->nama_buku }}</td>
                <td>{{ $buku->penerbit }}</td>
                <td>{{ $buku->tahun_terbit }}</td>
                <td>{{ $buku->kategori->nama_kategori }}</td>
                <td>{{ $buku->penerbit->nama_penerbit }}</td>

            </tr>
        </tbody>
    </table>
    <div class="footer">Footer</div>
</div>
</body>
</html>