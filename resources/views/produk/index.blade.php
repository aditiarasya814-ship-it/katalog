@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        @auth
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold text-primary mb-3">Tambah Produk Baru</h5>
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Barang</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Jaket Denim" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="85000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Detail bahan, ukuran, dll..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Foto Produk</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">SIMPAN PRODUK</button>
                </form>
            </div>
        </div>
        @endauth

        <div class="col-md-{{ Auth::check() ? '8' : '12' }}">
            <div class="row">
                @foreach($produks as $p)
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: 15px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $p->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                        
                        <div class="card-body">
                            <h5 class="fw-bold mb-1">{{ $p->nama_produk }}</h5>
                            <p class="text-primary fw-bold mb-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                            <p class="text-muted small mb-3">{{ $p->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            
                            <hr class="text-muted opacity-25">
                            
                            <h6 class="fw-bold small mb-3 text-secondary"><i class="bi bi-chat-left-text"></i> Komentar Pembeli</h6>
                            <div class="comment-section mb-3" style="max-height: 150px; overflow-y: auto;">
                                @forelse($p->komentars as $k)
                                <div class="p-2 mb-2 bg-light rounded shadow-sm border-start border-primary border-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-bold small text-dark">{{ $k->user->name }}</span>
                                        <span class="text-muted" style="font-size: 10px;">{{ $k->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mb-0 small text-secondary">{{ $k->isi_komentar }}</p>
                                </div>
                                @empty
                                <p class="text-center text-muted small py-2">Belum ada ulasan.</p>
                                @endforelse
                            </div>

                            @auth
                            <form action="{{ route('komentar.store', $p->id) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="isi_komentar" class="form-control form-control-sm border-primary" placeholder="Tulis ulasan..." required>
                                    <button class="btn btn-primary btn-sm" type="submit">Kirim</button>
                                </div>
                            </form>
                            
                            <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="mt-3">
                                @csrf @method('DELETE')
                                <button class="btn btn-link text-danger text-decoration-none p-0 small" onclick="return confirm('Hapus produk ini?')">Hapus Produk</button>
                            </form>
                            @else
                            <div class="bg-light text-center p-2 rounded small text-muted">
                                <a href="{{ route('login') }}" class="text-decoration-none">Login</a> untuk memberikan komentar.
                            </div>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
