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

    <form action=" {{ route('buku.update', $buku->id) }} " method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Tambahkan Buku</label>
            <input type="text" name="nama_buku" id="" value=" {{ $buku->nama_buku }} ">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Pengarang</label>
            <input type="text" name="pengarang" id="" value=" {{ $buku->pengarang }} ">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Tahun Terbit</label>
            <input type="text" name="tahun_terbit" id="" value=" {{ $buku->tahun_terbit }} ">
        </div>
        <div class="form-group">
            <label for="">Tambahkan Kategori</label>
            <select name="kategori_id" id="">
                @foreach ($Kategori as $kategori)
                <option value=" {{ $kategori->id }}" {{ $kategori->id == $buku->kategori_id ? 'selected' : '' }}> {{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="">Tambahkan Penerbit</label>
            <select name="penerbit_id" id="">
                @foreach ($Penerbit as $penerbit)
                <option value=" {{ $penerbit->id }}" {{ $penerbit->id == $buku->penerbit_id ? 'selected' : '' }}> {{ $penerbit->nama_penerbit }}</option>
                @endforeach
            </select>
        </div>
        
    </form>
    <div class="footer">Footer</div>
</div>
</body>
</html>