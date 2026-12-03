@extends('layouts.admin.app')
@section('title', 'Dashboard')

@section('content')
<div class="head">
    <div>
        <h1>Dashboard</h1>
        <div class="mu">Pantau umur kebun dan tahapan replanting kelompok tani</div>
    </div>
    <a href="{{ route('kebun.create') }}" class="btn">+ Tambah Kebun</a>
</div>

<section class="top3">
    <div class="hero"><b class="sp"></b>
        <div>
            <span class="tag">{{ $perStatus['siap'] ? 'Peringatan' : 'Info' }}</span>
            <h3>{{ $perStatus['siap'] ? $perStatus['siap'].' kebun sudah siap replanting' : 'Belum ada kebun yang siap replanting' }}</h3>
        </div>
        <a href="{{ route('kebun.index', ['status' => 'siap']) }}">Lihat daftar kebun →</a>
    </div>
    <div class="card">
        <div class="mu">Total Petani</div>
        <div class="big">{{ $jumlahPetani }}</div>
        <div class="up">{{ $kebun->count() }} kebun terdaftar</div>
    </div>
    <div class="card">
        <div class="mu">Mendekati Replanting</div>
        <div class="big">{{ $perStatus['mendekati'] }}</div>
        <div class="oren">Umur {{ $batas['mendekati'] }}–{{ $batas['siap'] - 1 }} tahun</div>
    </div>
</section>

<section class="two">
    <div class="card cc">
        <div class="cc-head">
            <h2>Kebun Berdasarkan Rentang Umur</h2>
            <div class="mu">Total {{ $kebun->count() }} kebun &middot; warna batang menunjukkan status</div>
        </div>

        @if($kebun->isEmpty())
            <div class="cc-kosong">Belum ada data kebun untuk ditampilkan.</div>
        @else
            <div class="cv cv-bar"><canvas id="bar" role="img" aria-label="Grafik batang jumlah kebun per rentang umur"></canvas></div>
            <div class="cc-legend">
                <span><i class="sdot g"></i>Normal <small>di bawah {{ $batas['mendekati'] }} th</small></span>
                <span><i class="sdot o"></i>Mendekati <small>{{ $batas['mendekati'] }}&ndash;{{ $batas['siap'] - 1 }} th</small></span>
                <span><i class="sdot r"></i>Siap <small>{{ $batas['siap'] }} th ke atas</small></span>
            </div>
        @endif
    </div>

    <div class="card cc">
        <div class="cc-head">
            <h2>Status Umur Kebun</h2>
            <div class="mu">Sebaran status seluruh kebun &middot; klik daftar untuk menyaring</div>
        </div>

        @if($kebun->isEmpty())
            <div class="cc-kosong">Belum ada data kebun untuk ditampilkan.</div>
        @else
            <div class="cv cv-pie"><canvas id="pie" role="img" aria-label="Grafik donat status umur kebun"></canvas></div>
            @php
                $info = [['normal', 'Normal / aman', 'g'], ['mendekati', 'Mendekati replanting', 'o'], ['siap', 'Siap replanting', 'r']];
            @endphp
            <ul class="st-list" id="st-list">
                @foreach($info as $i => [$kode, $nama, $w])
                    <li data-i="{{ $i }}" tabindex="0" role="button" aria-pressed="true" title="Klik untuk menyembunyikan / menampilkan">
                        <i class="sdot {{ $w }}"></i><span>{{ $nama }}</span><b>{{ $perStatus[$kode] }}</b><em data-pct></em>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>

<section class="card">
    <div class="head" style="align-items:center;margin-bottom:8px">
        <h2>Kebun Siap Replanting</h2>
        <a href="{{ route('laporan.siap') }}" class="btn">Cetak Laporan</a>
    </div>
    <div class="sc">
        <table>
            <thead>
                <tr><th>Kebun</th><th>Pemilik</th><th>Luas</th><th>Tahun Tanam</th><th>Umur</th><th>Tahap</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($siap as $k)
                    <tr>
                        <td><a href="{{ route('kebun.show', $k) }}"><b>{{ $k->nama_kebun }}</b></a></td>
                        <td>{{ $k->petani->nama }}</td>
                        <td>{{ number_format($k->luas_ha, 1, ',', '.') }} ha</td>
                        <td>{{ $k->tahun_tanam }}</td>
                        <td><span class="b r">{{ $k->umur }} th</span></td>
                        <td>{{ $k->tahapan->nama_tahap }}</td>
                        <td><a href="{{ route('kebun.tahap', $k) }}" class="b ok">Update tahap</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="mu" style="text-align:center;padding:24px">Belum ada kebun yang siap replanting.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('styles')
