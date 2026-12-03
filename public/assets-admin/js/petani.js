(function () {
    'use strict';
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
    var kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var metaCsrf = $('meta[name="csrf-token"]');
    var csrf = metaCsrf ? metaCsrf.getAttribute('content') : '';

    /* ---------- Menu pengguna & menu ponsel ---------- */
    var pill = $('#tn-pill'), menu = $('#tn-menu'), burger = $('#tn-burger'), links = $('#tn-links');
    function tutupMenu() {
        if (menu) menu.classList.remove('open');
        if (pill) pill.setAttribute('aria-expanded', 'false');
        if (links) links.classList.remove('open');
        if (burger) burger.setAttribute('aria-expanded', 'false');
    }
    if (pill && menu) {
        pill.addEventListener('click', function (e) {
            e.stopPropagation();
            var buka = !menu.classList.contains('open');
            tutupMenu();
            if (buka) { menu.classList.add('open'); pill.setAttribute('aria-expanded', 'true'); }
        });
    }
    if (burger && links) {
        burger.addEventListener('click', function (e) {
            e.stopPropagation();
            var buka = !links.classList.contains('open');
            tutupMenu();
            if (buka) { links.classList.add('open'); burger.setAttribute('aria-expanded', 'true'); }
        });
    }
    document.addEventListener('click', tutupMenu);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupMenu(); });

    /* ---------- Muncul saat di-scroll ---------- */
    var rv = $$('.rv');
    if ('IntersectionObserver' in window && !kurangiGerak) {
        var io = new IntersectionObserver(function (es) {
            es.forEach(function (e) {
                if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
            });
        }, { threshold: 0.06 });
        rv.forEach(function (el) { io.observe(el); });
    } else {
        rv.forEach(function (el) { el.classList.add('in'); });
    }

    /* ---------- Angka berhitung naik ---------- */
    function format(n, dec) {
        return n.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec });
    }
    $$('.count').forEach(function (el) {
        var tujuan = parseFloat(el.getAttribute('data-to')) || 0;
        var dec = parseInt(el.getAttribute('data-dec') || '0', 10);
        if (kurangiGerak || tujuan === 0) { el.textContent = format(tujuan, dec); return; }
        el.textContent = format(0, dec);
        var mulai = null, durasi = 1000;
        function langkah(t) {
            if (mulai === null) mulai = t;
            var p = Math.min((t - mulai) / durasi, 1);
            el.textContent = format(tujuan * (1 - Math.pow(1 - p, 3)), dec);
            if (p < 1) requestAnimationFrame(langkah);
        }
        requestAnimationFrame(langkah);
    });

    /* ---------- Slideshow foto ---------- */
    var car = $('#carousel');
    var slides0 = car ? $$('.slide', car) : [];
    if (car && slides0.length) {
        var slides = slides0, dots = $('.car-dots', car), idx = 0, timer = null;
        if (dots) slides.forEach(function (s, i) {
            var b = document.createElement('button');
            b.type = 'button';
            b.setAttribute('aria-label', 'Slide ' + (i + 1));
            b.addEventListener('click', function () { tampil(i); mulaiOtomatis(); });
            dots.appendChild(b);
        });
        var titik = dots ? $$('button', dots) : [];
        function tampil(i) {
            idx = (i + slides.length) % slides.length;
            slides.forEach(function (s, k) { s.classList.toggle('on', k === idx); });
            titik.forEach(function (d, k) { d.classList.toggle('on', k === idx); });
        }
        function mulaiOtomatis() {
            clearInterval(timer);
            if (kurangiGerak || slides.length < 2) return;
            timer = setInterval(function () { tampil(idx + 1); }, 5500);
        }
        var tPrev = $('.car-nav.prev', car), tNext = $('.car-nav.next', car);
        if (tPrev) tPrev.addEventListener('click', function () { tampil(idx - 1); mulaiOtomatis(); });
        if (tNext) tNext.addEventListener('click', function () { tampil(idx + 1); mulaiOtomatis(); });
        car.addEventListener('mouseenter', function () { clearInterval(timer); });
        car.addEventListener('mouseleave', mulaiOtomatis);
        car.addEventListener('focusin', function () { clearInterval(timer); });
        car.addEventListener('focusout', mulaiOtomatis);

        var x0 = null;
        car.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        car.addEventListener('touchend', function (e) {
            if (x0 === null) return;
            var dx = e.changedTouches[0].clientX - x0;
            if (Math.abs(dx) > 40) { tampil(idx + (dx < 0 ? 1 : -1)); mulaiOtomatis(); }
            x0 = null;
        }, { passive: true });

        tampil(0);
        mulaiOtomatis();
    }

    /* ---------- Filter kebun ---------- */
    var filter = $('#kb-filter');
    function setFilter(f) {
        if (!filter) return;
        var chip = $('.chip[data-f="' + f + '"]', filter);
        if (chip) chip.click();
    }
    if (filter) {
        var kartu = $$('.kbc'), kosong = $('#kb-kosong');
        $$('.chip', filter).forEach(function (c) {
            c.addEventListener('click', function () {
                var f = c.getAttribute('data-f'), n = 0;
                $$('.chip', filter).forEach(function (x) { x.classList.toggle('on', x === c); });
                kartu.forEach(function (k) {
                    var cocok = f === 'semua' || k.getAttribute('data-status') === f;
                    k.classList.toggle('hide', !cocok);
                    if (cocok) n++;
                });
                if (kosong) kosong.hidden = n !== 0;
            });
        });
    }

    /* ---------- Tab panduan ---------- */
    function aktifkanTab(id) {
        var ada = false;
        $$('.ptab').forEach(function (b) {
            var on = b.getAttribute('data-tahap') === String(id);
            b.classList.toggle('on', on);
            if (on) ada = true;
        });
        if (!ada) return;
        $$('.ppanel').forEach(function (p) {
            p.classList.toggle('on', p.getAttribute('data-tahap') === String(id));
        });
    }
    $$('.ptab').forEach(function (b) {
        b.addEventListener('click', function () { aktifkanTab(b.getAttribute('data-tahap')); });
    });

    /* ---------- Alur tahap ---------- */
    var flow = $('#flow');
    if (flow) {
        var items = $$('li', flow), total = items.length;
        var fiNama = $('#fi-nama'), fiDesk = $('#fi-desk'), fiLink = $('#fi-link');
        function pilih(li) {
            items.forEach(function (x) { x.classList.toggle('sel', x === li); });
            if (!li) return;
            fiNama.textContent = li.getAttribute('data-urutan') + '. ' + li.getAttribute('data-nama');
            fiDesk.textContent = li.getAttribute('data-desk') || '';
            if (fiLink) fiLink.setAttribute('data-tahap', li.getAttribute('data-id'));
        }
        function setAktif(u) {
            items.forEach(function (li) {
                var n = parseInt(li.getAttribute('data-urutan'), 10);
                li.classList.toggle('done', u > 0 && n < u);
                li.classList.toggle('on', n === u);
            });
            flow.style.setProperty('--p', u > 1 ? (u - 1) / (total - 1) : 0);
            pilih(items[u > 0 ? u - 1 : 0]);
        }
        items.forEach(function (li) {
            $('.dot', li).addEventListener('click', function () { pilih(li); });
        });
        var tabs = $('#flow-tabs');
        if (tabs) {
            $$('.chip', tabs).forEach(function (c) {
                c.addEventListener('click', function () {
                    $$('.chip', tabs).forEach(function (x) { x.classList.toggle('on', x === c); });
                    setAktif(parseInt(c.getAttribute('data-urutan'), 10));
                });
            });
        }
        flow.style.setProperty('--p', 0);
        var awal = parseInt(flow.getAttribute('data-aktif'), 10) || 0;
        setTimeout(function () { setAktif(awal); }, 350);
    }

    /* ---------- Checklist (tersimpan di browser) ---------- */
    var cek = $$('.chk-in');
    if (cek.length) {
        var bar = $('#cek-bar'), ringkas = $('#cek-ringkas');
        var simpan = function (k, v) { try { localStorage.setItem(k, v ? '1' : '0'); } catch (e) {} };
        var baca = function (k) { try { return localStorage.getItem(k) === '1'; } catch (e) { return false; } };
        var hitung = function () {
            var selesai = cek.filter(function (c) { return c.checked; }).length;
            if (bar) bar.style.setProperty('--w', Math.round(selesai / cek.length * 100) + '%');
            if (ringkas) ringkas.textContent = selesai + ' dari ' + cek.length + ' selesai';
        };
        cek.forEach(function (c) {
            c.checked = baca(c.getAttribute('data-key'));
            c.addEventListener('change', function () { simpan(c.getAttribute('data-key'), c.checked); hitung(); });
        });
        hitung();
    }

    /* ---------- Jendela detail kebun ---------- */
    $$('[data-modal]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var d = document.getElementById(a.getAttribute('data-modal'));
            if (d && typeof d.showModal === 'function') { e.preventDefault(); d.showModal(); }
        });
    });
    $$('dialog.kmodal').forEach(function (d) {
        d.addEventListener('click', function (e) { if (e.target === d) d.close(); });
        $$('[data-close]', d).forEach(function (b) {
            b.addEventListener('click', function () { d.close(); });
        });
    });

    /* ---------- Pindah bagian tanpa pindah halaman ---------- */
    function keBagian(id) {
        var el = document.getElementById(id);
        if (!el) return false;
        el.scrollIntoView({ behavior: kurangiGerak ? 'auto' : 'smooth', block: 'start' });
        if (history.replaceState) history.replaceState(null, '', '#' + id);
        return true;
    }
    document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('[data-goto]') : null;
        if (!a) return;
        var id = a.getAttribute('data-goto');
        if (!document.getElementById(id)) return; // bukan halaman dashboard: biarkan tautan berjalan normal
        e.preventDefault();
        var f = a.getAttribute('data-filter'), t = a.getAttribute('data-tahap');
        if (f) setFilter(f);
        if (t) aktifkanTab(t);
        var dlg = a.closest('dialog');
        if (dlg && dlg.open) dlg.close();
        tutupMenu();
        keBagian(id);
    });

    /* ---------- Menu atas ikut menandai bagian yang sedang dilihat ---------- */
    var navA = $$('.tn-links a[data-sec]');
    var urutBagian = ['beranda', 'kebun', 'panduan', 'notifikasi'].filter(function (id) { return document.getElementById(id); });
    if (navA.length && urutBagian.length) {
        var menunggu = false;
        var tandai = function () {
            menunggu = false;
            var aktif = urutBagian[0];
            var dasar = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
            urutBagian.forEach(function (id) {
                if (document.getElementById(id).getBoundingClientRect().top <= 150) aktif = id;
            });
            if (dasar) aktif = urutBagian[urutBagian.length - 1];
            navA.forEach(function (a) { a.classList.toggle('on', a.getAttribute('data-sec') === aktif); });
        };
        window.addEventListener('scroll', function () {
            if (!menunggu) { menunggu = true; requestAnimationFrame(tandai); }
        }, { passive: true });
        window.addEventListener('resize', tandai);
        tandai();
    }

    /* ---------- Notifikasi: tandai dibaca tanpa muat ulang ---------- */
    function kirim(url) {
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) {
            if (!r.ok) throw new Error(r.status);
            return r.json();
        });
    }
    function perbaruiBelum(n) {
        var badge = $('#nav-belum');
        if (badge) { badge.textContent = n; badge.style.display = n > 0 ? '' : 'none'; }
        var semua = $('#baca-semua');
        if (semua) semua.hidden = n <= 0;
    }
    $$('[data-baca]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            btn.disabled = true;
            kirim(btn.getAttribute('data-baca')).then(function (j) {
                var baris = btn.closest('.nl2');
                if (baris) baris.classList.remove('baru');
                btn.remove();
                perbaruiBelum(j.belum);
            }).catch(function () { btn.disabled = false; alert('Gagal menandai notifikasi. Coba lagi.'); });
        });
    });
    var bacaSemua = $('#baca-semua');
    if (bacaSemua) {
        bacaSemua.addEventListener('click', function () {
            kirim(bacaSemua.getAttribute('data-url')).then(function () {
                $$('.nl2.baru').forEach(function (r) { r.classList.remove('baru'); });
                $$('[data-baca]').forEach(function (b) { b.remove(); });
                perbaruiBelum(0);
            }).catch(function () { alert('Gagal menandai notifikasi. Coba lagi.'); });
        });
    }

    /* ---------- Buka dari alamat berhash (mis. /dashboard#panduan) ---------- */
    if (location.hash && document.getElementById(location.hash.slice(1))) {
        setTimeout(function () { keBagian(location.hash.slice(1)); }, 250);
    }
})();
