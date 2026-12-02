@props(['title' => 'Please Hire Me', 'admin' => false])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Achmad Wildan Adila El Hakim — Software Engineer di Surabaya, berfokus pada sistem backend, REST API, Laravel, dan pengembangan aplikasi mobile Flutter.">
    <title>{{ $title }} — Wildan</title>
    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <div class="page-shell">
        <header class="site-header">
            <a class="wordmark" href="{{ $admin ? route('admin.dashboard') : route('home') }}">{{ $admin ? 'Admin CV' : 'Please Hire Me' }}<span class="brand-dot">.</span></a>
            <nav aria-label="Navigasi utama">
                @if($admin)
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.dashboard') }}#keahlian">Keahlian</a>
                    <a href="{{ route('admin.dashboard') }}#pengalaman">Pengalaman</a>
                    <a href="{{ route('admin.messages.index') }}">Pesan</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="nav-button" type="submit">Logout</button>
                    </form>
                @else
                    <a href="{{ route('home') }}#tentang">Tentang</a>
                    <a href="{{ route('home') }}#keahlian">Keahlian</a>
                    <a href="{{ route('home') }}#profil">Profil</a>
                    <a href="{{ route('home') }}#pengalaman">Pengalaman</a>
                    <a href="{{ route('home') }}#proyek">Proyek</a>
                    <a href="{{ route('home') }}#kontak">Kontak</a>
                @endif
            </nav>
        </header>
        <main id="main">
            @if(session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="notice notice-error" role="alert">
                    <strong>Periksa kembali formulir.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot }}
        </main>
        <footer class="site-footer">
            <span>© {{ date('Y') }} Wildan <span class="footer-divider">/</span> Daftar riwayat hidup</span>
            <a href="{{ $admin ? route('home') : route('login') }}">{{ $admin ? 'Lihat CV publik ↗' : 'Admin ↗' }}</a>
        </footer>
    </div>
</body>
</html>
