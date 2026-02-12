<a href="{{ route('buku.create') }}" class="btn btn-primary">
    + Tambah Buku
</a>

<br><br>

@if(session('success'))
    <div style="color:green;">
        {{ session('success') }}
    </div>
@endif

<h2>Daftar Buku</h2>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach ($bukus as $buku)
    <tr>
        <td>{{ $buku->id }}</td>
        <td>{{ $buku->nama }}</td>
        <td>{{ $buku->kategori }}</td>
        <td>
            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-warning">
                Edit
            </a>

            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
