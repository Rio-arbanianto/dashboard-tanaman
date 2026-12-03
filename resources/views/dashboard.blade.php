@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-page">
        <div class="page-header d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>

                <h1 class="page-title mb-1">Analitik &amp; Performa Pengelolaan dan Penjualan Tanaman</h1>
                <p class="page-subtitle">Laporan jangka panjang &amp; tren penjualan — Tahun {{ $currentYear }}</p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            @foreach ($stats as $idx => $stat)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card stat-card-{{ $idx }} h-100">
                        <div class="stat-icon stat-icon-{{ $idx }}">
                            <i class="{{ $stat['icon'] }}"></i>
                        </div>

                        <div class="stat-body">
                            <div class="stat-title">{{ $stat['title'] }}</div>
                            <div class="stat-value-row">
                                <div class="stat-value">{{ $stat['value'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @foreach ($stockSummaries as $idx => $summary)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="stat-card stock-summary-card stat-stock-{{ $idx }} h-100">
                        <div class="stat-icon {{ $summary['title'] === 'Inventaris' ? 'inventory-summary-icon' : 'plant-summary-icon' }}">
                            <i class="{{ $summary['icon'] }}"></i>
                        </div>
                        <div class="stat-body">
                            <div class="stat-title">{{ $summary['title'] }}</div>
                            <div class="stock-status-list">
                                <div class="stock-status-row">
                                    <span class="stock-status-label warning-text">
                                        <i class="bi bi-exclamation-circle-fill"></i> Hampir Habis
                                    </span>
                                    <span class="stock-pill warning-pill">{{ $summary['almost'] }}</span>
                                </div>
                                <div class="stock-status-row">
                                    <span class="stock-status-label danger-text">
                                        <i class="bi bi-x-circle-fill"></i> Habis
                                    </span>
                                    <span class="stock-pill danger-pill">{{ $summary['empty'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-4">
            <div class="col-12 col-xl-8">
                <div class="panel-card h-100">
                    <div class="panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h2 class="panel-title" id="chartTitle">Grafik Laba Bulanan</h2>
                            <p class="panel-subtitle" id="chartSubtitle">Performa laba tahunan</p>
                        </div>
                        <div class="chart-metric-tabs">
                            <button type="button" class="metric-tab active" data-metric="profit">
                                <i class="bi bi-cash-stack"></i> Laba
                            </button>
                            <button type="button" class="metric-tab" data-metric="quantity">
                                <i class="bi bi-box-seam"></i> Jumlah Terjual
                            </button>
                        </div>
                    </div>

                    <div class="chart-filter-bar">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <div class="chart-tabs">
                                <button class="chart-tab" data-period="weekly">Mingguan</button>
                                <button class="chart-tab active" data-period="monthly">Bulanan</button>
                                <button class="chart-tab" data-period="yearly">Tahunan</button>
                            </div>
                            <div class="chart-checklist" id="chartChecklist">
                                <label class="checklist-item" for="checkTanaman" title="Pilih untuk menampilkan grafik Tanaman">
                                    <input type="checkbox" id="checkTanaman" class="checklist-input" checked>
                                    <span class="checklist-box"><i class="bi bi-check2"></i></span>
                                    <span class="legend-dot tanaman-dot"></span>
                                    <span class="checklist-label">Tanaman</span>
                                </label>
                                <label class="checklist-item" for="checkInventaris" title="Pilih untuk menampilkan grafik Inventaris">
                                    <input type="checkbox" id="checkInventaris" class="checklist-input" checked>
                                    <span class="checklist-box"><i class="bi bi-check2"></i></span>
                                    <span class="legend-dot inventaris-dot"></span>
                                    <span class="checklist-label">Inventaris</span>
                                </label>
                            </div>
                        </div>
                        <div class="chart-selector-wrap">
                            <select id="chartMonthSelect" class="chart-select" style="display: none;">
                                @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $idx => $mName)
                                    <option value="{{ $idx }}" {{ $idx === $currentMonthIndex ? 'selected' : '' }}>{{ $mName }}</option>
                                @endforeach
                            </select>
                            <select id="chartYearSelect" class="chart-select">
                                @foreach ($availableYears as $year)
                                    <option value="{{ $year }}" {{ (int) $year === (int) $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                            <select id="chartYearFromSelect" class="chart-select" style="display: none;">
                                @foreach ($availableYears as $year)
                                    <option value="{{ $year }}" {{ (int) $year === (int) $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                            <select id="chartYearToSelect" class="chart-select" style="display: none;">
                                @foreach ($availableYears as $year)
                                    <option value="{{ $year }}" {{ (int) $year === (int) $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="chart-shell">
                        <div class="chart-scale" id="chartScale" aria-label="Skala grafik laba">
                            {{-- Filled by JS --}}
                        </div>

                        <div class="chart-wrap single-chart" id="chartBars">
                            {{-- Filled by JS --}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="panel-card top-plants-card h-100">
                    <div class="panel-header panel-header-tight">
                        <div>
                            <h2 class="panel-title">Penjualan Paling Laris</h2>
                            <p class="panel-subtitle">Produk dengan penjualan tertinggi</p>
                        </div>
                    </div>

                    <div class="top-sales-filter-bar" role="tablist" aria-label="Filter kategori penjualan terlaris">
                        <button type="button" class="top-sales-filter-btn active" data-filter="semua">Semua</button>
                        <button type="button" class="top-sales-filter-btn" data-filter="tanaman">Tanaman</button>
                        <button type="button" class="top-sales-filter-btn" data-filter="inventaris">Inventaris</button>
                    </div>

                    <div class="plant-list" id="topSalesList">
                        @php
                            $firstPlant = collect($topPlants)->first();
                            $maxSold = ($firstPlant && !empty($firstPlant['sold'])) ? (int) $firstPlant['sold'] : 1;
                        @endphp

                        @forelse ($topPlants as $index => $plant)
                            @php
                                $isInventory = strtolower(trim((string) ($plant['category'] ?? ''))) === 'inventaris';
                                $itemCategoryClass = $isInventory ? 'item-inventaris' : 'item-tanaman';
                                $badgeClass = $isInventory ? 'badge-inv' : 'badge-plant';
                                $fillClass = $isInventory ? 'fill-inv' : 'fill-tanaman';
                                $filterType = $isInventory ? 'inventaris' : 'tanaman';
                            @endphp
                            <div class="plant-item {{ $itemCategoryClass }}" data-category-type="{{ $filterType }}" data-sold="{{ $plant['sold'] }}">
                                <div class="plant-meta">
                                    <div class="plant-row">
                                        <span class="plant-index {{ $index === 0 ? 'rank-1' : ($index === 1 ? 'rank-2' : ($index === 2 ? 'rank-3' : '')) }}">{{ $index + 1 }}</span>
                                        <span class="plant-name">{{ Str::title($plant['name']) }}</span>
                                        <span class="plant-badge {{ $badgeClass }}">{{ $plant['category'] }}</span>
                                    </div>
                                    <div class="plant-qty">{{ $plant['sold'] }} unit terjual</div>
                                    <div class="progress-track">
                                        <div class="progress-fill {{ $fillClass }}" style="width: {{ ($plant['sold'] / $maxSold) * 100 }}%;"></div>
                                    </div>
                                    <div class="plant-revenue-label">Pendapatan: <strong>Rp {{ number_format($plant['revenue'], 0, ',', '.') }}</strong></div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state py-4 text-center">Belum ada data penjualan</div>
                        @endforelse

                        <div class="empty-state py-4 text-center" id="topSalesEmpty" style="display: none;">
                            Belum ada produk pada kategori ini
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-12">
                <div class="warning-card">
                    <div class="warning-header">
                        <div class="warning-title">
                            <div class="warning-icon-wrap">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <div>
                                <h3 class="warning-heading">Peringatan Stok Menipis</h3>
                                <p class="warning-subheading">Daftar produk yang perlu segera di-restock</p>
                            </div>
                        </div>
                        <a href="{{ route('transaksi_harian') }}" class="restock-btn">
                            <i class="bi bi-box-arrow-in-down"></i>
                            <span>Restok Barang</span>
                        </a>
                    </div>

                    <div class="table-responsive m-0">
                        <table class="warning-table">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Kelompok</th>
                                    <th class="text-right">Sisa Stok</th>
                                    <th class="text-right">Terjual</th>
                                    <th class="text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($criticalStocks) === 0)
                                    <tr>
                                        <td colspan="5" class="empty-state">Semua stok aman</td>
                                    </tr>
                                @else
                                    @foreach ($criticalStocks as $index => $item)
                                        @php
                                            $stockStatus = $item['stock'] === 0 ? 'Habis' : 'Hampir Habis';
                                            $stockStatusClass = $item['stock'] === 0 ? 'danger' : 'warning';
                                            $isInitiallyVisible = $index < 10;
                                        @endphp
                                        <tr class="stock-row-{{ $stockStatusClass }} warning-stock-row" style="{{ $isInitiallyVisible ? '' : 'display: none;' }}">
                                            <td class="table-name">{{ Str::title($item['name']) }}</td>
                                            <td class="table-group">{{ $item['group'] }}</td>
                                            <td class="text-right table-stock table-stock-{{ $stockStatusClass }}">{{ $item['stock'] }}</td>
                                            <td class="text-right">{{ $item['sold'] }}</td>
                                            <td class="text-right">
                                                <span class="status-badge {{ $stockStatusClass }}">{{ $stockStatus }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if (count($criticalStocks) > 0)
                        <div class="warning-pagination" aria-label="Navigasi peringatan stok">
                            <button type="button" class="pagination-btn" id="warningPrevBtn" aria-label="Halaman sebelumnya" title="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></button>
                            <span id="warningPageInfo" class="warning-page-info">Halaman 1 dari {{ max(1, (int) ceil(count($criticalStocks) / 10)) }}</span>
                            <button type="button" class="pagination-btn" id="warningNextBtn" aria-label="Halaman berikutnya" title="Halaman berikutnya" {{ count($criticalStocks) <= 10 ? 'disabled' : '' }}><i class="bi bi-chevron-right"></i></button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .dashboard-page {
            min-height: 100%;
        }

        .page-title {
            font-size: clamp(1.8rem, 2vw, 2.3rem);
            font-weight: 800;
            color: #1b2d1f;
            letter-spacing: -0.03em;
        }

        .page-subtitle {
            margin: 0;
            color: #5e6f63;
            font-size: 0.92rem;
        }

        .stat-card {
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            background: #FFFFFF;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            padding: 1.1rem 1.1rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
        }

        .stat-card-0 {
            background: linear-gradient(135deg, #F8FAFC 0%, #FFFFFF 100%);
            border-color: #CBD5E1;
        }

        .stat-card-1 {
            background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%);
            border-color: #86EFAC;
        }

        .stat-stock-0 {
            background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%);
            border-color: #86EFAC;
        }

        .stat-stock-1 {
            background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 100%);
            border-color: #93C5FD;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            border: 0;
        }

        .stat-icon-0 {
            background: #F1F5F9;
            color: #475569;
        }

        .stat-icon-1 {
            background: #DCFCE7;
            color: #1C8849;
        }

        .plant-summary-icon {
            background: #DCFCE7;
            color: #1C8849;
        }

        .inventory-summary-icon {
            background: #DBEAFE;
            color: #2563EB;
        }

        .stat-body {
            min-width: 0;
            flex: 1;
        }

        .stat-title {
            font-size: 0.78rem;
            color: #5e6f63;
            font-weight: 600;
            margin-bottom: 0.3rem;
        }

        .stat-value-row {
            display: flex;
            align-items: baseline;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .stat-value {
            font-size: clamp(1.2rem, 2vw, 1.6rem);
            font-weight: 800;
            color: #1c2f20;
            line-height: 1.2;
        }

        .stock-summary-card {
            align-items: center;
        }

        .stock-status-list {
            display: grid;
            gap: 0.45rem;
            margin-top: 0.5rem;
        }

        .stock-status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.78rem;
        }

        .stock-status-label {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .warning-text {
            color: #865b11;
        }

        .danger-text {
            color: #a6382d;
        }

        .stock-pill {
            min-width: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-weight: 800;
        }

        .warning-pill {
            background: linear-gradient(135deg, #fff1b8 0%, #f7ce62 100%);
            color: #7a5200;
            border: 1px solid rgba(217, 164, 0, 0.22);
        }

        .danger-pill {
            background: linear-gradient(135deg, #ffe0de 0%, #f5aaa4 100%);
            color: #a12820;
            border: 1px solid rgba(196, 57, 43, 0.18);
        }

        .stat-trend {
            margin-top: 0.35rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .stat-trend.positive {
            color: #1d8c58;
        }

        .stat-trend.negative {
            color: #c74a44;
        }

        .panel-card {
            border: 1px solid rgba(17, 24, 39, 0.06);
            border-radius: 18px;
            box-shadow: 0 10px 22px rgba(17, 24, 39, 0.04);
            padding: 1.25rem 1.2rem;
        }

        .row > .col-xl-8 > .panel-card {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.98) 0%, rgba(238, 248, 242, 0.92) 100%);
        }

        .panel-card.top-plants-card,
        .row > .col-xl-4 > .panel-card {
            background: #FFFFFF;
            border: 1px solid #DCE6E0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .top-plants-card .panel-title {
            color: #0F172A;
            font-weight: 800;
        }

        .top-plants-card .panel-subtitle {
            color: #64748B;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .panel-header-tight {
            margin-bottom: 1rem;
        }

        .panel-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            color: #1f3528;
        }

        .panel-subtitle {
            margin: 0.25rem 0 0;
            font-size: 0.8rem;
            color: #6b7b6f;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 0.42rem 0.7rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .pill.positive {
            background: #eaf9ef;
            color: #1e874f;
        }

        .chart-shell {
            display: grid;
            grid-template-columns: 90px minmax(0, 1fr);
            align-items: stretch;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .chart-scale {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 0.5rem 0 1.35rem;
            color: #5f6f63;
            font-size: 0.7rem;
            font-weight: 700;
            text-align: right;
        }

        .chart-wrap {
            display: grid;
            grid-template-columns: repeat(9, minmax(0, 1fr));
            align-items: end;
            gap: 1rem;
            height: 350px;
            padding: 1.5rem 0.9rem 0.65rem;
            border: 1px solid rgba(17, 24, 39, 0.04);
            border-radius: 16px;
            background: linear-gradient(to top, rgba(33, 122, 80, 0.03), rgba(33, 122, 80, 0.01));
        }

        .chart-column {
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 0.7rem;
        }

        .single-chart {
            grid-template-columns: repeat(9, minmax(0, 1fr));
        }

        .single-bar-wrap {
            display: flex;
            align-items: end;
            justify-content: center;
            width: 100%;
            height: 100%;
            padding: 0 0.15rem;
            position: relative;
        }

        .single-bar-wrap::before {
            content: "";
            position: absolute;
            inset: 0 0 0 0;
            background: linear-gradient(to top, rgba(17, 24, 39, 0.03), transparent);
            border-radius: 12px 12px 0 0;
        }

        .chart-bar {
            width: 42px;
            min-height: 25px;
            border-radius: 14px 14px 8px 8px;
            box-shadow: 0 10px 18px rgba(34, 139, 83, 0.12);
            transition: all 0.25s ease;
            position: relative;
            z-index: 1;
        }

        .dual-bar-wrap {
            display: flex;
            align-items: end;
            justify-content: center;
            gap: 5px;
            width: 100%;
            height: 100%;
            padding: 0 0.15rem;
            position: relative;
        }

        .dual-bar-wrap::before {
            content: "";
            position: absolute;
            inset: 0 0 0 0;
            background: linear-gradient(to top, rgba(17, 24, 39, 0.03), transparent);
            border-radius: 12px 12px 0 0;
        }

        .dual-bar-wrap .chart-bar {
            width: 22px;
            min-height: 12px;
            border-radius: 8px 8px 4px 4px;
        }

        .dual-bar-wrap.single-category .chart-bar {
            width: 32px;
            border-radius: 10px 10px 6px 6px;
        }

        .sales-bar {
            background: linear-gradient(180deg, #9ad8a7 0%, #66bb7e 100%);
        }

        .profit-bar {
            background: linear-gradient(180deg, #f2d48f 0%, #d99d3c 100%);
        }

        .tanaman-bar {
            background: linear-gradient(180deg, #62cc8b 0%, #1c8849 100%);
            box-shadow: 0 8px 16px rgba(28, 136, 73, 0.18);
        }

        .inventaris-bar {
            background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.18);
        }

        .chart-label {
            font-size: 0.72rem;
            color: #5d6d62;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .chart-bar-value {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.62rem;
            font-weight: 700;
            color: #3d5242;
            white-space: nowrap;
            text-align: center;
            line-height: 1;
            margin-bottom: 4px;
            z-index: 2;
            pointer-events: none;
        }

        /* Saat kedua batang muncul dan tingginya berdekatan, offset label agar tidak tumpang tindih */
        .dual-bar-wrap:not(.single-category) .chart-bar.offset-value-high .chart-bar-value {
            margin-bottom: 16px;
        }

        .dual-bar-wrap:not(.single-category) .chart-bar.offset-value-low .chart-bar-value {
            margin-bottom: 3px;
        }

        .top-sales-filter-bar {
            display: flex;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            padding: 3px;
            border-radius: 10px;
            gap: 4px;
            margin-bottom: 1rem;
        }

        .top-sales-filter-btn {
            flex: 1;
            border: none;
            background: transparent;
            padding: 0.35rem 0.6rem;
            border-radius: 7px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748B;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .top-sales-filter-btn:hover {
            color: #0F172A;
            background: rgba(255, 255, 255, 0.7);
        }

        .top-sales-filter-btn.active {
            background: #FFFFFF;
            color: #0F172A;
            font-weight: 700;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }

        .top-sales-filter-btn[data-filter="tanaman"].active {
            color: #047857;
        }

        .top-sales-filter-btn[data-filter="inventaris"].active {
            color: #1D4ED8;
        }

        .plant-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            max-height: 22rem;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding-right: 0.25rem;
        }

        .plant-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.85rem 0.95rem;
            border-radius: 14px;
            transition: all 0.2s ease;
        }

        .plant-item.item-tanaman {
            background: #F6FBF8;
            border: 1px solid #D1FAE5;
        }

        .plant-item.item-inventaris {
            background: #F6F9FE;
            border: 1px solid #DBEAFE;
        }

        .plant-meta {
            width: 100%;
        }

        .plant-row {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .plant-index {
            color: #64748B;
            font-size: 0.82rem;
            font-weight: 700;
            min-width: 16px;
        }

        .plant-name {
            font-size: 0.92rem;
            font-weight: 600;
            color: #0F172A;
            text-transform: capitalize;
        }

        .plant-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            line-height: 1.2;
        }

        .plant-badge.badge-plant,
        .item-tanaman .plant-badge {
            background: #ECFDF5;
            color: #047857;
        }

        .plant-badge.badge-inv,
        .item-inventaris .plant-badge {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .plant-qty {
            margin-top: 0.35rem;
            font-size: 0.75rem;
            color: #475569;
            font-weight: 500;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #E2E8F0;
            border-radius: 9999px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            border-radius: 9999px;
            transition: width 0.7s ease;
        }

        .progress-fill.fill-tanaman,
        .item-tanaman .progress-fill {
            background: #10B981;
        }

        .progress-fill.fill-inv,
        .item-inventaris .progress-fill {
            background: #3B82F6;
        }

        .plant-revenue-label {
            margin-top: 0.45rem;
            font-size: 0.75rem;
            color: #64748B;
        }

        .plant-revenue-label strong {
            color: #0F172A;
            font-weight: 700;
        }

        .warning-card {
            background: #FFFFFF;
            border: 1px solid #FECACA;
            border-top: 3px solid #EF4444;
            border-radius: 16px;
            box-shadow: 0 10px 22px rgba(17, 24, 39, 0.04);
            overflow: hidden;
            padding: 0;
        }

        .warning-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.1rem 1.25rem;
            background: #FEF2F2;
            border-bottom: 1px solid #FECACA;
            margin-bottom: 0;
        }

        .warning-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .warning-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #FEE2E2;
            color: #DC2626;
            border: 1px solid #FECACA;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .warning-heading {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.01em;
        }

        .warning-subheading {
            margin: 0.15rem 0 0;
            color: #64748B;
            font-size: 0.8rem;
        }

        .restock-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.95rem;
            border-radius: 10px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #0F172A;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            flex-shrink: 0;
        }

        .restock-btn:hover {
            text-decoration: none;
            background: #F8FAFC;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .warning-table {
            width: 100%;
            border-collapse: collapse;
            background: #FFFFFF;
        }

        .warning-table th,
        .warning-table td {
            padding: 0.85rem 1.25rem;
            border-bottom: 1px solid #F1F5F9;
            text-align: left;
            vertical-align: middle;
            background: #FFFFFF;
        }

        .warning-table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 700;
            border-bottom: 1px solid #F1F5F9;
            background: #FFFFFF;
        }

        .warning-table tbody tr {
            background: #FFFFFF;
            transition: background 0.15s ease;
        }

        .warning-table tbody tr:hover td {
            background: #F8FAFC;
        }

        .warning-table tbody tr:last-child td {
            border-bottom: none;
        }

        .warning-pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
            padding: 0.85rem 1.25rem 1rem;
            border-top: 1px solid #F1F5F9;
            background: #FFFFFF;
        }

        .warning-pagination .pagination-btn {
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #475569;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .warning-pagination .pagination-btn:hover:not(:disabled) {
            background: #F8FAFC;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .warning-pagination .pagination-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .warning-page-info {
            font-size: 0.85rem;
            color: #64748B;
            font-weight: 700;
        }

        .table-name {
            color: #0F172A;
            font-weight: 500;
            text-transform: capitalize;
        }

        .table-group {
            color: #334155;
            font-weight: 400;
        }

        .table-stock {
            font-weight: 700;
        }

        .table-stock-danger {
            color: #DC2626;
        }

        .table-stock-warning {
            color: #D97706;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: 0.01em;
        }

        .status-badge.danger {
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        .status-badge.warning {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }

        .empty-state {
            text-align: center;
            color: #64748B;
            font-weight: 600;
            padding: 1.5rem !important;
        }

        .text-right {
            text-align: right;
        }

        .chart-metric-tabs {
            display: inline-flex;
            background: #edf3ee;
            border-radius: 10px;
            padding: 3px;
            gap: 3px;
        }

        .metric-tab {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.45rem 0.95rem;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #55695b;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .metric-tab:hover {
            color: #1a4d2e;
        }

        .metric-tab.active {
            background: #ffffff;
            color: #18693b;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.08);
        }

        .chart-checklist {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            background: #f1f5f2;
            padding: 3px 6px;
            border-radius: 10px;
        }

        .checklist-item {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            cursor: pointer;
            font-size: 0.76rem;
            font-weight: 700;
            color: #4a5c50;
            user-select: none;
            margin: 0;
            padding: 0.28rem 0.5rem;
            border-radius: 7px;
            transition: all 0.2s ease;
        }

        .checklist-item:hover {
            background: rgba(17, 24, 39, 0.05);
        }

        .checklist-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
            pointer-events: none;
        }

        .checklist-box {
            width: 15px;
            height: 15px;
            border: 2px solid #94a3b8;
            border-radius: 4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: transparent;
            font-size: 0.72rem;
            font-weight: 900;
            line-height: 1;
            transition: all 0.18s ease;
        }

        .checklist-input:checked + .checklist-box {
            background: #1c8849;
            border-color: #1c8849;
            color: #ffffff;
        }

        #checkInventaris:checked + .checklist-box {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .checklist-label {
            line-height: 1;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 3px;
            display: inline-block;
        }

        .legend-dot.tanaman-dot {
            background: linear-gradient(180deg, #62cc8b 0%, #1c8849 100%);
        }

        .legend-dot.inventaris-dot {
            background: linear-gradient(180deg, #60a5fa 0%, #2563eb 100%);
        }

        .chart-filter-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .chart-tabs {
            display: flex;
            background: #f1f5f2;
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
        }

        .chart-tab {
            padding: 0.45rem 0.85rem;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #5e6f63;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .chart-tab:hover {
            color: #1b2d1f;
        }

        .chart-tab.active {
            background: #ffffff;
            color: #18693b;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.08);
        }

        .chart-selector-wrap {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .chart-select {
            padding: 0.42rem 0.7rem;
            border: 1px solid rgba(17, 24, 39, 0.12);
            border-radius: 8px;
            background: #ffffff;
            color: #1b2d1f;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            outline: none;
            transition: border-color 0.2s ease;
            -webkit-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%235e6f63' d='M3 4.5L6 7.5L9 4.5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.5rem center;
            padding-right: 1.6rem;
        }

        .chart-select:focus {
            border-color: #18693b;
        }

        @media (max-width: 767.98px) {
            .stat-card {
                padding: 1rem;
            }

            .panel-card {
                padding: 1rem;
            }

            .chart-shell {
                grid-template-columns: 70px minmax(0, 1fr);
            }

            .chart-wrap {
                gap: 0.5rem;
                height: 290px;
            }

            .dual-bar-wrap .chart-bar {
                width: 14px;
                border-radius: 6px 6px 3px 3px;
            }

            .dual-bar-wrap.single-category .chart-bar {
                width: 20px;
            }

            .dual-bar-wrap {
                gap: 2px;
            }

            .chart-scale {
                font-size: 0.62rem;
                padding-bottom: 1rem;
            }

            .warning-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .chart-filter-bar {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.chart-tab');
            const metricTabs = document.querySelectorAll('.metric-tab');
            const monthSelect = document.getElementById('chartMonthSelect');
            const yearSelect = document.getElementById('chartYearSelect');
            const yearFromSelect = document.getElementById('chartYearFromSelect');
            const yearToSelect = document.getElementById('chartYearToSelect');
            const chartScale = document.getElementById('chartScale');
            const chartBars = document.getElementById('chartBars');
            const chartTitle = document.getElementById('chartTitle');
            const chartSubtitle = document.getElementById('chartSubtitle');
            const checkTanaman = document.getElementById('checkTanaman');
            const checkInventaris = document.getElementById('checkInventaris');

            const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

            // Dynamic data from controller
            const chartData = @json($chartData);

            let currentPeriod = 'monthly';
            let currentMetric = 'profit'; // 'profit' or 'quantity'

            function formatRupiah(num) {
                return 'Rp ' + num.toLocaleString('id-ID');
            }

            function shortRupiah(num) {
                if (num >= 1000000000) return (num / 1000000000).toFixed(2).replace('.', ',') + ' M';
                if (num >= 1000000) return (num / 1000000).toFixed(2).replace('.', ',') + ' jt';
                if (num >= 1000) return (num / 1000).toFixed(0) + ' rb';
                return num.toString();
            }

            function calculateStep(maxValue) {
                if (maxValue <= 0) return 500000;
                const targetSteps = 5;
                const rawStep = maxValue / targetSteps;
                const magnitude = Math.pow(10, Math.floor(Math.log10(rawStep)));
                const normalized = rawStep / magnitude;

                let multiplier;
                if (normalized < 1.5) {
                    multiplier = 1;
                } else if (normalized < 3.5) {
                    multiplier = 2;
                } else if (normalized < 7.5) {
                    multiplier = 5;
                } else {
                    multiplier = 10;
                }

                return Math.max(1, multiplier * magnitude);
            }

            function calculateQtyStep(maxValue) {
                if (maxValue <= 0) return 2;
                if (maxValue <= 5) return 1;
                if (maxValue <= 10) return 2;
                if (maxValue <= 25) return 5;
                if (maxValue <= 50) return 10;
                const targetSteps = 5;
                const rawStep = maxValue / targetSteps;
                const magnitude = Math.pow(10, Math.floor(Math.log10(rawStep)));
                const normalized = rawStep / magnitude;
                let multiplier = 1;
                if (normalized >= 5) multiplier = 5;
                else if (normalized >= 2) multiplier = 2;
                return Math.max(1, multiplier * magnitude);
            }

            function renderChart(data, colCount) {
                if (!data || data.length === 0) {
                    chartBars.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;width:100%;color:#6b7b6f;font-weight:600;">Data tidak tersedia</div>';
                    chartScale.innerHTML = '';
                    return;
                }

                const showTanaman = checkTanaman ? checkTanaman.checked : true;
                const showInventaris = checkInventaris ? checkInventaris.checked : true;
                const singleCat = (showTanaman && !showInventaris) || (!showTanaman && showInventaris);

                if (currentMetric === 'profit') {
                    const maxValue = Math.max(...data.map(d => {
                        const vals = [0];
                        if (showTanaman) vals.push(d.tanaman || 0);
                        if (showInventaris) vals.push(d.inventaris || 0);
                        return Math.max(...vals);
                    }), 0);
                    const step = calculateStep(maxValue);
                    const niceMax = maxValue > 0 ? ((maxValue - (maxValue % step)) + step) : step;
                    const numSteps = Math.max(1, Math.round(niceMax / step));

                    // Render scale
                    let scaleHtml = '';
                    for (let i = numSteps; i >= 0; i--) {
                        scaleHtml += '<span>' + formatRupiah(Math.round(i * step)) + '</span>';
                    }
                    chartScale.innerHTML = scaleHtml;

                    // Render profit bars
                    chartBars.style.gridTemplateColumns = 'repeat(' + colCount + ', minmax(0, 1fr))';
                    let barsHtml = '';
                    data.forEach(function(item) {
                        const tVal = item.tanaman || 0;
                        const iVal = item.inventaris || 0;
                        const tHeight = (showTanaman && tVal > 0 && niceMax > 0) ? Math.min(100, Math.max(12, (tVal / niceMax) * 100)) : 0;
                        const iHeight = (showInventaris && iVal > 0 && niceMax > 0) ? Math.min(100, Math.max(12, (iVal / niceMax) * 100)) : 0;

                        // Cek apakah kedua label berisiko tabrakan (keduanya aktif, ada nilai, dan tinggi relatif berdekatan)
                        let tOffsetClass = '';
                        let iOffsetClass = '';
                        if (showTanaman && showInventaris && tVal > 0 && iVal > 0 && !singleCat) {
                            if (Math.abs(tHeight - iHeight) < 14) {
                                tOffsetClass = ' offset-value-high';
                                iOffsetClass = ' offset-value-low';
                            }
                        }

                        let barsContent = '';
                        if (showTanaman) {
                            barsContent += '<div class="chart-bar tanaman-bar' + tOffsetClass + '" style="height:' + tHeight + '%;' + (tVal <= 0 ? 'display:none;' : '') + '" title="Laba Tanaman: ' + formatRupiah(tVal) + '">' +
                                '<div class="chart-bar-value">' + (tVal > 0 ? shortRupiah(tVal) : '') + '</div>' +
                                '</div>';
                        }
                        if (showInventaris) {
                            barsContent += '<div class="chart-bar inventaris-bar' + iOffsetClass + '" style="height:' + iHeight + '%;' + (iVal <= 0 ? 'display:none;' : '') + '" title="Laba Inventaris: ' + formatRupiah(iVal) + '">' +
                                '<div class="chart-bar-value">' + (iVal > 0 ? shortRupiah(iVal) : '') + '</div>' +
                                '</div>';
                        }

                        barsHtml += '<div class="chart-column">' +
                            '<div class="dual-bar-wrap' + (singleCat ? ' single-category' : '') + '">' +
                            barsContent +
                            '</div>' +
                            '<div class="chart-label">' + item.label + '</div>' +
                            '</div>';
                    });
                    chartBars.innerHTML = barsHtml;
                } else {
                    // Quantity metric
                    const maxValue = Math.max(...data.map(d => {
                        const vals = [0];
                        if (showTanaman) vals.push(d.tanaman || 0);
                        if (showInventaris) vals.push(d.inventaris || 0);
                        return Math.max(...vals);
                    }), 0);
                    const step = calculateQtyStep(maxValue);
                    const niceMax = maxValue > 0 ? ((maxValue - (maxValue % step)) + step) : (step * 5);
                    const numSteps = Math.max(1, Math.round(niceMax / step));

                    // Render scale
                    let scaleHtml = '';
                    for (let i = numSteps; i >= 0; i--) {
                        scaleHtml += '<span>' + (i * step) + ' unit</span>';
                    }
                    chartScale.innerHTML = scaleHtml;

                    // Render quantity bars
                    chartBars.style.gridTemplateColumns = 'repeat(' + colCount + ', minmax(0, 1fr))';
                    let barsHtml = '';
                    data.forEach(function(item) {
                        const tVal = item.tanaman || 0;
                        const iVal = item.inventaris || 0;
                        const tHeight = (showTanaman && tVal > 0 && niceMax > 0) ? Math.min(100, Math.max(12, (tVal / niceMax) * 100)) : 0;
                        const iHeight = (showInventaris && iVal > 0 && niceMax > 0) ? Math.min(100, Math.max(12, (iVal / niceMax) * 100)) : 0;

                        // Cek apakah kedua label berisiko tabrakan (keduanya aktif, ada nilai, dan tinggi relatif berdekatan)
                        let tOffsetClass = '';
                        let iOffsetClass = '';
                        if (showTanaman && showInventaris && tVal > 0 && iVal > 0 && !singleCat) {
                            if (Math.abs(tHeight - iHeight) < 14) {
                                tOffsetClass = ' offset-value-high';
                                iOffsetClass = ' offset-value-low';
                            }
                        }

                        let barsContent = '';
                        if (showTanaman) {
                            barsContent += '<div class="chart-bar tanaman-bar' + tOffsetClass + '" style="height:' + tHeight + '%;' + (tVal <= 0 ? 'display:none;' : '') + '" title="Tanaman: ' + tVal + ' unit">' +
                                '<div class="chart-bar-value">' + (tVal > 0 ? tVal : '') + '</div>' +
                                '</div>';
                        }
                        if (showInventaris) {
                            barsContent += '<div class="chart-bar inventaris-bar' + iOffsetClass + '" style="height:' + iHeight + '%;' + (iVal <= 0 ? 'display:none;' : '') + '" title="Inventaris: ' + iVal + ' unit">' +
                                '<div class="chart-bar-value">' + (iVal > 0 ? iVal : '') + '</div>' +
                                '</div>';
                        }

                        barsHtml += '<div class="chart-column">' +
                            '<div class="dual-bar-wrap' + (singleCat ? ' single-category' : '') + '">' +
                            barsContent +
                            '</div>' +
                            '<div class="chart-label">' + item.label + '</div>' +
                            '</div>';
                    });
                    chartBars.innerHTML = barsHtml;
                }
            }

            function updateChart() {
                const year = yearSelect.value;
                const month = parseInt(monthSelect.value);
                const dataset = (chartData[currentMetric] || chartData);

                const showTanaman = checkTanaman ? checkTanaman.checked : true;
                const showInventaris = checkInventaris ? checkInventaris.checked : true;

                let catTitle = 'Tanaman & Inventaris';
                if (showTanaman && !showInventaris) catTitle = 'Tanaman';
                else if (!showTanaman && showInventaris) catTitle = 'Inventaris';

                if (currentPeriod === 'weekly') {
                    const yearData = (dataset.weekly && dataset.weekly[year]) ? dataset.weekly[year] : {};
                    const weekData = yearData[month] || [
                        {label:'Mg 1', value:0, tanaman:0, inventaris:0},
                        {label:'Mg 2', value:0, tanaman:0, inventaris:0},
                        {label:'Mg 3', value:0, tanaman:0, inventaris:0},
                        {label:'Mg 4', value:0, tanaman:0, inventaris:0}
                    ];
                    if (currentMetric === 'profit') {
                        chartTitle.textContent = 'Grafik Laba Mingguan';
                        chartSubtitle.textContent = catTitle + ' — ' + monthNames[month] + ' ' + year;
                    } else {
                        chartTitle.textContent = 'Grafik Jumlah Terjual Mingguan';
                        chartSubtitle.textContent = catTitle + ' — ' + monthNames[month] + ' ' + year;
                    }
                    renderChart(weekData, weekData ? weekData.length : 4);
                } else if (currentPeriod === 'monthly') {
                    const monthData = (dataset.monthly && dataset.monthly[year]) ? dataset.monthly[year] : null;
                    if (currentMetric === 'profit') {
                        chartTitle.textContent = 'Grafik Laba Bulanan';
                        chartSubtitle.textContent = 'Performa laba ' + catTitle.toLowerCase() + ' — Tahun ' + year;
                    } else {
                        chartTitle.textContent = 'Grafik Jumlah Terjual Bulanan';
                        chartSubtitle.textContent = 'Volume penjualan ' + catTitle.toLowerCase() + ' — Tahun ' + year;
                    }
                    renderChart(monthData, monthData ? monthData.length : 12);
                } else {
                    const fromYear = Number(yearFromSelect.value);
                    const toYear = Number(yearToSelect.value);
                    const normalizedFrom = Math.min(fromYear, toYear);
                    const normalizedTo = Math.max(fromYear, toYear);
                    if (yearFromSelect && yearToSelect) {
                        yearFromSelect.value = normalizedFrom;
                        yearToSelect.value = normalizedTo;
                    }

                    const yearlyList = dataset.yearly || [];
                    const yearlyRangeData = yearlyList.filter(function(item) {
                        const itemYear = Number(item.label);
                        return itemYear >= normalizedFrom && itemYear <= normalizedTo;
                    });

                    if (currentMetric === 'profit') {
                        chartTitle.textContent = 'Grafik Laba Tahunan';
                        chartSubtitle.textContent = 'Tren performa laba ' + catTitle.toLowerCase() + ' — ' + normalizedFrom + ' sampai ' + normalizedTo;
                    } else {
                        chartTitle.textContent = 'Grafik Jumlah Terjual Tahunan';
                        chartSubtitle.textContent = 'Tren volume penjualan ' + catTitle.toLowerCase() + ' — ' + normalizedFrom + ' sampai ' + normalizedTo;
                    }
                    renderChart(yearlyRangeData.length ? yearlyRangeData : yearlyList, yearlyList.length);
                }
            }

            function updateSelectors() {
                if (currentPeriod === 'weekly') {
                    monthSelect.style.display = '';
                    yearSelect.style.display = '';
                    if (yearFromSelect) yearFromSelect.style.display = 'none';
                    if (yearToSelect) yearToSelect.style.display = 'none';
                } else if (currentPeriod === 'monthly') {
                    monthSelect.style.display = 'none';
                    yearSelect.style.display = '';
                    if (yearFromSelect) yearFromSelect.style.display = 'none';
                    if (yearToSelect) yearToSelect.style.display = 'none';
                } else {
                    monthSelect.style.display = 'none';
                    yearSelect.style.display = 'none';
                    if (yearFromSelect) yearFromSelect.style.display = '';
                    if (yearToSelect) yearToSelect.style.display = '';
                }
            }

            tabs.forEach(function(tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function(t) { t.classList.remove('active'); });
                    tab.classList.add('active');
                    currentPeriod = tab.getAttribute('data-period');
                    updateSelectors();
                    updateChart();
                });
            });

            metricTabs.forEach(function(tab) {
                tab.addEventListener('click', function () {
                    metricTabs.forEach(function(t) { t.classList.remove('active'); });
                    tab.classList.add('active');
                    currentMetric = tab.getAttribute('data-metric');
                    updateChart();
                });
            });

            [checkTanaman, checkInventaris].forEach(function(checkbox) {
                if (!checkbox) return;
                checkbox.addEventListener('change', function () {
                    if (!checkTanaman.checked && !checkInventaris.checked) {
                        this.checked = true; // Minimum 1 must stay checked
                        return;
                    }
                    updateChart();
                });
            });

            monthSelect.addEventListener('change', updateChart);
            yearSelect.addEventListener('change', updateChart);
            if (yearFromSelect) {
                yearFromSelect.addEventListener('change', function () {
                    const fromYear = Number(yearFromSelect.value);
                    const toYear = Number(yearToSelect.value);
                    if (fromYear > toYear) {
                        yearToSelect.value = fromYear;
                    }
                    updateChart();
                });
            }
            if (yearToSelect) {
                yearToSelect.addEventListener('change', function () {
                    const fromYear = Number(yearFromSelect.value);
                    const toYear = Number(yearToSelect.value);
                    if (toYear < fromYear) {
                        yearFromSelect.value = toYear;
                    }
                    updateChart();
                });
            }

            // Initial render
            updateSelectors();
            updateChart();

            // Filter Penjualan Paling Laris (Semua, Tanaman, Inventaris)
            const topSalesFilterBtns = document.querySelectorAll('.top-sales-filter-btn');
            const topSalesItems = Array.from(document.querySelectorAll('#topSalesList .plant-item'));
            const topSalesEmpty = document.getElementById('topSalesEmpty');

            if (topSalesFilterBtns.length > 0 && topSalesItems.length > 0) {
                topSalesFilterBtns.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const selectedFilter = this.getAttribute('data-filter');

                        topSalesFilterBtns.forEach(function (b) {
                            b.classList.remove('active');
                        });
                        this.classList.add('active');

                        const matchingItems = topSalesItems.filter(function (item) {
                            const itemType = item.getAttribute('data-category-type');
                            return selectedFilter === 'semua' || itemType === selectedFilter;
                        });

                        topSalesItems.forEach(function (item) {
                            item.style.display = 'none';
                        });

                        if (matchingItems.length === 0) {
                            if (topSalesEmpty) {
                                topSalesEmpty.style.display = 'block';
                            }
                        } else {
                            if (topSalesEmpty) {
                                topSalesEmpty.style.display = 'none';
                            }

                            const maxSold = Math.max.apply(null, matchingItems.map(function (item) {
                                return parseInt(item.getAttribute('data-sold'), 10) || 1;
                            }));

                            matchingItems.forEach(function (item, index) {
                                item.style.display = '';

                                const rankBadge = item.querySelector('.plant-index');
                                if (rankBadge) {
                                    rankBadge.textContent = index + 1;
                                    rankBadge.classList.remove('rank-1', 'rank-2', 'rank-3');
                                    if (index === 0) rankBadge.classList.add('rank-1');
                                    else if (index === 1) rankBadge.classList.add('rank-2');
                                    else if (index === 2) rankBadge.classList.add('rank-3');
                                }

                                const progressFill = item.querySelector('.progress-fill');
                                const sold = parseInt(item.getAttribute('data-sold'), 10) || 0;
                                if (progressFill && maxSold > 0) {
                                    progressFill.style.width = ((sold / maxSold) * 100) + '%';
                                }
                            });
                        }

                        const topSalesList = document.getElementById('topSalesList');
                        if (topSalesList) {
                            topSalesList.scrollTop = 0;
                        }
                    });
                });
            }

            // Pagination Peringatan Stok Menipis (10 produk per halaman)
            const warningStockRows = Array.from(document.querySelectorAll('.warning-stock-row'));
            const warningPrevBtn = document.getElementById('warningPrevBtn');
            const warningNextBtn = document.getElementById('warningNextBtn');
            const warningPageInfo = document.getElementById('warningPageInfo');
            const warningItemsPerPage = 10;
            let currentWarningPage = 1;

            if (warningStockRows.length > 0 && warningPrevBtn && warningNextBtn) {
                const totalWarningPages = Math.max(1, Math.ceil(warningStockRows.length / warningItemsPerPage));

                function renderWarningPage() {
                    const startIndex = (currentWarningPage - 1) * warningItemsPerPage;
                    const endIndex = startIndex + warningItemsPerPage;

                    warningStockRows.forEach(function (row, idx) {
                        row.style.display = (idx >= startIndex && idx < endIndex) ? '' : 'none';
                    });

                    if (warningPageInfo) {
                        warningPageInfo.textContent = `Halaman ${currentWarningPage} dari ${totalWarningPages}`;
                    }

                    warningPrevBtn.disabled = currentWarningPage === 1;
                    warningNextBtn.disabled = currentWarningPage >= totalWarningPages;
                }

                warningPrevBtn.addEventListener('click', function () {
                    if (currentWarningPage > 1) {
                        currentWarningPage -= 1;
                        renderWarningPage();
                    }
                });

                warningNextBtn.addEventListener('click', function () {
                    if (currentWarningPage < totalWarningPages) {
                        currentWarningPage += 1;
                        renderWarningPage();
                    }
                });

                renderWarningPage();
            }
        });
    </script>
@endsection