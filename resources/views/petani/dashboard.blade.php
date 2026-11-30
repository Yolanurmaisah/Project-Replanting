@extends('layouts.petani.app')
@section('title', 'Dashboard')

@section('content')
@php
    $pengguna = auth()->user();
    $namaDepan = explode(' ', trim($pengguna->name))[0];
    $kelas = ['normal' => 'ok', 'mendekati' => 'w', 'siap' => 'r'];

    $jumlah = $kebun->count();
    $luas = (float) $kebun->sum('luas_ha');
    $siapCount = $kebun->filter(fn ($k) => $k->status_umur === 'siap')->count();
    $dekatCount = $kebun->filter(fn ($k) => $k->status_umur === 'mendekati')->count();

    $totalTahap = max(1, $daftarTahap->count());
    $urutanUtama = $kebunUtama ? ($daftarTahap->firstWhere('id', $kebunUtama->tahapan_id)?->urutan ?? 1) : 1;
    $tahapKebun = $kebun->pluck('tahapan_id')->unique()->values()->all();
    $tahapAwal = $kebunUtama ? $kebunUtama->tahapan_id : ($daftarTahap->first()->id ?? 0);

    // ---- Pesan slideshow (setiap pesan dipasangkan dengan satu foto) ----
    $pesan = [];
    $pesan[] = ['h' => 'Selamat Datang, '.$namaDepan.' — Pemantauan & Panduan Replanting Kelapa Sawit', 'p' => null, 'cta' => null];
    if ($jumlah === 0) {
        $pesan[] = ['h' => 'Belum ada kebun terdaftar atas nama Anda', 'p' => 'Hubungi admin kelompok tani agar kebun Anda didaftarkan.', 'cta' => ['Lihat kontak admin', 'kontak', null, null]];
    } elseif ($siapCount) {
        $pesan[] = ['h' => $siapCount.' kebun Anda sudah siap replanting', 'p' => 'Mulai siapkan berkas pengajuan PSR bersama kelompok tani.', 'cta' => ['Lihat kebun', 'kebun', 'siap', null]];
    } elseif ($dekatCount) {
        $pesan[] = ['h' => $dekatCount.' kebun Anda mendekati masa replanting', 'p' => 'Saatnya menyiapkan dokumen dan keanggotaan kelompok tani.', 'cta' => ['Lihat kebun', 'kebun', 'mendekati', null]];
    } else {
        $pesan[] = ['h' => 'Semua kebun Anda dalam kondisi normal', 'p' => 'Terus pantau umur kebun Anda di ReSawit.', 'cta' => ['Lihat kebun', 'kebun', 'semua', null]];
    }
    $pesan[] = $kebunUtama
        ? ['h' => 'Panduan tahap '.$kebunUtama->tahapan->nama_tahap.' sudah tersedia', 'p' => 'Dirangkum dari rujukan resmi, lengkap dengan tautan sumbernya.', 'cta' => ['Baca panduan', 'panduan', null, $kebunUtama->tahapan_id]]
        : ['h' => 'Kenali alur '.$totalTahap.' tahap replanting', 'p' => 'Dari pengajuan sampai pemeliharaan tanaman muda.', 'cta' => ['Baca panduan', 'panduan', null, $tahapAwal]];
    $pesan[] = ['h' => $belumDibaca ? $belumDibaca.' notifikasi belum Anda baca' : 'Tidak ada notifikasi baru', 'p' => $belumDibaca ? 'Cek peringatan umur kebun dan perubahan tahap replanting.' : 'Anda akan diberi tahu saat kebun mendekati masa replanting.', 'cta' => ['Buka notifikasi', 'notifikasi', null, null]];
    $pesan[] = ['h' => 'Butuh bantuan? Hubungi Admin Kelompok Tani', 'p' => 'Untuk pendataan kebun, pengajuan PSR, atau bantuan akun.', 'cta' => ['Lihat kontak', 'kontak', null, null]];

    $fotoSlide = collect($slideFoto);
    $jmlSlide = $fotoSlide->isEmpty() ? count($pesan) : min(8, max($fotoSlide->count(), count($pesan)));

    // ---- Isi checklist rekomendasi ----
    if (! $kebunUtama) {
        $kunci = 'kosong';
        $butir = ['Hubungi admin kelompok tani agar kebun Anda didaftarkan di ReSawit', 'Siapkan KTP elektronik dan KK untuk keperluan pendataan'];
    } elseif ($urutanUtama > 1 && $panduanTips->isNotEmpty()) {
        $kunci = 'tahap'.$urutanUtama;
        $butir = array_slice($panduanTips->first()->poin, 0, 4);
    } elseif ($kebunUtama->status_umur === 'siap') {
        $kunci = 'siap';
        $butir = [
            'Hubungi pengurus kelompok tani untuk memulai pengajuan PSR',
            'Siapkan KTP, KK, dan bukti legalitas lahan (SHM atau surat penguasaan fisik)',
            'Pastikan kebun tidak berada di kawasan hutan atau lahan HGU',
            'Konsultasikan teknik tumbang serempak dan jadwal penumbangan dengan penyuluh',
        ];
    } elseif ($kebunUtama->status_umur === 'mendekati') {
        $kunci = 'mendekati';
        $butir = [
            'Pastikan Anda sudah menjadi anggota kelompok tani atau koperasi',
            'Mulai kumpulkan KTP, KK, dan bukti legalitas lahan',
            'Catat hasil panen kebun sebagai bukti produktivitas',
            'Baca panduan tahap Pengajuan',
        ];
    } else {
        $kunci = 'normal';
        $butir = [
            'Pantau umur kebun di ReSawit secara berkala',
            'Pastikan data kebun (luas dan tahun tanam) sudah benar',
            'Baca alur 6 tahap replanting agar siap saat waktunya tiba',
        ];
    }

    $ikonNotif = ['siap' => ['r', '!'], 'mendekati' => ['w', '!'], 'tahap' => ['ok', '✓']];
