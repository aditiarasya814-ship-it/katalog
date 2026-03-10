<html>
<head><title>Katalog Produk</title><style>body{font-family:sans-serif;padding:40px;background:#f4f4f4}.card{background:#fff;padding:20px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1)}table{width:100%;border-collapse:collapse;margin-top:20px}th,td{padding:12px;border:1px solid #ddd;text-align:center}th{background:#333;color:#fff}img{border-radius:5px;object-fit:cover}button{cursor:pointer;padding:5px 10px;border-radius:4px;border:none;background:#dc3545;color:#fff}</style></head>
<body>
<div class="card">
    <h2>Tambah Produk Baru</h2>
    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data"> @csrf
        <input type="text" name="nama_produk" placeholder="Nama Produk" required style="width:100%;padding:10px;margin-bottom:10px">
        <input type="number" name="harga" placeholder="Harga" required style="width:100%;padding:10px;margin-bottom:10px">
        <label>Pilih Gambar:</label><br>
        <input type="file" name="gambar" style="margin-bottom:10px" required>
        <button type="submit" style="background:#28a745;width:100%;padding:10px">Simpan Produk</button>
    </form>
    <table>
        <tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
        @foreach($produks as $p)
        <tr>
            <td>
                @if($p->gambar)
                    <img src="{{ asset('storage/' . $p->gambar) }}" width="80" height="80">
                @else
                    <span>No Image</span>
                @endif
            </td>
            <td>{{ $p->nama_produk }}</td>
            <td>Rp {{ number_format($p->harga) }}</td>
            <td>
                <form action="{{ route('produk.destroy', $p->id) }}" method="POST"> @csrf @method('DELETE') <button>Hapus</button></form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
</body>
</html>
