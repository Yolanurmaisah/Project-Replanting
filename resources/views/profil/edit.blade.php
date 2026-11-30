@extends(auth()->user()->isAdmin() ? 'layouts.admin.app' : 'layouts.petani.app')
@section('title', 'Profil Saya')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/profil.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets-admin/js/profil.js') }}"></script>
@endpush

@section('content')
@php
    $admin = $pengguna->isAdmin();
    $tabAwal = ($errors->has('password') || $errors->has('password_lama')) ? 'keamanan' : 'akun';

    // Kelengkapan profil
    $cek = [
        ['Foto profil', (bool) $pengguna->foto],
        ['Nama', filled($pengguna->name)],
        ['Email', filled($pengguna->email)],
    ];
    if (! $admin) {
        $cek[] = ['No. HP', filled($petani?->no_hp)];
        $cek[] = ['Desa', filled($petani?->desa)];
    }
    $persen = (int) round(collect($cek)->filter(fn ($c) => $c[1])->count() / count($cek) * 100);
    $kurang = collect($cek)->reject(fn ($c) => $c[1])->pluck(0)->all();

    $nikSamar = $petani && $petani->nik ? str_repeat('•', max(0, strlen($petani->nik) - 4)).substr($petani->nik, -4) : '-';
@endphp

<div class="head">
    <div>
        <h1>Profil Saya</h1>
        <div class="mu">Kelola data akun, foto profil, dan keamanan Anda</div>
    </div>
</div>

