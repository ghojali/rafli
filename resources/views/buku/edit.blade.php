<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Buku</h2>

<form action="{{ route('buku.update', $buku->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nama Buku</label><br>
    <input type="text" name="nama" value="{{ $buku->nama }}"><br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori" value="{{ $buku->kategori }}"><br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="{{ route('buku.index') }}">Kembali</a>

</body>
</html>
