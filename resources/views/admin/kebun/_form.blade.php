{{-- Form dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@php
    $bm = (int) \App\Models\Pengaturan::ambil('batas_mendekati', 22);
    $bs = (int) \App\Models\Pengaturan::ambil('batas_siap', 25);
@endphp
@push('styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/form.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets-admin/js/form.js') }}"></script>
@endpush

<form method="POST" action="{{ $kebun->exists ? route('kebun.update', $kebun) : route('kebun.store') }}" class="fm"
      data-form="kebun" data-mendekati="{{ $bm }}" data-siap="{{ $bs }}">
    @csrf
    @if($kebun->exists)
        @method('PUT')
    @endif

    <div class="fm-main">
        <section class="fm-sec">
            <header>
                <span class="n">1</span>
                <div><h3>Pemilik &amp; nama kebun</h3><p>Siapa pemiliknya dan apa penanda kebunnya</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="petani_id" class="req">Pemilik (petani)</label>
                    <select class="inp" id="petani_id" name="petani_id" required>
                        <option value="">-- pilih petani --</option>
                        @foreach($daftarPetani as $p)
                            <option value="{{ $p->id }}" @selected(old('petani_id', $kebun->petani_id) == $p->id)>{{ $p->nama }} ({{ $p->nik }})</option>
                        @endforeach
                    </select>
                    @if($daftarPetani->isEmpty())
                        <span class="hint">Belum ada petani. Tambahkan dulu di menu Data Petani.</span>
                    @endif
                </div>
                <div class="fld">
                    <label for="nama_kebun" class="req">Nama / penanda kebun</label>
                    <input class="inp" id="nama_kebun" name="nama_kebun" value="{{ old('nama_kebun', $kebun->nama_kebun) }}" placeholder="Contoh: Kebun Belakang Rumah" required>
                </div>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">2</span>
                <div><h3>Lokasi &amp; luas</h3><p>Di mana kebun berada dan seberapa luas</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="lokasi" class="req">Lokasi</label>
                    <input class="inp" id="lokasi" name="lokasi" value="{{ old('lokasi', $kebun->lokasi) }}" placeholder="Desa, kecamatan" required>
                </div>
                <div class="fld">
                    <label for="luas_ha" class="req">Luas</label>
                    <div class="wrap">
                        <input class="inp" type="number" step="0.01" min="0.01" id="luas_ha" name="luas_ha" value="{{ old('luas_ha', $kebun->luas_ha) }}" placeholder="0,00" required>
                        <span class="suf">ha</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">3</span>
                <div><h3>Tahun tanam &amp; tahap</h3><p>Umur dan status kebun dihitung otomatis dari tahun tanam</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="tahun_tanam" class="req">Tahun tanam</label>
                    <input class="inp" type="number" min="1980" max="{{ now()->year }}" id="tahun_tanam" name="tahun_tanam" value="{{ old('tahun_tanam', $kebun->tahun_tanam) }}" placeholder="{{ now()->year - 20 }}" required>
                    <div class="infoline" id="umur-info">Isi tahun tanam untuk melihat umur kebun</div>
                </div>
                <div class="fld">
                    <label for="tanggal_tanam_ulang">Tanggal tanam ulang <span class="mu" style="font-weight:400">(opsional)</span></label>
                    <input class="inp" type="date" id="tanggal_tanam_ulang" name="tanggal_tanam_ulang" value="{{ old('tanggal_tanam_ulang', $kebun->tanggal_tanam_ulang?->toDateString()) }}">
                    <span class="hint">Isi hanya jika kebun sudah ditanam ulang.</span>
                </div>
                @unless($kebun->exists)
                    <div class="fld">
                        <label for="tahapan_id" class="req">Tahap awal</label>
                        <select class="inp" id="tahapan_id" name="tahapan_id" required>
                            @foreach($daftarTahap as $t)
                                <option value="{{ $t->id }}" @selected(old('tahapan_id', $kebun->tahapan_id) == $t->id)>{{ $t->urutan }}. {{ $t->nama_tahap }}</option>
                            @endforeach
                        </select>
                    </div>
                @endunless
            </div>
        </section>

        <div class="fm-bar">
            <div class="fm-prog"><span id="fm-prog-t">&nbsp;</span><div class="fm-pbar"><i id="fm-prog-b"></i></div></div>
            <a href="{{ $kebun->exists ? route('kebun.show', $kebun) : route('kebun.index') }}" class="btn sec">Batal</a>
            <button type="submit" class="btn" id="fm-simpan">Simpan kebun</button>
        </div>
    </div>

    <aside class="fm-side">
        <div class="fm-prev">
            <div class="pv-top"></div>
            <div class="pv-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19C5 9 11 4 20 4c0 9-5 15-15 15z"/><path d="M5 19l8-8"/></svg></div>
            <div class="pv-body">
                <span class="pv-label">PRATINJAU KEBUN</span>
                <h3 id="pv-nama">Nama kebun</h3>
                <div class="sub" id="pv-pemilik">Pemilik belum dipilih</div>
                <div class="pv-grid">
                    <div><span>Luas</span><b id="pv-luas">-</b></div>
                    <div><span>Tahun tanam</span><b id="pv-tahun">-</b></div>
                    <div><span>Umur</span><b id="pv-umur">-</b></div>
                    <div><span>Tahap</span><b id="pv-tahap">{{ $kebun->exists ? ($kebun->tahapan->nama_tahap ?? '-') : '-' }}</b></div>
                </div>
                <div class="pv-status"><span class="b" id="pv-status">Status belum dihitung</span></div>
            </div>
        </div>
        <div class="fm-tips">
            <b>Aturan status kebun</b>
            <ul>
                <li><b>Normal</b>: di bawah {{ $bm }} tahun</li>
                <li><b>Mendekati replanting</b>: {{ $bm }}&ndash;{{ $bs - 1 }} tahun</li>
                <li><b>Siap replanting</b>: {{ $bs }} tahun ke atas</li>
                <li>Ambang bisa diubah di menu Pengaturan.</li>
            </ul>
        </div>
    </aside>
</form>