<div class="pf">
    {{-- ================= KARTU RINGKASAN ================= --}}
    <aside class="pf-side">
        <div class="pf-card">
            <div class="pf-banner" aria-hidden="true"></div>

            <div class="pf-avatar">
                <div class="pf-av-img" id="pf-av-img">
                    @if($pengguna->foto_url)
                        <img src="{{ $pengguna->foto_url }}" alt="Foto profil">
                    @else
                        <span>{{ $pengguna->inisial }}</span>
                    @endif
                </div>
                <label for="foto" class="pf-cam" title="Ganti foto profil">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
                    <span class="sr">Ganti foto profil</span>
                </label>
            </div>

            <div class="pf-ident">
                <h2>{{ $pengguna->name }}</h2>
                <span class="b {{ $admin ? 'ok' : '' }}">{{ $admin ? 'Admin / Pengurus' : 'Petani' }}</span>
                <div class="pf-mail">{{ $pengguna->email }}</div>
            </div>

            <div class="pf-stats">
                @if($admin)
                    <div><b>{{ $ringkasan['petani'] }}</b><span>Petani</span></div>
                    <div><b>{{ $ringkasan['kebun'] }}</b><span>Kebun</span></div>
                @else
                    <div><b>{{ $ringkasan['kebun'] }}</b><span>Kebun</span></div>
                    <div><b>{{ number_format($ringkasan['luas'], 1, ',', '.') }}</b><span>Hektare</span></div>
                @endif
            </div>

            <div class="pf-lengkap">
                <div class="pf-lengkap-top">
                    <span>Kelengkapan profil</span>
                    <b>{{ $persen }}%</b>
                </div>
                <div class="pf-bar"><i style="--w: {{ $persen }}%"></i></div>
                @if($kurang)
                    <p class="hint" style="margin:10px 0 0">Lengkapi: {{ implode(', ', $kurang) }}.</p>
                @else
                    <p class="hint" style="margin:10px 0 0;color:var(--okc);font-weight:600">Profil Anda sudah lengkap. 🎉</p>
                @endif
            </div>

            <div class="kv pf-meta">
                <div><span>Bergabung</span><b>{{ $pengguna->created_at->locale('id')->translatedFormat('d F Y') }}</b></div>
                <div><span>Diperbarui</span><b>{{ $pengguna->updated_at->locale('id')->diffForHumans() }}</b></div>
            </div>
        </div>
    </aside>

    {{-- ================= FORM ================= --}}
    <div class="pf-main">
        <div class="pf-tabs" role="tablist" aria-label="Bagian profil">
            <button type="button" class="pf-tab" role="tab" data-tab="akun">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                Data Akun
            </button>
            <button type="button" class="pf-tab" role="tab" data-tab="keamanan">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                Keamanan
            </button>
        </div>

        <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="pf-form" id="form-profil"
              data-tab-awal="{{ $tabAwal }}" data-ada-error="{{ $errors->any() ? '1' : '0' }}">
            @csrf
            @method('PUT')
            <input type="file" id="foto" name="foto" class="sr" accept="image/png,image/jpeg,image/webp">

            {{-- ---------- Tab: Data Akun ---------- --}}
            <div class="pf-pane" data-pane="akun" role="tabpanel">
                <h3 class="pf-h">Foto profil</h3>
                <label for="foto" class="drop" id="drop">
                    <span class="drop-ic">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V5M7 9l5-5 5 5"/><path d="M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
                    </span>
                    <span class="drop-t">
                        <b>Tarik &amp; lepas foto ke sini</b>
                        <span>atau klik untuk memilih dari perangkat</span>
                        <small id="foto-nama">JPG, PNG, atau WEBP &middot; maksimal 2 MB</small>
                    </span>
                </label>
                <div class="pf-fmsg" id="foto-pesan" role="alert" hidden></div>
                <div class="pf-fact">
                    <button type="button" class="btn sec sm" id="foto-batal" hidden>Batalkan pilihan</button>
                    @if($pengguna->foto)
                        <button type="submit" form="hapus-foto" class="btn danger sm" onclick="return confirm('Hapus foto profil?')">Hapus foto saat ini</button>
                    @endif
                </div>

                <hr class="sep">

                <h3 class="pf-h">Informasi akun</h3>
                <div class="row2">
                    <div class="fld">
                        <label for="name">Nama lengkap</label>
                        <input class="inp" id="name" name="name" value="{{ old('name', $pengguna->name) }}" {{ $admin ? 'required' : 'readonly' }}>
                        @unless($admin)
                            <span class="hint">🔒 Nama petani diubah oleh admin lewat menu Data Petani.</span>
                        @endunless
                    </div>
                    <div class="fld">
                        <label for="email">Email (untuk login)</label>
                        <input class="inp" type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required>
                    </div>
                </div>

                @if(! $admin && $petani)
                    <hr class="sep">
                    <h3 class="pf-h">Data petani <span class="mu" style="font-weight:400">(dikelola admin)</span></h3>
                    <div class="pf-info">
                        <div><span>NIK</span><b>{{ $nikSamar }}</b></div>
                        <div><span>No. HP</span><b>{{ $petani->no_hp ?: '-' }}</b></div>
                        <div><span>Desa / Kelurahan</span><b>{{ $petani->desa ?: '-' }}</b></div>
                        <div class="lebar"><span>Alamat</span><b>{{ $petani->alamat ?: '-' }}</b></div>
                    </div>
                    <p class="hint" style="margin:10px 0 0">Data di atas tidak bisa diubah sendiri. Hubungi admin kelompok tani bila ada yang keliru.</p>
                @endif
            </div>

            {{-- ---------- Tab: Keamanan ---------- --}}
            <div class="pf-pane" data-pane="keamanan" role="tabpanel">
                <h3 class="pf-h">Ganti password</h3>
                <p class="hint" style="margin:0 0 16px">Kosongkan semua kolom di bawah jika Anda tidak ingin mengubah password.</p>

                <div class="fld">
                    <label for="password_lama">Password saat ini</label>
                    <div class="pw">
                        <input class="inp" type="password" id="password_lama" name="password_lama" autocomplete="current-password">
                        <button type="button" class="pw-eye" data-target="password_lama" aria-label="Tampilkan password" aria-pressed="false">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                        </button>
                    </div>
                </div>

                <div class="row2">
                    <div class="fld">
                        <label for="password">Password baru</label>
                        <div class="pw">
                            <input class="inp" type="password" id="password" name="password" autocomplete="new-password">
                            <button type="button" class="pw-eye" data-target="password" aria-label="Tampilkan password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <div class="kuat"><i id="kuat-bar"></i></div>
                        <span class="hint" id="kuat-label">Minimal 6 karakter</span>
                    </div>
                    <div class="fld">
                        <label for="password_confirmation">Ulangi password baru</label>
                        <div class="pw">
                            <input class="inp" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                            <button type="button" class="pw-eye" data-target="password_confirmation" aria-label="Tampilkan password" aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                            </button>
                        </div>
                        <span class="hint" id="cocok">&nbsp;</span>
                    </div>
                </div>

                <div class="pf-tips">
                    <b>Tips password yang aman</b>
                    <ul>
                        <li>Gunakan minimal 8 karakter, makin panjang makin baik.</li>
                        <li>Gabungkan huruf besar, huruf kecil, angka, dan simbol.</li>
                        <li>Jangan memakai tanggal lahir atau nomor HP.</li>
                    </ul>
                </div>
            </div>

            <div class="pf-actions">
                <button type="submit" class="btn" id="btn-simpan">Simpan perubahan</button>
                <a href="{{ route('dashboard') }}" class="btn sec">Batal</a>
                <span class="hint" id="status-ubah">Belum ada perubahan</span>
            </div>
        </form>

        <form id="hapus-foto" method="POST" action="{{ route('profil.foto.hapus') }}">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection
