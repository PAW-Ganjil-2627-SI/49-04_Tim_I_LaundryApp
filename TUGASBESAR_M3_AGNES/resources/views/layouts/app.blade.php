<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Operasional Laundry') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="app-container">

        <!-- NAVBAR -->
        <nav class="topbar">

            <div class="brand">
                <div class="brand-icon">🧺</div>
                <span>Sistem Operasional Laundry</span>
            </div>

            <div class="topbar-actions">
                <span class="user-chip">
                    👤 {{ Auth::user()->name }}
                </span>

                <a href="{{ route('profile.edit') }}"
                   style="color:white; text-decoration:none; font-size:13px;">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        Logout
                    </button>
                </form>
            </div>

        </nav>

        <div class="app-body">

            <!-- SIDEBAR -->
            <aside class="sidebar">

                <div class="sidebar-heading">
                    MENU UTAMA
                </div>

                <a href="{{ route('dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="sidebar-icon">🏠</span>
                    Dashboard
                </a>

                <a href="{{ route('mesin.index') }}"
                   class="sidebar-link {{ request()->routeIs('mesin.*') ? 'active' : '' }}">
                    <span class="sidebar-icon">🧺</span>
                    Mesin & Peralatan
                </a>

                <a href="{{ route('stok.index') }}"
                   class="sidebar-link {{ request()->routeIs('stok.*') ? 'active' : '' }}">
                    <span class="sidebar-icon">🧴</span>
                    Bahan Pembersih
                </a>

            </aside>

            <!-- KONTEN -->
            <main class="main-content">

                {{ $slot }}

            </main>

        </div>

    </div>

</body>
</html>