@endphp

@include('partials.palm-symbol')

{{-- ============================================================ --}}
{{-- BERANDA                                                       --}}
{{-- ============================================================ --}}
<div id="beranda" class="blk">

    {{-- ---------- Slideshow foto ---------- --}}
    <section class="hero-car rv" id="carousel" aria-roledescription="carousel" aria-label="Sorotan">
        <div class="bg">@include('partials.kebun-scene')</div>

        <div class="slides">
            @for($i = 0; $i < $jmlSlide; $i++)
                @php
                    $m = $pesan[$i % count($pesan)];
                    $f = $fotoSlide->isEmpty() ? null : $fotoSlide[$i % $fotoSlide->count()];
                @endphp
                <div class="slide {{ $i === 0 ? 'on' : '' }}">
                    <div class="slide-bg">
                        @if($f)<div class="photo" style="background-image:url('{{ $f }}')"></div>@endif
                    </div>
                    <div class="slide-txt">
                        <h2>{{ $m['h'] }}</h2>
                        @if($m['p'])<p>{{ $m['p'] }}</p>@endif
                        @if($m['cta'])
                            <a class="cta" href="#{{ $m['cta'][1] }}" data-goto="{{ $m['cta'][1] }}"
                               @if($m['cta'][2]) data-filter="{{ $m['cta'][2] }}" @endif
                               @if($m['cta'][3]) data-tahap="{{ $m['cta'][3] }}" @endif>{{ $m['cta'][0] }}</a>
                        @endif
                    </div>
                </div>
            @endfor
        </div>

        <button type="button" class="car-nav prev" aria-label="Slide sebelumnya">&#8249;</button>
        <button type="button" class="car-nav next" aria-label="Slide berikutnya">&#8250;</button>
        <div class="car-dots" role="tablist" aria-label="Pilih slide"></div>
    </section>

    {{-- ---------- Kartu ringkasan ---------- --}}
    <section class="stats rv">
        <a href="#kebun" data-goto="kebun" data-filter="siap" class="stat dark">
            <div class="st-row">
                <span class="n"><span class="count" data-to="{{ $siapCount }}">{{ $siapCount }}</span></span>
                @if($siapCount)<span class="tag">Peringatan</span>@endif
            </div>
            <div class="lbl">Kebun Siap Replanting</div>
        </a>
        <a href="#kebun" data-goto="kebun" data-filter="semua" class="stat">
            <div class="st-row"><span class="n"><span class="count" data-to="{{ $jumlah }}">{{ $jumlah }}</span></span></div>
            <div class="lbl">Jumlah Kebun Terdaftar</div>
        </a>
        <div class="stat">
            <div class="st-row"><span class="n"><span class="count" data-to="{{ number_format($luas, 1, '.', '') }}" data-dec="1">{{ number_format($luas, 1, ',', '.') }}</span> <small>Hektare</small></span></div>
            <div class="lbl">Total Luas</div>
        </div>
    </section>

    {{-- ---------- Alur tahap ---------- --}}
    <section class="card rv">
        <div class="sec-head">
            <h2 class="sec-title">Alur {{ $totalTahap }} Tahapan Replanting</h2>
            @if($jumlah > 1)
                <div class="chips" id="flow-tabs" role="group" aria-label="Pilih kebun">
                    @foreach($kebun as $k)
                        @php $u = $daftarTahap->firstWhere('id', $k->tahapan_id)?->urutan ?? 1; @endphp
                        <button type="button" class="chip {{ $kebunUtama && $k->id === $kebunUtama->id ? 'on' : '' }}" data-urutan="{{ $u }}">{{ $k->nama_kebun }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        <ol class="flow" id="flow" style="--n: {{ $totalTahap }}" data-aktif="{{ $kebunUtama ? $urutanUtama : 0 }}">
            @foreach($daftarTahap as $t)
                <li data-urutan="{{ $t->urutan }}" data-id="{{ $t->id }}" data-nama="{{ $t->nama_tahap }}" data-desk="{{ $t->deskripsi }}">
                    <button type="button" class="dot" aria-label="Tahap {{ $t->urutan }}: {{ $t->nama_tahap }}">{{ $t->urutan }}</button>
                    <span class="nm">{{ $t->nama_tahap }}</span>
                </li>
            @endforeach
        </ol>

        <div class="flow-info" aria-live="polite">
            <div>
                <b id="fi-nama">&nbsp;</b>
                <div class="mu" id="fi-desk"></div>
            </div>
            <a id="fi-link" class="btn sec sm" href="#panduan" data-goto="panduan" data-tahap="{{ $tahapAwal }}">Baca panduan tahap ini &rarr;</a>
        </div>
    </section>

    {{-- ---------- Rekomendasi & checklist ---------- --}}
    <section class="card rv">
        <div class="sec-head">
            <h2 class="sec-title">Rekomendasi &amp; Checklist</h2>
            <span class="mu" id="cek-ringkas"></span>
        </div>
        <p class="mu" style="margin:0 0 14px">
            @if($kebunUtama)
                Langkah yang disarankan untuk <b>{{ $kebunUtama->nama_kebun }}</b>
                ({{ strtolower($kebunUtama->status_label) }}, tahap {{ $kebunUtama->tahapan->nama_tahap }}):
            @else
                Langkah awal yang disarankan:
            @endif
        </p>
        <div class="bar plain"><i id="cek-bar" style="--w:0%"></i></div>
        <div class="chk-list">
            @foreach($butir as $teks)
                <label class="chk">
                    <input type="checkbox" class="chk-in" data-key="resawit:cek:{{ $pengguna->id }}:{{ $kunci }}:{{ substr(md5($teks), 0, 8) }}">
                    <span class="box" aria-hidden="true"></span>
                    <span class="txt">{{ $teks }}</span>
                </label>
            @endforeach
        </div>
        <div style="margin-top:14px">
            <a class="btn sec sm" href="#panduan" data-goto="panduan" data-tahap="{{ $tahapAwal }}">Buka panduan lengkap &rarr;</a>
        </div>
    </section>
</div>

{{-- ============================================================ --}}
{{-- KEBUN SAYA                                                    --}}
{{-- ============================================================ --}}
<section id="kebun" class="blk rv">
    <div class="sec-head">
        <div>
            <h2 class="sec-title">Kebun Saya</h2>
            <div class="mu">Klik kartu untuk melihat detail, riwayat, dan panduan tanpa pindah halaman</div>
        </div>
        @if($jumlah > 1)
            <div class="chips" id="kb-filter" role="group" aria-label="Filter kebun">
                <button type="button" class="chip on" data-f="semua">Semua</button>
                <button type="button" class="chip" data-f="normal">Normal</button>
                <button type="button" class="chip" data-f="mendekati">Mendekati</button>
                <button type="button" class="chip" data-f="siap">Siap</button>
            </div>
        @endif
    </div>

    @if($jumlah === 0)
        <div class="card mu">Belum ada kebun yang terdaftar atas nama Anda. Hubungi admin kelompok tani.</div>
    @else
        <div class="kb-grid" id="kb-grid">
            @foreach($kebun as $k)
                @php
                    $urutan = $daftarTahap->firstWhere('id', $k->tahapan_id)?->urutan ?? 1;
                    $pct = round($urutan / $totalTahap * 100);
                    $foto = $k->riwayat->whereNotNull('foto')->first()?->foto;
                @endphp
                <article class="kbc" data-status="{{ $k->status_umur }}">
                    <div class="kbc-img {{ $foto ? '' : 'ph' }}">
                        @if($foto)
                            <img src="{{ asset('storage/'.$foto) }}" alt="Foto {{ $k->nama_kebun }}" loading="lazy">
                        @else
                            <svg viewBox="0 0 200 300" preserveAspectRatio="xMidYMax meet" style="color:#1f6b3c" aria-hidden="true"><use href="#palm"/></svg>
                        @endif
                    </div>
                    <div class="kbc-body">
                        <div class="kbc-top">
                            <h3>{{ $k->nama_kebun }}</h3>
                            <span class="b {{ $kelas[$k->status_umur] }}">{{ $k->status_label }}</span>
                        </div>
                        <div class="kv">
                            <div><span>Umur</span><b>{{ $k->umur }} tahun</b></div>
                            <div><span>Luas</span><b>{{ number_format($k->luas_ha, 1, ',', '.') }} ha</b></div>
                            <div><span>Tahap</span><b>{{ $k->tahapan->nama_tahap }} ({{ $urutan }}/{{ $totalTahap }})</b></div>
                        </div>
                        <div class="bar" title="Kemajuan tahap replanting"><i style="--w: {{ $pct }}%"></i></div>
                        <a class="cta-btn" href="{{ route('kebun.show', $k) }}" data-modal="kebun-{{ $k->id }}">Lihat Detail &amp; Panduan <span aria-hidden="true">&rarr;</span></a>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="mu" id="kb-kosong" hidden>Tidak ada kebun dengan status ini.</p>
    @endif
</section>

{{-- ============================================================ --}}
{{-- PANDUAN REPLANTING (tab per tahap)                            --}}
{{-- ============================================================ --}}
<section id="panduan" class="blk rv">
    <div class="sec-head">
        <div>
            <h2 class="sec-title">Panduan Replanting</h2>
            <div class="mu">Dirangkum dari rujukan resmi. Setiap panduan mencantumkan sumber dan tautannya.</div>
        </div>
    </div>

    <div class="card">
        <div class="ptabs" role="tablist" aria-label="Tahap replanting">
            @foreach($daftarTahap as $t)
                <button type="button" class="ptab {{ $t->id === $tahapAwal ? 'on' : '' }}" role="tab" data-tahap="{{ $t->id }}">
                    <span class="no">{{ $t->urutan }}</span>
                    <span class="nm">{{ $t->nama_tahap }}</span>
                    @if(in_array($t->id, $tahapKebun))<i class="mark" title="Tahap kebun Anda"></i>@endif
                </button>
            @endforeach
        </div>

        @foreach($daftarTahap as $t)
            <div class="ppanel {{ $t->id === $tahapAwal ? 'on' : '' }}" role="tabpanel" data-tahap="{{ $t->id }}">
                <div class="tahap-head">
                    <div class="no">{{ $t->urutan }}</div>
                    <div>
                        <h2>{{ $t->nama_tahap }}</h2>
                        @if($t->deskripsi)<div class="mu">{{ $t->deskripsi }}</div>@endif
                    </div>
                    @if(in_array($t->id, $tahapKebun))
                        <span class="b ok" style="margin-left:auto">Tahap kebun Anda</span>
                    @endif
                </div>
                @include('panduan._kartu', ['panduan' => $t->panduan])
            </div>
        @endforeach

        <div class="rujukan">
            <h3>Daftar rujukan</h3>
            @if($rujukan->isEmpty())
                <div class="mu">Belum ada rujukan bertautan.</div>
            @else
                <ol class="reflist">
                    @foreach($rujukan as $r)
                        <li><a href="{{ $r->tautan }}" target="_blank" rel="noopener noreferrer">{{ $r->sumber_bersih }}</a></li>
                    @endforeach
                </ol>
            @endif
            <p class="hint" style="margin:12px 0 0">Panduan ini ringkasan untuk membantu pekebun, bukan pengganti peraturan. Konfirmasi ke Dinas Perkebunan kabupaten Anda sebelum bertindak.</p>
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- NOTIFIKASI                                                    --}}
{{-- ============================================================ --}}
<section id="notifikasi" class="blk rv">
    <div class="sec-head">
        <div>
            <h2 class="sec-title">Notifikasi</h2>
            <div class="mu">Peringatan umur kebun dan perubahan tahap replanting</div>
        </div>
        <button type="button" class="btn sec sm" id="baca-semua" data-url="{{ route('notifikasi.baca-semua') }}" {{ $belumDibaca ? '' : 'hidden' }}>Tandai semua dibaca</button>
    </div>

    <div class="card">
        @forelse($notifikasi as $n)
            @php [$kn, $ik] = $ikonNotif[$n->jenis]; @endphp
            <div class="nl2 {{ $n->sudah_dibaca ? '' : 'baru' }}">
                <span class="ni {{ $kn }}">{{ $ik }}</span>
                <div class="nt">
                    <b>{{ $n->judul }}</b>
                    <span>{{ $n->pesan }}</span>
                    <small>{{ $n->created_at->locale('id')->diffForHumans() }}</small>
                </div>
                <div class="nacts">
                    @if($n->kebun_id && $kebun->contains('id', $n->kebun_id))
                        <a href="{{ route('kebun.show', $n->kebun_id) }}" class="btn sec sm" data-modal="kebun-{{ $n->kebun_id }}">Lihat kebun</a>
                    @endif
                    @unless($n->sudah_dibaca)
                        <button type="button" class="btn sec sm" data-baca="{{ route('notifikasi.baca', $n) }}">Tandai dibaca</button>
                    @endunless
                </div>
            </div>
        @empty
            <div class="mu" style="padding:18px 0;text-align:center">Belum ada notifikasi.</div>
        @endforelse
    </div>
