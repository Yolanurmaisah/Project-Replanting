(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var form = $('#form-profil');
    if (!form) return;

    /* ---------- Tab ---------- */
    var tabs = $$('.pf-tab'), panes = $$('.pf-pane');
    function buka(nama, ubahHash) {
        tabs.forEach(function (t) {
            var on = t.getAttribute('data-tab') === nama;
            t.classList.toggle('on', on);
            t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panes.forEach(function (p) { p.classList.toggle('on', p.getAttribute('data-pane') === nama); });
        if (ubahHash && history.replaceState) history.replaceState(null, '', '#' + nama);
    }
    tabs.forEach(function (t) {
        t.addEventListener('click', function () { buka(t.getAttribute('data-tab'), true); });
    });
    var awal = form.getAttribute('data-tab-awal') || 'akun';
    if (location.hash === '#keamanan') awal = 'keamanan';
    buka(awal, false);

    /* ---------- Foto: pilih, tarik-lepas, pratinjau ---------- */
    var input = $('#foto'), drop = $('#drop'), nama = $('#foto-nama'), pesan = $('#foto-pesan');
    var besar = $('#pf-av-img'), batal = $('#foto-batal');
    var asalBesar = besar ? besar.innerHTML : '';
    var asalNama = nama ? nama.textContent : '';
    var MAKS = 2 * 1024 * 1024, JENIS = ['image/jpeg', 'image/png', 'image/webp'];

    function tampilPesan(teks) {
        if (!pesan) return;
        pesan.textContent = teks || '';
        pesan.hidden = !teks;
    }
    function kembali() {
        if (input) input.value = '';
        if (besar) besar.innerHTML = asalBesar;
        if (nama) { nama.textContent = asalNama; nama.classList.remove('ok'); }
        if (batal) batal.hidden = true;
        tampilPesan('');
        periksa();
    }
    function ukuran(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.round(b / 1024) + ' KB'; }

    if (input) {
        input.addEventListener('change', function () {
            var f = input.files && input.files[0];
            if (!f) { kembali(); return; }
            if (JENIS.indexOf(f.type) < 0) { kembali(); tampilPesan('Format foto harus JPG, PNG, atau WEBP.'); return; }
            if (f.size > MAKS) { kembali(); tampilPesan('Ukuran foto ' + ukuran(f.size) + ' melebihi batas 2 MB.'); return; }
            tampilPesan('');
            if (besar) {
                besar.innerHTML = '';
                var img = document.createElement('img');
                img.src = URL.createObjectURL(f);
                img.alt = 'Pratinjau foto';
                besar.appendChild(img);
            }
            if (nama) { nama.textContent = f.name + ' · ' + ukuran(f.size) + ' (belum disimpan)'; nama.classList.add('ok'); }
            if (batal) batal.hidden = false;
            periksa();
        });
    }
    if (batal) batal.addEventListener('click', kembali);

    if (drop && input) {
        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('over'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('over'); });
        });
        drop.addEventListener('drop', function (e) {
            var files = e.dataTransfer && e.dataTransfer.files;
            if (files && files.length) {
                try { input.files = files; } catch (err) { return; }
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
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

    /* ---------- Kekuatan password & kecocokan ---------- */
    var pw = $('#password'), pw2 = $('#password_confirmation');
    var bar = $('#kuat-bar'), label = $('#kuat-label'), cocok = $('#cocok');
    function skor(s) {
        var n = 0;
        if (s.length >= 6) n++;
        if (s.length >= 10) n++;
        if (/[a-z]/.test(s) && /[A-Z]/.test(s)) n++;
        if (/\d/.test(s)) n++;
        if (/[^A-Za-z0-9]/.test(s)) n++;
        return n;
    }
    function perbaruiKuat() {
        if (!pw || !bar || !label) return;
        var s = pw.value;
        if (!s) {
            bar.style.width = '0'; bar.className = '';
            label.textContent = 'Minimal 6 karakter'; label.className = 'hint';
            return;
        }
        var n = skor(s);
        bar.style.width = Math.max(12, n / 5 * 100) + '%';
        if (s.length < 6) {
            bar.className = ''; label.textContent = 'Terlalu pendek (minimal 6 karakter)'; label.className = 'hint buruk';
        } else if (n <= 2) {
            bar.className = ''; label.textContent = 'Lemah. Tambahkan angka, huruf besar, atau simbol'; label.className = 'hint buruk';
        } else if (n <= 3) {
            bar.className = 'cukup'; label.textContent = 'Cukup kuat'; label.className = 'hint';
        } else {
            bar.className = 'kuat'; label.textContent = 'Kuat'; label.className = 'hint baik';
        }
    }
    function perbaruiCocok() {
        if (!pw || !pw2 || !cocok) return;
        if (!pw2.value) { cocok.innerHTML = '&nbsp;'; cocok.className = 'hint'; return; }
        if (pw.value === pw2.value) { cocok.textContent = '✓ Password cocok'; cocok.className = 'hint baik'; }
        else { cocok.textContent = 'Password belum sama'; cocok.className = 'hint buruk'; }
    }
    if (pw) pw.addEventListener('input', function () { perbaruiKuat(); perbaruiCocok(); });
    if (pw2) pw2.addEventListener('input', perbaruiCocok);

    /* ---------- Tombol simpan aktif hanya jika ada perubahan ---------- */
    var simpan = $('#btn-simpan'), status = $('#status-ubah');
    function potret() {
        var o = [];
        Array.prototype.forEach.call(form.elements, function (el) {
            if (!el.name || el.name === '_token' || el.name === '_method') return;
            if (el.type === 'file') o.push(el.name + ':' + (el.files[0] ? el.files[0].name + el.files[0].size : ''));
            else if (el.type === 'checkbox' || el.type === 'radio') o.push(el.name + ':' + el.checked);
            else o.push(el.name + ':' + el.value);
        });
        return o.join('|');
    }
    var awalPotret = potret();
    var adaError = form.getAttribute('data-ada-error') === '1';
    function periksa() {
        if (!simpan) return;
        var berubah = adaError || potret() !== awalPotret;
        simpan.disabled = !berubah;
        if (status) {
            status.textContent = berubah ? 'Ada perubahan yang belum disimpan' : 'Belum ada perubahan';
            status.className = berubah ? 'hint ubah' : 'hint';
        }
    }
    form.addEventListener('input', periksa);
    form.addEventListener('change', periksa);
    periksa();

    form.addEventListener('submit', function () {
        if (simpan) { simpan.classList.add('loading'); simpan.disabled = true; }
    });
    window.addEventListener('pageshow', function () {
        if (simpan) { simpan.classList.remove('loading'); periksa(); }
    });
})();
