{{-- Form dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@php
    $akunAda = (bool) $petani->user;
    $emailLama = old('email', $petani->user?->email);
    $akunAktif = $akunAda || filled($emailLama);
@endphp
@push('styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/form.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets-admin/js/form.js') }}"></script>
@endpush

<form method="POST" action="{{ $petani->exists ? route('petani.update', $petani) : route('petani.store') }}" class="fm" data-form="petani">
    @csrf
    @if($petani->exists)
        @method('PUT')
    @endif

    <div class="fm-main">
        <section class="fm-sec">
            <header>
                <span class="n">1</span>
                <div><h3>Data diri petani</h3><p>Identitas anggota kelompok tani</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="nama" class="req">Nama lengkap</label>
                    <input class="inp" id="nama" name="nama" value="{{ old('nama', $petani->nama) }}" placeholder="Sesuai KTP" required>
                </div>
                <div class="fld">
                    <label for="nik" class="req">NIK</label>
                    <input class="inp" id="nik" name="nik" value="{{ old('nik', $petani->nik) }}" maxlength="16" inputmode="numeric" placeholder="16 digit angka" required>
                    <div class="infoline"><span>Hanya angka</span><span class="cnt-n" id="nik-hitung">0/16</span></div>
                </div>
                <div class="fld">
                    <label for="no_hp">No. HP</label>
                    <input class="inp" id="no_hp" name="no_hp" value="{{ old('no_hp', $petani->no_hp) }}" inputmode="tel" placeholder="08xxxxxxxxxx">
                </div>
                <div class="fld">
                    <label for="desa">Desa / Kelurahan</label>
                    <input class="inp" id="desa" name="desa" value="{{ old('desa', $petani->desa) }}" placeholder="Nama desa atau kelurahan">
                </div>
            </div>
            <div class="fld" style="margin-top:2px">
                <label for="alamat">Alamat</label>
                <textarea class="inp" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap">{{ old('alamat', $petani->alamat) }}</textarea>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">2</span>
                <div><h3>Akun login</h3><p>Opsional. Agar petani bisa masuk dan melihat kebunnya sendiri</p></div>
            </header>

            <label class="sw">
                <input type="checkbox" id="akun-switch" {{ $akunAktif ? 'checked' : '' }} {{ $akunAda ? 'disabled' : '' }}>
                <span class="tr"></span>
                <span class="tx">
                    <b>{{ $akunAda ? 'Akun login sudah ada' : 'Buatkan akun login untuk petani ini' }}</b>
                    <span>{{ $akunAda ? 'Email dan password bisa diperbarui di bawah ini.' : 'Nyalakan lalu isi email dan password.' }}</span>
                </span>
            </label>

            <div class="box-akun {{ $akunAktif ? '' : 'off' }}" id="akun-box">
                <div class="row2">
                    <div class="fld">
                        <label for="email">Email</label>
                        <input class="inp" type="email" id="email" name="email" value="{{ $emailLama }}" placeholder="nama@email.com" {{ $akunAktif ? '' : 'disabled' }}>
                    </div>
                    <div class="fld">
                        <label for="password">Password</label>
                        <div class="pw">
                            <input class="inp" type="password" id="password" name="password" autocomplete="new-password" {{ $akunAktif ? '' : 'disabled' }}>
                            <button type="button" class="pw-eye" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <div class="kuat"><i id="kuat-bar"></i></div>
                        <span class="hint" id="kuat-label">{{ $akunAda ? 'Kosongkan jika tidak ingin mengubah password' : 'Minimal 6 karakter' }}</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="fm-bar">
            <div class="fm-prog"><span id="fm-prog-t">&nbsp;</span><div class="fm-pbar"><i id="fm-prog-b"></i></div></div>
            <a href="{{ route('petani.index') }}" class="btn sec">Batal</a>
            <button type="submit" class="btn" id="fm-simpan">Simpan petani</button>
        </div>
    </div>

    <aside class="fm-side">
        <div class="fm-prev">
            <div class="pv-top"></div>
            <div class="pv-ic" id="pv-ini">?</div>
            <div class="pv-body">
                <span class="pv-label">PRATINJAU PETANI</span>
                <h3 id="pv-nama">Nama petani</h3>
                <div class="sub" id="pv-desa">Desa belum diisi</div>
                <div class="pv-grid">
                    <div><span>NIK</span><b id="pv-nik">-</b></div>
                    <div><span>No. HP</span><b id="pv-hp">-</b></div>
                </div>
                <ul class="pv-list">
                    <li class="no" id="pv-akun">Tanpa akun login</li>
                </ul>
            </div>
        </div>
        <div class="fm-tips">
            <b>Tips pengisian</b>
            <ul>
                <li>NIK harus 16 digit angka dan tidak boleh sama dengan petani lain.</li>
                <li>Akun login bisa dibuat nanti lewat tombol Ubah.</li>
                <li>Petani hanya bisa melihat kebun miliknya sendiri.</li>
            </ul>
        </div>
    </aside>
</form>
