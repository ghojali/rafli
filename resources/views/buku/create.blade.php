<h1>Tambah Buku</h1>

<form action="{{ route('buku.store') }}" method="POST">
    @csrf

    <label>Nama Buku</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Kategori</label><br>
    <input type="text" name="kategori" required><br><br>

    <button type="submit">Simpan</button>
</form>

<br>

<a href="{{ route('buku.index') }}">Kembali</a>