<style>
.cc{display:flex;flex-direction:column;gap:12px}
.cc-head h2{font-size:17px}
.cv-bar{height:300px;margin-top:2px}
.cv-pie{height:250px;margin-top:2px}
.sdot{display:inline-block;width:11px;height:11px;border-radius:50%;flex:none}
.sdot.g{background:#1F9D63}.sdot.o{background:#F97316}.sdot.r{background:#DC2626}
.cc-legend{display:flex;gap:8px 20px;flex-wrap:wrap;font-weight:700;font-size:13px}
.cc-legend span{display:inline-flex;align-items:center;gap:7px}
.cc-legend small{color:var(--mu);font-weight:500}
.cc-kosong{padding:48px 10px;text-align:center;color:var(--mu)}
.st-list{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px}
.st-list li{display:grid;grid-template-columns:auto 1fr auto auto;align-items:center;gap:10px;padding:11px 14px;border-radius:12px;background:var(--chip);cursor:pointer;font-weight:600;transition:transform .15s,opacity .2s,box-shadow .2s;outline:none}
.st-list li:hover{transform:translateX(3px)}
.st-list li:focus-visible{box-shadow:0 0 0 3px rgba(31,157,99,.4)}
.st-list li.off{opacity:.38}
.st-list li.off span{text-decoration:line-through}
.st-list em{font-style:normal;color:var(--mu);font-weight:600;min-width:44px;text-align:right}
.oren{color:#E8680A;font-weight:600}
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    if (typeof Chart === 'undefined') return;
    var barEl = document.getElementById('bar'), pieEl = document.getElementById('pie');
    if (!barEl && !pieEl) return;

    var css = getComputedStyle(document.documentElement);
    var teks = css.getPropertyValue('--tx').trim() || '#0F1F18';
    var redup = css.getPropertyValue('--mu').trim() || '#5B6B63';
    var FONT = '"Plus Jakarta Sans",Inter,system-ui,sans-serif';
    Chart.defaults.color = redup;
    Chart.defaults.font.family = FONT;

    // hijau = normal/aman, oranye = mendekati replanting, merah = siap replanting
    var WARNA = {
        normal:    ['#34C27F', '#168A4F'],
        mendekati: ['#FFB454', '#F97316'],
        siap:      ['#FF7A70', '#DC2626']
    };
    var SOLID = { normal: '#1F9D63', mendekati: '#F97316', siap: '#DC2626' };
    var NAMA = { normal: 'Normal / aman', mendekati: 'Mendekati replanting', siap: 'Siap replanting' };
    var tooltip = {
        backgroundColor: 'rgba(6,30,20,.96)', titleColor: '#fff', bodyColor: '#fff',
        padding: 12, cornerRadius: 12, boxPadding: 5,
        titleFont: { weight: '700' }, bodyFont: { weight: '600' }
    };

    function kotak(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    /* ---------- Grafik batang ---------- */
    if (barEl) {
        var label = @json($rentang['labels']);
        var nilai = @json($rentang['data']);
        var kelompok = ['normal', 'normal', 'normal', 'mendekati', 'siap'];

        function isi(c) {
            var area = c.chart.chartArea;
            var w = WARNA[kelompok[c.dataIndex]];
            if (!area) return w[1];
            var g = c.chart.ctx.createLinearGradient(0, area.bottom, 0, area.top);
            g.addColorStop(0, w[1]);
            g.addColorStop(1, w[0]);
            return g;
        }

        // lajur samar di belakang tiap batang
        var lajur = {
            id: 'lajurBatang',
            beforeDatasetsDraw: function (chart) {
                var c = chart.ctx, a = chart.chartArea;
                c.save();
                c.fillStyle = 'rgba(120,150,135,.10)';
                chart.getDatasetMeta(0).data.forEach(function (b) {
                    kotak(c, b.x - b.width / 2, a.top, b.width, a.bottom - a.top, 12);
                    c.fill();
                });
                c.restore();
            }
        };

        // angka di atas batang
        var angka = {
            id: 'angkaBatang',
            afterDatasetsDraw: function (chart) {
                var c = chart.ctx;
                c.save();
                c.font = '800 14px ' + FONT;
                c.textAlign = 'center';
                c.textBaseline = 'bottom';
                chart.getDatasetMeta(0).data.forEach(function (b, i) {
                    var v = nilai[i];
                    c.globalAlpha = v > 0 ? 1 : 0.4;
                    c.fillStyle = v > 0 ? SOLID[kelompok[i]] : redup;
                    c.fillText(v, b.x, b.y - 8);
                });
                c.restore();
            }
        };

        new Chart(barEl, {
            type: 'bar',
            data: {
                labels: label,
                datasets: [{
                    data: nilai,
                    backgroundColor: isi,
                    hoverBackgroundColor: isi,
                    borderRadius: { topLeft: 12, topRight: 12, bottomLeft: 4, bottomRight: 4 },
                    borderSkipped: false,
                    maxBarThickness: 72
                }]
            },
            options: {
                maintainAspectRatio: false,
                layout: { padding: { top: 24 } },
                animation: {
                    duration: 900,
                    easing: 'easeOutQuart',
                    delay: function (c) { return c.type === 'data' && c.mode === 'default' ? c.dataIndex * 90 : 0; }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: Object.assign({}, tooltip, {
                        displayColors: false,
                        callbacks: {
                            title: function (i) { return 'Umur ' + i[0].label; },
                            label: function (c) { return [c.parsed.y + ' kebun', NAMA[kelompok[c.dataIndex]]]; }
                        }
                    })
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grace: '10%',
                        ticks: { precision: 0, padding: 8 },
                        grid: { color: 'rgba(120,150,135,.16)', drawTicks: false },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { padding: 6, font: { weight: '600' } }
                    }
                }
            },
            plugins: [lajur, angka]
        });
    }

    /* ---------- Grafik donat ---------- */
    if (pieEl) {
        var kode = ['normal', 'mendekati', 'siap'];
        var data = [{{ $perStatus['normal'] }}, {{ $perStatus['mendekati'] }}, {{ $perStatus['siap'] }}];
        var total = data.reduce(function (a, b) { return a + b; }, 0);

        // angka total di tengah donat
        var tengah = {
            id: 'teksTengah',
            afterDraw: function (chart) {
                var a = chart.chartArea;
                var cx = (a.left + a.right) / 2, cy = (a.top + a.bottom) / 2;
                var tampil = 0;
                chart.data.datasets[0].data.forEach(function (v, i) { if (chart.getDataVisibility(i)) tampil += v; });
                var c = chart.ctx;
                c.save();
                c.textAlign = 'center';
                c.textBaseline = 'middle';
                c.fillStyle = teks;
                c.font = '800 36px ' + FONT;
                c.fillText(tampil, cx, cy - 8);
                c.fillStyle = redup;
                c.font = '600 13px ' + FONT;
                c.fillText('kebun', cx, cy + 19);
                c.restore();
            }
        };

        var donat = new Chart(pieEl, {
            type: 'doughnut',
            data: {
                labels: kode.map(function (k) { return NAMA[k]; }),
                datasets: [{
                    data: data,
                    backgroundColor: kode.map(function (k) { return SOLID[k]; }),
                    borderWidth: 0,
                    spacing: 4,
                    borderRadius: 10,
                    hoverOffset: 8
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '74%',
                animation: { animateRotate: true, animateScale: true, duration: 1100, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: Object.assign({}, tooltip, {
                        callbacks: {
                            label: function (c) {
                                var p = total ? Math.round(c.parsed / total * 100) : 0;
                                return ' ' + c.parsed + ' kebun (' + p + '%)';
                            }
                        }
                    })
                }
            },
            plugins: [tengah]
        });

        // daftar status: persentase + klik untuk menyaring
        var daftar = document.getElementById('st-list');
        if (daftar) {
            Array.prototype.forEach.call(daftar.querySelectorAll('li'), function (li) {
                var i = parseInt(li.getAttribute('data-i'), 10);
                var pct = li.querySelector('[data-pct]');
                if (pct) pct.textContent = (total ? Math.round(data[i] / total * 100) : 0) + '%';
                function ubah() {
                    donat.toggleDataVisibility(i);
                    donat.update();
                    var tampil = donat.getDataVisibility(i);
                    li.classList.toggle('off', !tampil);
                    li.setAttribute('aria-pressed', tampil ? 'true' : 'false');
                }
                li.addEventListener('click', ubah);
                li.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); ubah(); }
                });
            });
        }
    }
})();
</script>
@endpush
