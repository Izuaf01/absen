<x-guest-layout>
    @if(session('status'))
        <div class="alert alert-info mb-3 p-2 rounded" style="font-size:.82rem;">{{ session('status') }}</div>
    @endif

    <h5 class="fw-700 mb-1" style="font-weight:700;color:#0f172a;">Selamat Datang</h5>
    <p class="text-muted mb-4" style="font-size:.85rem;">Masuk ke akun Anda untuk melanjutkan</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold" style="font-size:.82rem;color:#475569;">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@sekolah.sch.id" required autofocus autocomplete="username"
                   style="border-radius:8px;border-color:#e2e8f0;font-size:.875rem;">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold" style="font-size:.82rem;color:#475569;">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••" required autocomplete="current-password"
                   style="border-radius:8px;border-color:#e2e8f0;font-size:.875rem;">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me" style="font-size:.82rem;color:#64748b;">Ingat saya</label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="font-size:.82rem;color:#6366f1;text-decoration:none;">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-semibold"
                style="background:linear-gradient(135deg,#6366f1,#818cf8);border:none;border-radius:9px;padding:.65rem;font-size:.9rem;">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
        </button>
    </form>
</x-guest-layout>
