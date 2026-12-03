@extends('layouts.main')

@section('title', 'Pengaturan')

@section('content')
    <div class="settings-page">
        <div class="page-header">
            <div>
                <h1 class="page-title">Pengaturan Akun</h1>
                <p class="page-subtitle">Kelola keamanan dan kata sandi akun Anda</p>
            </div>
        </div>

        {{-- Grid 2 Kolom --}}
        <div class="settings-grid">

            {{-- Kolom Kiri: Ubah Kata Sandi --}}
            <div class="settings-card">
                <div class="settings-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="settings-icon-wrap">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <h2 class="settings-card-title">Ubah Kata Sandi</h2>
                            <p class="settings-card-subtitle">Perbarui kata sandi untuk mengamankan akun</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('pengaturan.password.update') }}" method="POST" class="card-body">
                    @csrf
                    @method('PUT')

                    {{-- Kata Sandi Saat Ini --}}
                    <div class="field-group">
                        <label for="current_password">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                        <div class="password-input-wrapper">
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi saat ini"
                                class="@error('current_password') is-invalid @enderror"
                                required
                            >
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('current_password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <span class="error-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Kata Sandi Baru --}}
                    <div class="field-group">
                        <label for="password">Kata Sandi Baru <span class="text-danger">*</span></label>
                        <div class="password-input-wrapper">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Masukkan kata sandi baru (min. 8 karakter)"
                                class="@error('password') is-invalid @enderror"
                                required
                            >
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="error-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Konfirmasi Kata Sandi Baru --}}
                    <div class="field-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                        <div class="password-input-wrapper">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi baru"
                                class="@error('password_confirmation') is-invalid @enderror"
                                required
                            >
                            <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('password_confirmation', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <span class="error-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end pt-2">
                        <button type="submit" class="primary-btn">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Kolom Kanan: Informasi Akun & Tips Keamanan --}}
            <div class="info-card">
                {{-- Ringkasan Profil Admin --}}
                <div class="info-card-header">
                    <div class="settings-icon-wrap soft">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div>
                        <h2 class="settings-card-title">Informasi Akun</h2>
                        <p class="settings-card-subtitle">Detail profil & tips keamanan</p>
                    </div>
                </div>

                <div class="info-card-body">
                    {{-- Avatar & Profil --}}
                    <div class="profile-section">
                        <div class="profile-avatar">
                            {{ strtoupper(substr($userName, 0, 1)) }}
                        </div>
                        <div class="profile-info">
                            <div class="profile-name">{{ $userName }}</div>
                            <div class="profile-email">{{ $userEmail }}</div>
                            <span class="role-badge">Administrator</span>
                        </div>
                    </div>

                    <hr class="info-divider">

                    {{-- Panduan Kata Sandi Aman --}}
                    <div class="tips-section">
                        <div class="tips-heading">
                            <i class="bi bi-lightbulb-fill me-1" style="color:#059669;"></i>
                            Panduan Kata Sandi Aman
                        </div>
                        <ul class="tips-list">
                            <li>
                                <i class="bi bi-check-circle-fill tip-check"></i>
                                <span>Minimal <strong>8 karakter</strong> panjangnya</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill tip-check"></i>
                                <span>Kombinasi huruf <strong>besar, kecil</strong>, dan <strong>angka</strong></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>{{-- /.settings-grid --}}
    </div>

    <style>
        .settings-page {
            min-height: 100%;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: clamp(1.8rem, 2vw, 2.2rem);
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.03em;
            margin-bottom: 0.2rem;
        }

        .page-subtitle {
            margin: 0;
            color: #64748B;
            font-size: 0.92rem;
        }

        /* Grid 2 kolom */
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: start;
        }

        @media (min-width: 900px) {
            .settings-grid {
                grid-template-columns: 1fr 360px;
            }
        }

        /* Kartu Ubah Kata Sandi */
        .settings-card {
            background: #FFFFFF;
            border: 1px solid #DCE6E0;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .settings-card-header {
            padding: 1.15rem 1.35rem;
            border-bottom: 1px solid #E2E8F0;
            background: #FFFFFF;
        }

        /* Kartu Info */
        .info-card {
            background: #FFFFFF;
            border: 1px solid #DCE6E0;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 1.15rem 1.35rem;
            border-bottom: 1px solid #E2E8F0;
            background: #FFFFFF;
        }

        .info-card-body {
            padding: 1.25rem 1.35rem;
            display: grid;
            gap: 1rem;
        }

        /* Ikon Header – Gaya Lembut (soft) */
        .settings-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .settings-card-title {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.01em;
        }

        .settings-card-subtitle {
            margin: 0.15rem 0 0;
            color: #64748B;
            font-size: 0.8rem;
        }

        /* Form */
        .card-body {
            padding: 1.35rem;
            display: grid;
            gap: 1.15rem;
        }

        .field-group {
            display: grid;
            gap: 0.45rem;
        }

        .field-group label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #64748B;
        }

        .password-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-input-wrapper input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            padding: 0.75rem 2.8rem 0.75rem 0.95rem;
            color: #0f172a;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .password-input-wrapper input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
            outline: none;
        }

        .password-input-wrapper input.is-invalid {
            border-color: #ef4444;
            background-color: #fef2f2;
        }

        .password-input-wrapper input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        }

        .toggle-password-btn {
            position: absolute;
            right: 0.85rem;
            background: none;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 0.25rem;
            font-size: 1.05rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s;
        }

        .toggle-password-btn:hover {
            color: #475569;
        }

        .error-feedback {
            color: #B91C1C;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .password-note {
            color: #64748b;
            font-size: 0.82rem;
            font-weight: 500;
        }

        .primary-btn {
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.4rem;
            font-weight: 700;
            font-size: 0.92rem;
            color: #ffffff;
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.2);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .primary-btn:hover {
            box-shadow: 0 8px 20px rgba(5, 150, 105, 0.28);
            transform: translateY(-1px);
        }

        .primary-btn:active {
            transform: translateY(0);
        }

        /* Profil Admin */
        .profile-section {
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .profile-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: #059669;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .profile-info {
            display: grid;
            gap: 0.1rem;
        }

        .profile-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0F172A;
        }

        .profile-email {
            font-size: 0.78rem;
            color: #64748B;
        }

        .role-badge {
            display: inline-block;
            margin-top: 0.25rem;
            padding: 0.15rem 0.6rem;
            border-radius: 999px;
            background: #ECFDF5;
            color: #047857;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .info-divider {
            border-color: #E2E8F0;
            margin: 0;
        }

        /* Tips Kata Sandi */
        .tips-section {
            display: grid;
            gap: 0.65rem;
        }

        .tips-heading {
            font-size: 0.84rem;
            font-weight: 700;
            color: #374151;
        }

        .tips-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.55rem;
        }

        .tips-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.82rem;
            color: #374151;
            line-height: 1.45;
        }

        .tip-check {
            color: #059669;
            font-size: 0.85rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }
    </style>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
@endsection
