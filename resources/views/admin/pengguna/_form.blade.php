{{-- Form dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/form.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets-admin/js/form.js') }}"></script>
@endpush

<form method="POST" action="{{ $pengguna->exists ? route('pengguna.update', $pengguna) : route('pengguna.store') }}" class="fm" data-form="pengguna">
    @csrf
    @if($pengguna->exists)
        @method('PUT')
    @endif

    <div class="fm-main">
        <section class="fm-sec">
            <header>
                <span class="n">1</span>
                <div><h3>Identitas</h3><p>Nama dan email yang dipakai untuk masuk</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="name" class="req">Nama</label>
                    <input class="inp" id="name" name="name" value="{{ old('name', $pengguna->name) }}" placeholder="Nama lengkap" required>
                </div>
                <div class="fld">
                    <label for="email" class="req">Email</label>
                    <input class="inp" type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" placeholder="nama@email.com" required>
                </div>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">2</span>
                <div><h3>Keamanan</h3><p>{{ $pengguna->exists ? 'Kosongkan jika tidak ingin mengubah password' : 'Buat password untuk akun ini' }}</p></div>
            </header>
            <div class="fld">
                <label for="password" class="{{ $pengguna->exists ? '' : 'req' }}">Password</label>
                <div class="pw">
                    <input class="inp" type="password" id="password" name="password" autocomplete="new-password" {{ $pengguna->exists ? '' : 'required' }}>
                    <button type="button" class="pw-eye" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                    </button>
                </div>
                <div class="kuat"><i id="kuat-bar"></i></div>
                <span class="hint" id="kuat-label">Minimal 6 karakter</span>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">3</span>
                <div><h3>Peran</h3><p>Menentukan menu dan hak akses pengguna</p></div>
            </header>
            @php $peran = old('role', $pengguna->role ?: 'admin'); @endphp
            <div class="roles">
                <label class="role">
                    <input type="radio" name="role" value="admin" {{ $peran === 'admin' ? 'checked' : '' }}>
                    <span class="rc">
                        <span class="ri"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.500-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span>
                        <span><b>Admin / Pengurus</b><span class="d">Mengelola data petani, kebun, panduan, laporan, dan pengguna.</span></span>
                    </span>
                </label>
                <label class="role">
                    <input type="radio" name="role" value="petani" {{ $peran === 'petani' ? 'checked' : '' }}>
                    <span class="rc">
                        <span class="ri"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19C5 9 11 4 20 4c0 9-5 15-15 15z"/><path d="M5 19l8-8"/></svg></span>
                        <span><b>Petani</b><span class="d">Melihat kebun sendiri, panduan, dan notifikasi.</span></span>
                    </span>
                </label>
            </div>
            <span class="hint" style="display:block;margin-top:12px">Akun petani sebaiknya dibuat lewat menu Data Petani agar otomatis terhubung ke data petani.</span>
        </section>

        <div class="fm-bar">
            <div class="fm-prog"><span id="fm-prog-t">&nbsp;</span><div class="fm-pbar"><i id="fm-prog-b"></i></div></div>
            <a href="{{ route('pengguna.index') }}" class="btn sec">Batal</a>
            <button type="submit" class="btn" id="fm-simpan">Simpan pengguna</button>
        </div>
    </div>

    <aside class="fm-side">
        <div class="fm-prev">
            <div class="pv-top"></div>
            <div class="pv-ic" id="pv-ini">?</div>
            <div class="pv-body">
                <span class="pv-label">PRATINJAU AKUN</span>
                <h3 id="pv-nama">Nama pengguna</h3>
                <div class="sub" id="pv-email">email@contoh.com</div>
                <div class="pv-status"><span class="b ok" id="pv-role">Admin / Pengurus</span></div>
                <ul class="pv-list" id="pv-hak-admin">
                    <li>Kelola data petani &amp; kebun</li>
                    <li>Kelola panduan replanting</li>
                    <li>Laporan &amp; pengaturan ambang umur</li>
                    <li>Kelola akun pengguna</li>
                </ul>
                <ul class="pv-list" id="pv-hak-petani" hidden>
                    <li>Melihat kebun miliknya sendiri</li>
                    <li>Membaca panduan replanting</li>
                    <li>Menerima notifikasi umur kebun</li>
                    <li class="no">Tidak bisa membuka menu admin</li>
                </ul>
            </div>
        </div>
        <div class="fm-tips">
            <b>Tips keamanan</b>
            <ul>
                <li>Gunakan password minimal 8 karakter dengan campuran huruf dan angka.</li>
                <li>Berikan peran Admin hanya kepada pengurus yang dipercaya.</li>
            </ul>
        </div>
    </aside>
</form>
