<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sekar-garden.jpg') }}">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Script inisialisasi state minimize sebelum halaman selesai dimuat agar tidak ada flash layout --}}
    <script>
        (function() {
            if (localStorage.getItem('sidebar_minimized') === 'true') {
                document.documentElement.classList.add('sidebar-is-minimized');
            }
        })();
    </script>
    <style>
        :root {
            --brand-primary: #059669;
            --brand-primary-dark: #047857;
            --brand-accent: #3B82F6;
            --text-main: #0F172A;
            --text-muted: #64748B;
        }

        body {
            background: #EFF4F1;
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
            gap: 1.25rem;
            padding: 1.25rem;
        }

        /* ================= SIDEBAR UTAMA ================= */
        .sidebar {
            width: 260px;
            min-width: 260px;
            background: #FAFDFB;
            border: 1px solid #D8E4DD;
            border-right-color: #D8E4DD;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05), 0 2px 6px rgba(15, 23, 42, 0.03);
            padding: 1.15rem 0.95rem;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.25s cubic-bezier(0.4, 0, 0.2, 1), padding 0.25s ease;
            position: sticky;
            top: 1.25rem;
            height: calc(100vh - 2.5rem);
            height: calc(100dvh - 2.5rem);
            align-self: flex-start;
            overflow-y: auto;
            overflow-x: hidden;
        }

        /* BRAND / LOGO AREA */
        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.6rem 0.15rem 1.1rem;
            margin-bottom: 0.85rem;
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            transition: all 0.25s ease;
        }

        .brand-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            overflow: hidden;
            text-decoration: none;
            cursor: pointer;
            user-select: none;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none;
            border: none;
            flex-shrink: 0;
            user-select: none;
            transition: transform 0.2s ease;
            position: relative;
            overflow: hidden;
            padding: 0;
        }

        .brand-icon:hover {
            transform: scale(1.06);
            box-shadow: none;
        }

        .brand-icon .brand-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            border-radius: 9px;
        }

        .brand-text {
            font-size: 1.15rem;
            font-weight: 800;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.02em;
            white-space: nowrap;
        }

        /* TOMBOL TOGGLE SIDEBAR (SAAT MODE LEBAR) */
        .btn-toggle-sidebar {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            flex-shrink: 0;
            padding: 0;
            font-size: 0.95rem;
        }

        .btn-toggle-sidebar:hover {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.28);
            transform: scale(1.08);
        }

        .menu-label {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 800;
            padding: 0.75rem 0.85rem 0.45rem;
            white-space: nowrap;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.8rem 1rem;
            border-radius: 12px;
            color: #475569;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            white-space: nowrap;
        }

        .nav-item:hover {
            background: #F1F5F9;
            color: #475569;
            text-decoration: none;
            transform: translateX(3px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.32);
        }

        .nav-item .icon {
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .nav-item.active .icon {
            color: #ffffff;
        }

        .user-profile-card {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            transition: all 0.25s ease;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);
            flex-shrink: 0;
            user-select: none;
            cursor: pointer;
        }

        .btn-logout {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            background: #FEF2F2;
            color: #DC2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
            padding: 0;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #DC2626;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
            transform: scale(1.08);
        }

        /* =================================================================
           MODE MINIMIZE (HANYA LOGO & ICON SAJA, TOMBOL > DIHILANGKAN)
           ================================================================= */
        .sidebar-is-minimized .sidebar,
        .sidebar.minimized {
            width: 78px !important;
            min-width: 78px !important;
            max-width: 78px !important;
            padding: 1.15rem 0.55rem !important;
            align-items: center;
            cursor: pointer;
        }

        /* Hilangkan tombol > saat diminimize */
        .sidebar-is-minimized .sidebar .btn-toggle-sidebar,
        .sidebar.minimized .btn-toggle-sidebar {
            display: none !important;
        }

        .sidebar-is-minimized .sidebar .brand,
        .sidebar.minimized .brand {
            flex-direction: column;
            padding: 0.4rem 0 0.85rem;
            gap: 0;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .sidebar-is-minimized .sidebar .brand-left,
        .sidebar.minimized .brand-left {
            justify-content: center;
            width: 100%;
            cursor: pointer;
        }

        .sidebar-is-minimized .sidebar .brand-text,
        .sidebar.minimized .brand-text,
        .sidebar-is-minimized .sidebar .menu-label,
        .sidebar.minimized .menu-label,
        .sidebar-is-minimized .sidebar .nav-text,
        .sidebar.minimized .nav-text,
        .sidebar-is-minimized .sidebar .user-info-text,
        .sidebar.minimized .user-info-text {
            display: none !important;
        }

        .sidebar-is-minimized .sidebar .nav-menu,
        .sidebar.minimized .nav-menu {
            width: 100%;
            align-items: center;
        }

        .sidebar-is-minimized .sidebar .nav-item,
        .sidebar.minimized .nav-item {
            justify-content: center !important;
            padding: 0.85rem 0 !important;
            width: 48px;
            height: 48px;
            margin: 0 auto;
            border-radius: 14px;
            cursor: pointer;
        }

        .sidebar-is-minimized .sidebar .nav-item:hover,
        .sidebar.minimized .nav-item:hover {
            transform: scale(1.08);
            background: #F1F5F9;
        }

        .sidebar-is-minimized .sidebar .nav-item .icon,
        .sidebar.minimized .nav-item .icon {
            font-size: 1.25rem;
            width: auto;
            height: auto;
        }

        .sidebar-is-minimized .sidebar .user-profile-card,
        .sidebar.minimized .user-profile-card {
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            padding-top: 0.85rem;
            width: 100%;
        }

        .sidebar-is-minimized .sidebar .user-avatar,
        .sidebar.minimized .user-avatar {
            margin: 0 auto;
        }

        .sidebar-is-minimized .sidebar .btn-logout,
        .sidebar.minimized .btn-logout {
            width: 36px;
            height: 36px;
            margin: 0 auto;
        }

        /* ================= KONTEN UTAMA ================= */
        .content {
            flex: 1;
            min-width: 0;
            background: transparent;
            border-radius: 20px;
            border: 1px solid transparent;
            box-shadow: none;
            padding: 1.6rem 1.75rem;
            transition: all 0.25s ease;
        }

        @media (max-width: 640px) {
            .app-shell {
                flex-direction: column;
                padding: 0.75rem;
            }

            .sidebar,
            .sidebar-is-minimized .sidebar,
            .sidebar.minimized {
                width: 100% !important;
                min-width: 100% !important;
                position: relative;
                top: auto;
                height: auto;
                overflow: visible;
            }

            .sidebar-is-minimized .sidebar .brand-text,
            .sidebar.minimized .brand-text,
            .sidebar-is-minimized .sidebar .menu-label,
            .sidebar.minimized .menu-label,
            .sidebar-is-minimized .sidebar .nav-text,
            .sidebar.minimized .nav-text,
            .sidebar-is-minimized .sidebar .user-info-text,
            .sidebar.minimized .user-info-text {
                display: block !important;
            }

            .sidebar-is-minimized .sidebar .brand,
            .sidebar.minimized .brand {
                flex-direction: row !important;
                justify-content: space-between !important;
            }

            .sidebar-is-minimized .sidebar .nav-item,
            .sidebar.minimized .nav-item {
                justify-content: flex-start !important;
                padding: 0.8rem 1rem !important;
                width: 100% !important;
            }

            .sidebar-is-minimized .sidebar .user-profile-card,
            .sidebar.minimized .user-profile-card {
                flex-direction: row !important;
                justify-content: space-between !important;
            }
        }
    </style>
</head>
<body>
    @php
        $navItems = [
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard'), 'icon' => 'bi bi-columns-gap'],
            ['label' => 'Transaksi Harian', 'url' => route('transaksi_harian'), 'active' => request()->routeIs('transaksi_harian'), 'icon' => 'bi bi-arrow-left-right'],
            ['label' => 'Katalog Barang', 'url' => route('katalog_barang'), 'active' => request()->routeIs('katalog_barang'), 'icon' => 'bi bi-bag-heart'],
            ['label' => 'Stok', 'url' => route('stok'), 'active' => request()->routeIs('stok'), 'icon' => 'bi bi-box-seam'],
            ['label' => 'Pengaturan', 'url' => route('pengaturan'), 'active' => request()->routeIs('pengaturan'), 'icon' => 'bi bi-gear'],
        ];
    @endphp

    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <div class="brand-left" id="brandLogoArea">
                    <div class="brand-icon">
                        <img src="{{ asset('images/logo-sekar-garden.jpg') }}" alt="Logo Sekar Garden" class="brand-img">
                    </div>
                    <div class="brand-text">Sekar Garden</div>
                </div>
                <button type="button" 
                        class="btn-toggle-sidebar" 
                        id="sidebarToggle" 
                        onclick="window.toggleSidebar()" 
                        aria-label="Toggle Sidebar">
                    <i class="bi bi-chevron-left" id="sidebarToggleIcon"></i>
                </button>
            </div>

            <div class="menu-label">Menu Utama</div>
            <nav class="nav-menu mb-3" aria-label="Sidebar menu">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}" 
                       class="nav-item {{ $item['active'] ? 'active' : '' }}">
                        <span class="icon"><i class="{{ $item['icon'] }}"></i></span>
                        <span class="nav-text">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            @auth
                <div class="user-profile-card">
                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}
                        </div>
                        <div class="user-info-text text-truncate">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.85rem;">{{ Auth::user()->nama }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                        @csrf
                        <button type="submit" 
                                class="btn-logout">
                            <i class="bi bi-box-arrow-right fs-6"></i>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <main class="content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Script: Hide dengan tombol <, Unhide dengan double-click icon mana pun --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var sidebar   = document.getElementById('sidebar');
            var toggleBtn = document.getElementById('sidebarToggle');
            if (!sidebar) return;

            // Sinkronisasi class saat halaman pertama kali dibuka
            if (localStorage.getItem('sidebar_minimized') === 'true') {
                sidebar.classList.add('minimized');
                document.documentElement.classList.add('sidebar-is-minimized');
            }

            function isMinimized() {
                return sidebar.classList.contains('minimized');
            }

            function minimize() {
                sidebar.classList.add('minimized');
                document.documentElement.classList.add('sidebar-is-minimized');
                localStorage.setItem('sidebar_minimized', 'true');
            }

            function expand() {
                sidebar.classList.remove('minimized');
                document.documentElement.classList.remove('sidebar-is-minimized');
                localStorage.setItem('sidebar_minimized', 'false');
            }

            // Tombol < → sembunyikan navbar
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    minimize();
                });
            }

            // ----------------------------------------------------------------
            // Saat sidebar MINIMIZE:
            // - Klik 1× pada nav-item → navigasi ke halaman (setelah 260ms)
            // - Double-click (2× cepat) → expand navbar, TIDAK navigasi
            //
            // Caranya: tunda navigasi 260ms. Jika dalam waktu itu ada klik
            // kedua (dblclick), batalkan navigasi dan expand.
            // ----------------------------------------------------------------
            var clickTimer  = null;
            var pendingHref = null;

            sidebar.querySelectorAll('.nav-item').forEach(function(navItem) {
                navItem.addEventListener('click', function(e) {
                    if (!isMinimized()) return; // biarkan navigasi normal saat expanded

                    e.preventDefault();
                    e.stopPropagation();

                    var href = navItem.getAttribute('href');

                    if (clickTimer) {
                        // Klik kedua datang sebelum timer habis → ini double-click → expand
                        clearTimeout(clickTimer);
                        clickTimer  = null;
                        pendingHref = null;
                        expand();
                    } else {
                        // Klik pertama → tunda navigasi, tunggu apakah ada klik kedua
                        pendingHref = href;
                        clickTimer  = setTimeout(function() {
                            clickTimer  = null;
                            // Tidak ada klik kedua → navigasi normal
                            if (pendingHref) {
                                window.location.href = pendingHref;
                            }
                            pendingHref = null;
                        }, 260);
                    }
                });
            });

            // Double-click pada logo, avatar, atau area lain sidebar saat minimize → expand
            sidebar.addEventListener('dblclick', function(e) {
                if (!isMinimized()) return;
                if (e.target.closest('.btn-logout')) return;
                if (e.target.closest('.nav-item')) return; // sudah ditangani di atas
                e.preventDefault();
                expand();
            });

            // Tutup alert saat tombol x (close) diklik
            document.addEventListener('click', function(e) {
                var closeBtn = e.target.closest('[data-bs-dismiss="alert"]');
                if (closeBtn) {
                    var alertBox = closeBtn.closest('.alert');
                    if (alertBox) {
                        alertBox.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
                        alertBox.style.opacity = '0';
                        alertBox.style.transform = 'translateY(-6px)';
                        setTimeout(function() {
                            alertBox.remove();
                        }, 200);
                    }
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
