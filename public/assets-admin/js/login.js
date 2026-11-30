(function () {
    // Tampilkan / sembunyikan kata sandi
    var pw = document.getElementById('password');
    var eye = document.getElementById('eye');
    if (pw && eye) {
        eye.addEventListener('click', function () {
            var tampil = pw.type === 'password';
            pw.type = tampil ? 'text' : 'password';
            eye.setAttribute('aria-pressed', tampil ? 'true' : 'false');
            eye.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    }

    // Info "Lupa kata sandi"
    var lupa = document.getElementById('lupa');
    var note = document.getElementById('note');
    if (lupa && note) {
        lupa.addEventListener('click', function () {
            var buka = note.classList.toggle('open');
            lupa.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    }

    // Tombol Masuk menampilkan animasi memproses
    var form = document.getElementById('form-login');
    var btn = document.getElementById('btn-masuk');
    if (form && btn) {
        form.addEventListener('submit', function () {
            btn.classList.add('loading');
            btn.disabled = true;
        });
        // jika pengguna menekan tombol kembali di browser
        window.addEventListener('pageshow', function () {
            btn.classList.remove('loading');
            btn.disabled = false;
        });
    }

    // Efek geser lembut pada latar kebun saat mouse bergerak
    var hero = document.querySelector('.hero');
    var latar = document.querySelector('.hero .scene, .hero .photo');
    var kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (hero && latar && !kurangiGerak) {
        hero.addEventListener('mousemove', function (e) {
            var r = hero.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            latar.style.transform = 'translate(' + (x * -16) + 'px,' + (y * -9) + 'px) scale(1.06)';
        });
        hero.addEventListener('mouseleave', function () {
            latar.style.transform = '';
        });
    }
})();
