<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - ReSawit</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets-admin/img/logo-icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets-admin/css/login.css') }}">
</head>
<body>
@php
    // Letakkan foto kebun sawit 
    $adaFoto = file_exists(public_path('assets-admin/img/login-bg.jpg'));
@endphp

<main class="login">
    {{-- ===== Panel kiri: sambutan ===== --}}
    <section class="hero">
        @if($adaFoto)
            <div class="photo" style="background-image:url('{{ asset('assets-admin/img/login-bg.jpg') }}')"></div>
        @else
<svg class="scene" viewBox="0 0 800 900" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#3f9be6"/>
      <stop offset=".45" stop-color="#9fd2f2"/>
      <stop offset="1" stop-color="#dff0e0"/>
    </linearGradient>
    <radialGradient id="sun" cx=".8" cy=".12" r=".5">
      <stop offset="0" stop-color="#ffffff" stop-opacity=".9"/>
      <stop offset="1" stop-color="#ffffff" stop-opacity="0"/>
    </radialGradient>
    <linearGradient id="ground" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#2f8a4c"/>
      <stop offset="1" stop-color="#06301F"/>
    </linearGradient>
    <symbol id="palm" viewBox="0 0 200 300">
      <path d="M95 300 C96 230 98 170 99 128 L101 128 C102 170 104 230 105 300 Z" fill="currentColor"/>
      <g id="half" fill="currentColor">
        <path d="M100 128 C128 94 172 94 198 134 C168 114 130 116 100 128 Z" transform="rotate(-72 100 128)"/>
        <path d="M100 128 C128 94 172 94 198 134 C168 114 130 116 100 128 Z" transform="rotate(-42 100 128)"/>
        <path d="M100 128 C128 94 172 94 198 134 C168 114 130 116 100 128 Z" transform="rotate(-12 100 128)"/>
        <path d="M100 128 C128 94 172 94 198 134 C168 114 130 116 100 128 Z" transform="rotate(20 100 128)"/>
        <path d="M100 128 C128 94 172 94 198 134 C168 114 130 116 100 128 Z" transform="rotate(48 100 128)"/>
      </g>
      <use href="#half" transform="translate(200 0) scale(-1 1)"/>
      <circle cx="100" cy="130" r="7" fill="currentColor"/>
    </symbol>
  </defs>

  <rect width="800" height="900" fill="url(#sky)"/>
  <rect width="800" height="900" fill="url(#sun)"/>
  <path d="M0 520 C120 490 220 510 320 495 C430 478 560 510 800 488 L800 900 L0 900 Z" fill="#5fae78" opacity=".55"/>

  <g class="l1" style="color:#5aa874;opacity:.75">
    <use class="palm" href="#palm" x="-20"  y="470" width="140" height="210" style="animation-delay:-1s"/>
    <use class="palm" href="#palm" x="90"   y="480" width="140" height="210" style="animation-delay:-3s"/>
    <use class="palm" href="#palm" x="210"  y="470" width="140" height="210" style="animation-delay:-2s"/>
    <use class="palm" href="#palm" x="330"  y="482" width="140" height="210" style="animation-delay:-4s"/>
    <use class="palm" href="#palm" x="450"  y="470" width="140" height="210" style="animation-delay:-1.5s"/>
    <use class="palm" href="#palm" x="570"  y="480" width="140" height="210" style="animation-delay:-3.5s"/>
    <use class="palm" href="#palm" x="690"  y="470" width="140" height="210" style="animation-delay:-2.5s"/>
  </g>
  <rect y="650" width="800" height="250" fill="url(#ground)" opacity=".55"/>
  <g class="l2" style="color:#2a7d47">
    <use class="palm" href="#palm" x="-60"  y="520" width="230" height="345" style="animation-delay:-2s"/>
    <use class="palm" href="#palm" x="110"  y="540" width="230" height="345" style="animation-delay:-4s"/>
    <use class="palm" href="#palm" x="300"  y="520" width="230" height="345" style="animation-delay:-1s"/>
    <use class="palm" href="#palm" x="490"  y="540" width="230" height="345" style="animation-delay:-3s"/>
    <use class="palm" href="#palm" x="650"  y="520" width="230" height="345" style="animation-delay:-5s"/>
  </g>
  <rect y="760" width="800" height="140" fill="url(#ground)"/>
  <g class="l3" style="color:#0b4a2a">
    <use class="palm" href="#palm" x="-90"  y="590" width="320" height="480" style="animation-delay:-1.2s"/>
    <use class="palm" href="#palm" x="200"  y="620" width="320" height="480" style="animation-delay:-3.2s"/>
    <use class="palm" href="#palm" x="500"  y="590" width="320" height="480" style="animation-delay:-2.2s"/>
  </g>
