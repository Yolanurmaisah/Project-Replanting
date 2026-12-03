(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var form = $('.fm');
    if (!form) return;
    var jenis = form.getAttribute('data-form');

    function nilai(sel) { var e = $(sel, form); return e ? e.value.trim() : ''; }
    function teksPilihan(sel) {
        var e = $(sel, form);
        return e && e.selectedIndex >= 0 ? e.options[e.selectedIndex].text : '';
    }
    function isi(id, teks) { var e = document.getElementById(id); if (e) e.textContent = teks; }
    function inisial(n) {
        var p = (n || '').trim().split(/\s+/).filter(Boolean).slice(0, 2);
        return p.length ? p.map(function (w) { return w.charAt(0); }).join('').toUpperCase() : '?';
    }

    /* ---------- Kelengkapan kolom wajib ---------- */
    var segarkanModul = null;
    function progres() {
        var wajib = $$('[required]', form).filter(function (el) { return !el.disabled && el.offsetParent !== null; });
        var terisi = wajib.filter(function (el) { return el.value.trim() !== ''; }).length;
        var persen = wajib.length ? Math.round(terisi / wajib.length * 100) : 100;
        isi('fm-prog-t', terisi + ' dari ' + wajib.length + ' kolom wajib terisi');
        var bar = document.getElementById('fm-prog-b');
        if (bar) bar.style.width = persen + '%';
    }
    function segarkan() {
        if (segarkanModul) segarkanModul();
        progres();
    }

    /* ---------- Tampilkan / sembunyikan password ---------- */
    $$('.pw-eye').forEach(function (b) {
        b.addEventListener('click', function () {
            var el = document.getElementById(b.getAttribute('data-target'));
            if (!el) return;
            var tampil = el.type === 'password';
            el.type = tampil ? 'text' : 'password';
            b.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            b.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    /* ---------- Kekuatan password ---------- */
    var pw = $('#password', form), bar = $('#kuat-bar', form), lbl = $('#kuat-label', form);
    var teksAwalPw = lbl ? lbl.textContent : '';
    function skor(s) {
        var n = 0;
        if (s.length >= 6) n++;
        if (s.length >= 10) n++;
        if (/[a-z]/.test(s) && /[A-Z]/.test(s)) n++;
        if (/\d/.test(s)) n++;
        if (/[^A-Za-z0-9]/.test(s)) n++;
        return n;
    }
    if (pw && bar && lbl) {
        pw.addEventListener('input', function () {
            var s = pw.value;
            if (!s) { bar.style.width = '0'; bar.className = ''; lbl.textContent = teksAwalPw; lbl.className = 'hint'; return; }
            var n = skor(s);
            bar.style.width = Math.max(12, n / 5 * 100) + '%';
            if (s.length < 6) { bar.className = ''; lbl.textContent = 'Terlalu pendek (minimal 6 karakter)'; lbl.className = 'hint buruk'; }
            else if (n <= 2) { bar.className = ''; lbl.textContent = 'Lemah. Tambahkan angka, huruf besar, atau simbol'; lbl.className = 'hint buruk'; }
            else if (n <= 3) { bar.className = 'cukup'; lbl.textContent = 'Cukup kuat'; lbl.className = 'hint'; }
            else { bar.className = 'kuat'; lbl.textContent = 'Kuat'; lbl.className = 'hint baik'; }
        });
    }

    /* ================= KEBUN ================= */
    function modulKebun() {
        var bm = parseInt(form.getAttribute('data-mendekati'), 10) || 22;
        var bs = parseInt(form.getAttribute('data-siap'), 10) || 25;
        var tahun = $('#tahun_tanam', form), ulang = $('#tanggal_tanam_ulang', form);

        function umur() {
            var t = parseInt(tahun.value, 10);
            var u = ulang && ulang.value ? parseInt(ulang.value.slice(0, 4), 10) : null;
            var acuan = u || t;
            if (!acuan || acuan < 1900) return null;
            return Math.max(0, new Date().getFullYear() - acuan);
        }
        function status(u) {
            if (u === null) return null;
            if (u >= bs) return { kelas: 'r', teks: 'Siap Replanting' };
            if (u >= bm) return { kelas: 'w', teks: 'Mendekati Replanting' };
            return { kelas: 'ok', teks: 'Normal' };
        }
        segarkanModul = function () {
            isi('pv-nama', nilai('#nama_kebun') || 'Nama kebun');
            isi('pv-pemilik', nilai('#petani_id') ? teksPilihan('#petani_id') : 'Pemilik belum dipilih');
            var luas = nilai('#luas_ha');
            isi('pv-luas', luas ? luas.replace('.', ',') + ' ha' : '-');
            isi('pv-tahun', ulang && ulang.value ? tahun.value + ' (tanam ulang ' + ulang.value.slice(0, 4) + ')' : (tahun.value || '-'));
            var tahap = $('#tahapan_id', form);
            if (tahap) isi('pv-tahap', teksPilihan('#tahapan_id') || '-');

            var u = umur(), st = status(u);
            isi('pv-umur', u === null ? '-' : u + ' tahun');
            var pv = document.getElementById('pv-status');
            if (pv) {
                pv.className = 'b' + (st ? ' ' + st.kelas : '');
                pv.textContent = st ? st.teks : 'Status belum dihitung';
            }
            var info = document.getElementById('umur-info');
            if (info) {
                info.innerHTML = '';
                if (st) {
                    var t1 = document.createElement('span');
                    t1.textContent = 'Umur kebun ' + u + ' tahun';
                    var t2 = document.createElement('span');
                    t2.className = 'b ' + st.kelas;
                    t2.textContent = st.teks;
                    info.appendChild(t1);
                    info.appendChild(t2);
                } else {
                    info.textContent = 'Isi tahun tanam untuk melihat umur kebun';
                }
            }
        };
    }

    /* ================= PETANI ================= */
    function modulPetani() {
        var nik = $('#nik', form), hp = $('#no_hp', form);
        var sw = $('#akun-switch', form), kotak = $('#akun-box', form);

        nik.addEventListener('input', function () { nik.value = nik.value.replace(/\D/g, '').slice(0, 16); });
        hp.addEventListener('input', function () { hp.value = hp.value.replace(/[^\d+\s-]/g, '').slice(0, 20); });

        function atur() {
            var aktif = sw.checked || sw.disabled;
            kotak.classList.toggle('off', !aktif);
            $$('input', kotak).forEach(function (i) { i.disabled = !aktif; });
        }
        sw.addEventListener('change', function () { atur(); segarkan(); });
        atur();

        segarkanModul = function () {
            var n = nilai('#nama');
            isi('pv-ini', inisial(n));
            isi('pv-nama', n || 'Nama petani');
            isi('pv-desa', nilai('#desa') || 'Desa belum diisi');
            var k = nik.value;
            var jml = document.getElementById('nik-hitung');
            if (jml) { jml.textContent = k.length + '/16'; jml.classList.toggle('ok', k.length === 16); }
            isi('pv-nik', k ? k.replace(/(\d{4})(?=\d)/g, '$1 ') : '-');
            isi('pv-hp', nilai('#no_hp') || '-');
            var akun = document.getElementById('pv-akun');
            if (akun) {
                var aktif = sw.checked || sw.disabled;
                akun.className = aktif ? '' : 'no';
                akun.textContent = aktif ? 'Akun login' + (nilai('#email') ? ': ' + nilai('#email') : ' akan dibuat') : 'Tanpa akun login';
            }
        };
    }

    /* ================= PENGGUNA ================= */
    function modulPengguna() {
        segarkanModul = function () {
            var n = nilai('#name');
            isi('pv-ini', inisial(n));
            isi('pv-nama', n || 'Nama pengguna');
            isi('pv-email', nilai('#email') || 'email@contoh.com');
            var terpilih = $('input[name="role"]:checked', form);
            var peran = terpilih ? terpilih.value : 'admin';
            var badge = document.getElementById('pv-role');
            if (badge) {
                badge.textContent = peran === 'admin' ? 'Admin / Pengurus' : 'Petani';
                badge.className = 'b' + (peran === 'admin' ? ' ok' : '');
            }
            var a = document.getElementById('pv-hak-admin'), p = document.getElementById('pv-hak-petani');
            if (a) a.hidden = peran !== 'admin';
            if (p) p.hidden = peran !== 'petani';
        };
    }

    /* ================= PANDUAN ================= */
    function modulPanduan() {
        function poin() {
            return $('#isi', form).value.split(/\r?\n/)
                .map(function (l) { return l.replace(/^\s*[-•*]\s*/, '').trim(); })
                .filter(Boolean);
        }
        segarkanModul = function () {
            isi('pv-tahap', nilai('#tahapan_id') ? teksPilihan('#tahapan_id') : '-');
            isi('pv-judul', nilai('#judul') || 'Judul panduan');

            var daftar = poin(), ul = document.getElementById('pv-poin');
            if (ul) {
                ul.innerHTML = '';
                if (!daftar.length) {
                    var kosong = document.createElement('li');
                    kosong.style.color = 'var(--mu)';
                    kosong.textContent = 'Poin panduan akan tampil di sini';
                    ul.appendChild(kosong);
                }
                daftar.forEach(function (t) {
                    var li = document.createElement('li');
                    var sp = document.createElement('span');
                    sp.textContent = t;
                    li.appendChild(sp);
                    ul.appendChild(li);
                });
            }
            var hitung = document.getElementById('isi-hitung');
            if (hitung) { hitung.textContent = daftar.length + ' poin'; hitung.classList.toggle('ok', daftar.length > 0); }

            var s = nilai('#sumber').replace(/^\s*sumber(\s+rujukan(\s+resmi)?)?\s*:\s*/i, '');
            isi('pv-sumber', 'Sumber: ' + (s || '-'));

            var t = nilai('#tautan'), tautan = document.getElementById('pv-link'), info = document.getElementById('tautan-info');
            var sah = /^https?:\/\/\S+\.\S+/i.test(t);
            if (tautan) { tautan.hidden = !sah; if (sah) tautan.setAttribute('href', t); }
            if (info) {
                if (!t) { info.className = 'infoline'; info.textContent = 'Muncul sebagai tombol “Buka sumber”'; }
                else if (sah) { info.className = 'infoline'; info.innerHTML = ''; var b = document.createElement('span'); b.className = 'b ok'; b.textContent = 'Tautan valid'; info.appendChild(b); }
                else { info.className = 'infoline'; info.innerHTML = ''; var c = document.createElement('span'); c.className = 'b r'; c.textContent = 'Awali dengan https://'; info.appendChild(c); }
            }
        };
    }

    var modul = { kebun: modulKebun, petani: modulPetani, pengguna: modulPengguna, panduan: modulPanduan };
    if (modul[jenis]) modul[jenis]();

    form.addEventListener('input', segarkan);
    form.addEventListener('change', segarkan);
    segarkan();

    form.addEventListener('submit', function () {
        var b = document.getElementById('fm-simpan');
        if (b) { b.classList.add('loading'); }
    });
    window.addEventListener('pageshow', function () {
        var b = document.getElementById('fm-simpan');
        if (b) b.classList.remove('loading');
    });
})();
