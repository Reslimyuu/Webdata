<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
    <title>Penerbit</title>
</head>
<body>

<div class="container">
    <h1>Manajemen Data Buku</h1>

    <form action=" {{ route('penerbit.update', $penerbit->id) }} " method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="">Update Penerbit</label>
            <input type="text" name="nama_penerbit" id="" value=" {{ $penerbit->nama_penerbit }}">
            <button class="tombol1" type="submit">Update</button>
        </div>
    </form>
    <div class="footer">Footer</div>
</div>
</body>
</html>