</svg>

        @endif

        <span class="leaf" style="--x:8%;--s:14px;--d:11s;--dl:0s"></span>
        <span class="leaf" style="--x:24%;--s:10px;--d:14s;--dl:3s"></span>
        <span class="leaf" style="--x:42%;--s:16px;--d:12s;--dl:6s"></span>
        <span class="leaf" style="--x:60%;--s:11px;--d:15s;--dl:1.5s"></span>
        <span class="leaf" style="--x:76%;--s:13px;--d:10s;--dl:4.5s"></span>
        <span class="leaf" style="--x:90%;--s:9px;--d:13s;--dl:8s"></span>

        <div class="inner">
            <p class="hi rise" style="animation-delay:.1s">Selamat Datang di Sistem</p>
            <div class="wm rise" style="animation-delay:.3s">
                <img src="{{ asset('assets-admin/img/logo-icon.svg') }}" alt="Logo ReSawit">
                <span><em>Re</em>Sawit</span>
            </div>
            <p class="sub rise" style="animation-delay:.5s">Pemantauan &amp; Panduan<br>Replanting Kelapa Sawit</p>
        </div>
    </section>

    {{-- ===== Panel kanan: form login ===== --}}
    <section class="panel">
        <div class="wrap">
            <div class="card-wrap">
                <div class="card {{ $errors->any() ? 'shake' : '' }}">
                    <div class="brand">
                        <img src="{{ asset('assets-admin/img/logo-icon.svg') }}" alt="Logo ReSawit">
                        <b><em>Re</em>Sawit</b>
                    </div>
                    <h1>Masuk ke ReSawit</h1>

                    @if($errors->any())
                        <div class="alert" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="form-login">
                        @csrf

                        <div class="field">
                            <label for="email">Email</label>
                            <svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email" autocomplete="username" required autofocus>
                        </div>

                        <div class="field">
                            <label for="password">Kata sandi</label>
                            <svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="12" r="4"/><path d="M12 12h9M18 12v3M15 12v2"/></svg>
                            <input type="password" id="password" name="password" placeholder="Kata Sandi" autocomplete="current-password" required>
                            <button type="button" class="eye" id="eye" aria-pressed="false" aria-label="Tampilkan kata sandi">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/></svg>
                            </button>
                        </div>

                        <div class="row">
                            <label><input type="checkbox" name="remember"> Ingat saya</label>
                            <button type="button" class="link" id="lupa" aria-expanded="false" aria-controls="note">Lupa Kata Sandi?</button>
                        </div>

                        <p class="note" id="note">
                            Kata sandi diatur ulang oleh admin. Hubungi Admin Kelompok Tani, lalu minta dibuatkan kata sandi baru lewat menu Pengguna.
                        </p>

                        <button type="submit" class="btn-login" id="btn-masuk">MASUK</button>
                    </form>

                    <p class="help">Belum punya akun? Hubungi Admin Kelompok Tani</p>
                </div>
            </div>
            <p class="foot">&copy; {{ date('Y') }} ReSawit &middot; Politeknik Caltex Riau</p>
        </div>
    </section>
</main>

<script src="{{ asset('assets-admin/js/login.js') }}"></script>
</body>
</html>
