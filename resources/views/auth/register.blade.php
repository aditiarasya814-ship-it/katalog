<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">DAFTAR AKUN</h3>
        <p class="text-muted">Buat akun untuk mulai mengelola katalog</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input id="name" type="text" name="name" class="form-control" :value="old('name')" required autofocus placeholder="Masukkan nama Anda">
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-danger small" />
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" name="email" class="form-control" :value="old('email')" required placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger small" />
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="new-password" placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger small" />
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger small" />
        </div>

        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-primary fw-bold p-2">
                DAFTAR SEKARANG
            </button>
        </div>

        <div class="text-center mt-3">
            <a class="text-decoration-none small fw-bold" href="{{ route('login') }}">
                Sudah punya akun? Login di sini
            </a>
        </div>
    </form>
</x-guest-layout>
