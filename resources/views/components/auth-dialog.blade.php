<dialog class="auth-dialog" data-auth-dialog data-initial-mode="{{ old('auth_modal', '') }}" aria-labelledby="auth-dialog-title">
    <div class="auth-dialog__inner">
        <button class="auth-dialog__close" type="button" data-auth-close aria-label="Tutup">&times;</button>

        <section data-auth-panel="login" @if (old('auth_modal') === 'register') hidden @endif>
            <h2 id="auth-dialog-title">Masuk ke Rena’s Bakery 🌸</h2>
            <p class="muted">Halo lagi! Lanjut pesan roti favoritmu.</p>
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <input type="hidden" name="auth_modal" value="login">
                <div class="field">
                    <label class="label" for="modal-login-email">Email</label>
                    <input id="modal-login-email" type="email" name="email" value="{{ old('auth_modal') === 'login' ? old('email') : '' }}" class="input @error('email') input--error @enderror" autocomplete="email" required placeholder="kamu@email.com">
                    @error('email')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label class="label" for="modal-login-password">Password</label>
                    <input id="modal-login-password" type="password" name="password" class="input @error('password') input--error @enderror" autocomplete="current-password" required placeholder="••••••••">
                    @error('password')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <label class="check auth-dialog__remember"><input type="checkbox" name="remember" value="1"><span>Ingat saya di perangkat ini</span></label>
                <button type="submit" class="btn btn--block">Masuk →</button>
            </form>
            <p class="auth-switch">Belum punya akun? <button type="button" class="auth-dialog__switch" data-auth-switch="register">Daftar gratis</button></p>
        </section>

        <section data-auth-panel="register" @if (old('auth_modal') !== 'register') hidden @endif>
            <h2 id="auth-register-title">Daftar akun Rena’s Bakery 🌸</h2>
            <p class="muted">Buat akun untuk memesan dan memantau pesananmu.</p>
            <form method="POST" action="{{ route('register.store') }}">
                @csrf
                <input type="hidden" name="auth_modal" value="register">
                <div class="field">
                    <label class="label" for="modal-register-name">Nama</label>
                    <input id="modal-register-name" type="text" name="name" value="{{ old('auth_modal') === 'register' ? old('name') : '' }}" class="input @error('name') input--error @enderror" autocomplete="name" required placeholder="Nama kamu">
                    @error('name')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <div class="field">
                    <label class="label" for="modal-register-email">Email</label>
                    <input id="modal-register-email" type="email" name="email" value="{{ old('auth_modal') === 'register' ? old('email') : '' }}" class="input @error('email') input--error @enderror" autocomplete="email" required placeholder="kamu@email.com">
                    @error('email')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label class="label" for="modal-register-password">Password</label>
                        <input id="modal-register-password" type="password" name="password" class="input @error('password') input--error @enderror" autocomplete="new-password" required placeholder="min. 8 karakter">
                        @error('password')<span class="error-text">{{ $message }}</span>@enderror
                    </div>
                    <div class="field">
                        <label class="label" for="modal-register-confirmation">Ulangi password</label>
                        <input id="modal-register-confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password" required placeholder="ulangi password">
                    </div>
                </div>
                <div class="field">
                    <label class="check"><input type="checkbox" name="terms" value="1" required><span>Saya setuju dengan syarat &amp; ketentuan Rena’s Bakery.</span></label>
                    @error('terms')<span class="error-text">{{ $message }}</span>@enderror
                </div>
                <button type="submit" class="btn btn--block">Daftar →</button>
            </form>
            <p class="auth-switch">Sudah punya akun? <button type="button" class="auth-dialog__switch" data-auth-switch="login">Masuk di sini</button></p>
        </section>
    </div>
</dialog>