</section>

{{-- ============================================================ --}}
{{-- KONTAK                                                        --}}
{{-- ============================================================ --}}
<section id="kontak" class="blk rv">
    <div class="card contact">
        <div>
            <h2 class="sec-title" style="margin-bottom:4px">Hubungi Kelompok Tani</h2>
            <div class="mu">Kontak admin untuk pendataan kebun, pengajuan PSR, atau bantuan akun.</div>
        </div>
        <div class="contact-list">
            @forelse($admins as $a)
                <div class="ct">
                    <span class="av">@if($a->foto_url)<img src="{{ $a->foto_url }}" alt="">@else{{ $a->inisial }}@endif</span>
                    <div>
                        <b>{{ $a->name }}</b>
                        <div class="mu">Admin Kelompok Tani</div>
                        <div>{{ $a->email }}</div>
                    </div>
                </div>
            @empty
                <div class="mu">Kontak admin belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============================================================ --}}
{{-- JENDELA DETAIL KEBUN (tanpa pindah halaman)                   --}}
{{-- ============================================================ --}}
@foreach($kebun as $k)
    @php $tp = $daftarTahap->firstWhere('id', $k->tahapan_id); @endphp
    <dialog class="kmodal" id="kebun-{{ $k->id }}" aria-labelledby="kj-{{ $k->id }}">
        <div class="km-head">
            <div>
                <h2 id="kj-{{ $k->id }}">{{ $k->nama_kebun }}</h2>
                <span class="b {{ $kelas[$k->status_umur] }}">{{ $k->status_label }}</span>
            </div>
            <button type="button" class="km-x" data-close aria-label="Tutup">&times;</button>
        </div>
        <div class="km-body">
            <h3>Posisi tahap replanting</h3>
            @include('panduan._stepper', ['daftarTahap' => $daftarTahap, 'aktif' => [$k->tahapan_id]])

            <div class="two-eq" style="margin-top:22px">
                <div>
                    <h3>Informasi kebun</h3>
                    <div class="kv">
                        <div><span>Lokasi</span><b>{{ $k->lokasi }}</b></div>
                        <div><span>Luas</span><b>{{ number_format($k->luas_ha, 2, ',', '.') }} ha</b></div>
                        <div><span>Tahun tanam</span><b>{{ $k->tahun_tanam }}</b></div>
                        @if($k->tanggal_tanam_ulang)
                            <div><span>Tanggal tanam ulang</span><b>{{ $k->tanggal_tanam_ulang->format('d-m-Y') }}</b></div>
                        @endif
                        <div><span>Umur</span><b>{{ $k->umur }} tahun</b></div>
                        <div><span>Tahap saat ini</span><b>{{ $k->tahapan->nama_tahap }}</b></div>
                    </div>
                </div>
                <div>
                    <h3>Panduan: {{ $k->tahapan->nama_tahap }}</h3>
                    @include('panduan._kartu', ['panduan' => $tp ? $tp->panduan : collect()])
                </div>
            </div>

            <h3 style="margin-top:22px">Riwayat tahap</h3>
            <div class="sc">
                <table>
                    <thead><tr><th>Tanggal</th><th>Tahap</th><th>Catatan</th><th>Foto</th></tr></thead>
                    <tbody>
                        @forelse($k->riwayat as $r)
                            <tr>
                                <td>{{ $r->tanggal->format('d-m-Y') }}</td>
                                <td><span class="b ok">{{ $r->tahapan->nama_tahap }}</span></td>
                                <td>{{ $r->catatan ?: '-' }}</td>
                                <td>@if($r->foto)<a href="{{ asset('storage/'.$r->foto) }}" target="_blank" rel="noopener" class="b">Lihat foto</a>@else - @endif</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="mu" style="text-align:center;padding:20px">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="acts" style="justify-content:flex-end;margin-top:18px">
                <a href="#panduan" class="btn sec" data-goto="panduan" data-tahap="{{ $k->tahapan_id }}">Buka panduan lengkap</a>
                <button type="button" class="btn" data-close>Tutup</button>
            </div>
        </div>
    </dialog>
@endforeach
@endsection
