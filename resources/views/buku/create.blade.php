<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <title>Kategori</title>
</head>
<body>

<div class="container">
    <h1>Manajemen Data Buku</h1>

    <form action=" {{ route('buku.store') }} " method="POST">
        @csrf
        <div class="form-group">
            <label for="">Tambahkan Buku</label>
            <input type="text" name="nama_buku" id="" placeholder="Masukkan Nama Buku">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Pengarang</label>
            <input type="text" name="pengarang" id="" placeholder="Masukkan Nama Pengarang">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Tahun Terbit</label>
            <input type="text" name="tahun_terbit" id="" placeholder="Masukkan Tahun Terbit">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Kategori</label>
            <select name="kategori_id" id="">
                @foreach ($Kategori as $kategori)
                <option value=" {{ $kategori->id }}"> {{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="">Tambahkan Penerbit</label>
            <select name="penerbit_id" id="">
                @foreach ($Penerbit as $penerbit)
                <option value=" {{ $penerbit->id }}"> {{ $penerbit->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>


        <button class="tombol1" type="submit">Tambah</button>

    </form>
    <div class="footer">Footer</div>
</div>
</body>
</html>