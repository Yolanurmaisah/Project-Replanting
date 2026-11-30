<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - ReSawit</title>
    @include('layouts.admin.css')
    <link rel="stylesheet" href="{{ asset('assets-admin/css/petani.css') }}">
    <script>document.documentElement.classList.add('js');</script>
    @stack('styles')
</head>
<body class="pt">
@php
    $user = auth()->user();
    $belum = $user->notifikasi()->where('sudah_dibaca', false)->count();
    $namaDepan = explode(' ', trim($user->name))[0];
@endphp

<header class="topnav">
    <div class="in">
        <a class="tn-brand" href="{{ route('dashboard') }}">
            <img src="{{ asset('assets-admin/img/logo-icon.svg') }}" alt="Logo ReSawit">
            <span><em>Re</em>Sawit</span>
        </a>

        <nav class="tn-links" id="tn-links" aria-label="Menu utama">
            <a href="{{ route('dashboard') }}#beranda" data-goto="beranda" data-sec="beranda">Dashboard</a>
            <a href="{{ route('dashboard') }}#kebun" data-goto="kebun" data-sec="kebun">Kebun Saya</a>
            <a href="{{ route('dashboard') }}#panduan" data-goto="panduan" data-sec="panduan">Panduan Replanting</a>
            <a href="{{ route('dashboard') }}#notifikasi" data-goto="notifikasi" data-sec="notifikasi">Notifikasi @if($belum)<span class="cnt" id="nav-belum">{{ $belum }}</span>@endif</a>
        </nav>

        <div class="tn-user">
            <button type="button" class="tn-pill" id="tn-pill" aria-expanded="false" aria-haspopup="true">
                <span class="av">@include('layouts.admin.avatar')</span>
                <span class="tn-name">{{ $namaDepan }}</span>
            </button>
            <div class="tn-menu" id="tn-menu">
                <a href="{{ route('profil.edit') }}">Profil Saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </div>
        </div>

        <button type="button" class="tn-burger" id="tn-burger" aria-label="Buka menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
</header>

<main class="content pt-main">
    @if(session('success'))<div class="alert ok no-print">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @yield('content')
</main>

@include('layouts.admin.footer')

<script src="{{ asset('assets-admin/js/petani.js') }}"></script>
@stack('scripts')
</body>
</html>
