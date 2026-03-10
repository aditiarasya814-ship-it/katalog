<x-guest-layout>
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">SOLUSINDO KATALOG</h3>
        <p class="text-muted">Silakan login untuk mengelola produk</p>
    </div>

    <x-auth-session-status class="mb-4 text-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email" name="email" class="form-control" :value="old('email')" required autofocus placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-danger small" />
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control" required placeholder="Masukkan password">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger small" />
        </div>

        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label text-muted small">Ingat saya</label>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary fw-bold p-2">
                MASUK SEKARANG
            </button>
        </div>

        <div class="text-center mt-4">
            @if (Route::has('password.request'))
                <a class="text-decoration-none small text-muted me-3" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
            <a class="text-decoration-none small fw-bold" href="{{ route('register') }}">
                Belum punya akun? Daftar
            </a>
        </div>
    </form>
</x-guest-layout>
