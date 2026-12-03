{{-- Form dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@push('styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/form.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets-admin/js/form.js') }}"></script>
@endpush

<form method="POST" action="{{ $panduan->exists ? route('panduan.update', $panduan) : route('panduan.store') }}" class="fm" data-form="panduan">
    @csrf
    @if($panduan->exists)
        @method('PUT')
    @endif

    <div class="fm-main">
        <section class="fm-sec">
            <header>
                <span class="n">1</span>
                <div><h3>Tahap &amp; urutan</h3><p>Di tahap mana panduan ini tampil</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="tahapan_id" class="req">Tahap</label>
                    <select class="inp" id="tahapan_id" name="tahapan_id" required>
                        <option value="">-- pilih tahap --</option>
                        @foreach($daftarTahap as $t)
                            <option value="{{ $t->id }}" @selected(old('tahapan_id', $panduan->tahapan_id) == $t->id)>{{ $t->urutan }}. {{ $t->nama_tahap }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="fld">
                    <label for="urutan" class="req">Urutan tampil</label>
                    <input class="inp" type="number" min="1" id="urutan" name="urutan" value="{{ old('urutan', $panduan->urutan) }}" required>
                    <span class="hint">Angka kecil tampil lebih dulu dalam satu tahap.</span>
                </div>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">2</span>
                <div><h3>Isi panduan</h3><p>Tulis satu poin per baris, tiap baris menjadi butir bercentang</p></div>
            </header>
            <div class="fld">
                <label for="judul" class="req">Judul panduan</label>
                <input class="inp" id="judul" name="judul" value="{{ old('judul', $panduan->judul) }}" placeholder="Contoh: Dokumen yang disiapkan" required>
            </div>
            <div class="fld">
                <label for="isi" class="req">Isi panduan</label>
                <textarea class="inp" id="isi" name="isi" style="min-height:220px" placeholder="Satu poin per baris&#10;Poin kedua di baris berikutnya" required>{{ old('isi', $panduan->isi) }}</textarea>
                <div class="infoline"><span>Tekan Enter untuk poin baru</span><span class="cnt-n" id="isi-hitung">0 poin</span></div>
            </div>
        </section>

        <section class="fm-sec">
            <header>
                <span class="n">3</span>
                <div><h3>Sumber rujukan</h3><p>Wajib mencantumkan sumber resmi agar panduan bisa dipercaya</p></div>
            </header>
            <div class="row2">
                <div class="fld">
                    <label for="sumber" class="req">Sumber rujukan resmi</label>
                    <input class="inp" id="sumber" name="sumber" value="{{ old('sumber', $panduan->sumber) }}" placeholder="Contoh: Permentan No. 3 Tahun 2022" required>
                </div>
                <div class="fld">
                    <label for="tautan">Tautan ke dokumen <span class="mu" style="font-weight:400">(opsional)</span></label>
                    <input class="inp" type="url" id="tautan" name="tautan" value="{{ old('tautan', $panduan->tautan) }}" placeholder="https://...">
                    <div class="infoline" id="tautan-info">Muncul sebagai tombol &ldquo;Buka sumber&rdquo;</div>
                </div>
            </div>
        </section>

        <div class="fm-bar">
            <div class="fm-prog"><span id="fm-prog-t">&nbsp;</span><div class="fm-pbar"><i id="fm-prog-b"></i></div></div>
            <a href="{{ route('panduan.index') }}" class="btn sec">Batal</a>
            <button type="submit" class="btn" id="fm-simpan">Simpan panduan</button>
        </div>
    </div>

    <aside class="fm-side">
        <div class="fm-prev">
            <div class="pv-card">
                <span class="pv-label">PRATINJAU KARTU PANDUAN</span>
                <div class="mu" style="font-size:12px;margin-bottom:10px">Tahap: <b id="pv-tahap">-</b></div>
                <article class="gcard">
                    <h3 id="pv-judul">Judul panduan</h3>
                    <ul class="checks" id="pv-poin"></ul>
                    <div class="gsrc">
                        <span id="pv-sumber">Sumber: -</span>
                        <a class="lnk" id="pv-link" href="#" target="_blank" rel="noopener noreferrer" hidden>Buka sumber &#8599;</a>
                    </div>
                </article>
            </div>
        </div>
        <div class="fm-tips">
            <b>Panduan penulisan</b>
            <ul>
                <li>Satu baris = satu langkah yang singkat dan jelas.</li>
                <li>Jangan menulis angka dosis dari sumber yang tidak jelas.</li>
                <li>Awalan &ldquo;Sumber:&rdquo; tidak perlu diketik, sudah ditambahkan otomatis.</li>
            </ul>
        </div>
    </aside>
</form>
