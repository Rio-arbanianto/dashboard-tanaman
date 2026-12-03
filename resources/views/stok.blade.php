@extends('layouts.main')

@section('title', 'Stok')

@section('content')


    <div class="stock-page">
        <div class="page-header">
            <div>
                <h1 class="page-title">Stok</h1>
                <p class="page-subtitle">Pantau ketersediaan stok semua barang</p>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-total">
                    <div class="stat-icon success">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-body">
                        <div class="stat-label">Total Stok</div>
                        <div class="stat-value">{{ $totalStock }} unit</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-safe">
                    <div class="stat-icon safe">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-body">
                        <div class="stat-label">Stok Aman</div>
                        <div class="stat-value">{{ $safeStockCount }} item</div>
                        <div class="stat-subtitle">Stok diatas limit</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-warning">
                    <div class="stat-icon warning">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="stat-body">
                        <div class="stat-label">Hampir Habis</div>
                        <div class="stat-value">{{ $lowStockCount }} item</div>
                        <div class="stat-subtitle">Stok di bawah limit</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-danger">
                    <div class="stat-icon danger">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div class="stat-body">
                        <div class="stat-label">Stok Habis</div>
                        <div class="stat-value">{{ $emptyStockCount }} item</div>
                        <div class="stat-subtitle">Belum ada persediaan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Daftar Stok</h2>
                    <p class="panel-subtitle">Status ketersediaan semua item</p>
                </div>
            </div>

            <div class="stock-filters">
                <label class="stock-search" for="stockSearch">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="stockSearch" type="search" placeholder="Cari nama barang..." aria-label="Cari nama barang" autocomplete="off">
                </label>

                <label class="stock-filter">
                    <span>Kelompok</span>
                    <select id="stockGroupFilter">
                        <option value="all">Semua kelompok</option>
                        <option value="indoor">Indoor</option>
                        <option value="outdoor">Outdoor</option>
                        <option value="inventaris">Inventaris</option>
                    </select>
                </label>

                <label class="stock-filter">
                    <span>Status</span>
                    <select id="stockStatusFilter">
                        <option value="all">Semua status</option>
                        <option value="danger">Habis</option>
                        <option value="warning">Hampir Habis</option>
                        <option value="safe">Aman</option>
                    </select>
                </label>
            </div>
            <div class="stock-filter-summary" id="stockFilterSummary" aria-live="polite"></div>

            <div class="table-responsive">
                <table class="stock-table">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kelompok</th>
                            <th class="text-right">Stok</th>
                            <th class="text-right">Limit</th>
                            <th class="text-right">Terjual</th>
                            <th class="text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            @php
                                $statusClass = match (true) {
                                    $item['stock'] === 0               => 'danger',
                                    $item['stock'] <= $item['limit']   => 'warning',
                                    default                            => 'safe',
                                };
                            @endphp
                            <tr data-stock-row data-group="{{ $item['group'] }}" data-status="{{ $statusClass }}">
                                <td class="item-name">{{ $item['name'] }}</td>
                                <td><span class="badge {{ $item['group'] === 'inventaris' ? 'badge-inventory' : 'badge-plant' }}">{{ $item['category'] }}</span></td>
                                <td class="text-right">{{ $item['stock'] }}</td>
                                <td class="text-right">{{ $item['limit'] }}</td>
                                <td class="text-right">{{ $item['sold'] }}</td>
                                <td class="text-right">
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="stockNoResults" hidden>
                            <td colspan="6" class="stock-no-results">Tidak ada barang yang cocok dengan pencarian atau filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('stockSearch');
            const groupFilter = document.getElementById('stockGroupFilter');
            const statusFilter = document.getElementById('stockStatusFilter');
            const filterSummary = document.getElementById('stockFilterSummary');
            const noResultsRow = document.getElementById('stockNoResults');
            const stockRows = Array.from(document.querySelectorAll('[data-stock-row]'));

            function filterStockRows() {
                const searchTerm = searchInput.value.trim().toLocaleLowerCase('id-ID');
                const selectedGroup = groupFilter.value;
                const selectedStatus = statusFilter.value;
                let visibleCount = 0;

                stockRows.forEach(function (row) {
                    const searchableText = row.textContent.toLocaleLowerCase('id-ID');
                    const matchesSearch = searchableText.includes(searchTerm);
                    const matchesGroup = selectedGroup === 'all' || row.dataset.group === selectedGroup;
                    const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
                    const isVisible = matchesSearch && matchesGroup && matchesStatus;

                    row.hidden = !isVisible;
                    if (isVisible) {
                        visibleCount += 1;
                    }
                });

                noResultsRow.hidden = visibleCount > 0;
                filterSummary.textContent = `Menampilkan ${visibleCount} dari ${stockRows.length} barang`;
            }

            searchInput.addEventListener('input', filterStockRows);
            groupFilter.addEventListener('change', filterStockRows);
            statusFilter.addEventListener('change', filterStockRows);
            filterStockRows();
        });
    </script>

    <style>
        .stock-page {
            min-height: 100%;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-title {
            font-size: clamp(1.9rem, 2vw, 2.4rem);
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

        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            padding: 1.1rem 1.1rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.9rem;
            height: 100%;
        }

        .stat-card-total {
            background: linear-gradient(135deg, #F0FDF4 0%, #FFFFFF 100%);
            border-color: #BBF7D0;
        }

        .stat-card-safe {
            background: linear-gradient(135deg, #ECFDF5 0%, #FFFFFF 100%);
            border-color: #A7F3D0;
        }

        .stat-card-warning {
            background: linear-gradient(135deg, #FFFBEB 0%, #FFFFFF 100%);
            border-color: #FDE68A;
        }

        .stat-card-danger {
            background: linear-gradient(135deg, #FEF2F2 0%, #FFFFFF 100%);
            border-color: #FECACA;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-icon.success {
            background: #DCFCE7;
            color: #15803D;
        }

        .stat-icon.warning {
            background: #FEF3C7;
            color: #B45309;
        }

        .stat-icon.safe {
            background: #DCFCE7;
            color: #15803D;
        }

        .stat-icon.danger {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .stat-body {
            min-width: 0;
            flex: 1;
        }

        .stat-label {
            color: #64748B;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .stat-value {
            margin-top: 0.1rem;
            color: #0F172A;
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-icon.safe ~ .stat-body .stat-value {
            color: #15803D;
        }

        .stat-icon.warning ~ .stat-body .stat-value {
            color: #B45309;
        }

        .stat-icon.danger ~ .stat-body .stat-value {
            color: #B91C1C;
        }

        .stat-subtitle {
            margin-top: 0.18rem;
            color: #64748B;
            font-size: 0.74rem;
        }

        .panel-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .panel-header {
            padding: 1.2rem 1.2rem 0.9rem;
        }

        .panel-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0F172A;
        }

        .panel-subtitle {
            margin: 0.25rem 0 0;
            color: #64748B;
            font-size: 0.82rem;
        }

        .stock-filters {
            display: grid;
            grid-template-columns: minmax(220px, 1.5fr) repeat(2, minmax(180px, 1fr));
            gap: 0.8rem;
            padding: 0 1.2rem;
        }

        .stock-search,
        .stock-filter {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            color: #64748B;
            padding: 0.65rem 0.8rem;
        }

        .stock-search input,
        .stock-filter select {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: #0F172A;
            font: inherit;
            font-size: 0.88rem;
        }

        .stock-filter span {
            flex-shrink: 0;
            color: #64748B;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .stock-filter-summary {
            padding: 0.65rem 1.2rem 0.75rem;
            color: #64748B;
            font-size: 0.8rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .stock-no-results {
            padding: 1.5rem 1rem !important;
            text-align: center !important;
            color: #64748B;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .stock-table {
            width: 100%;
            border-collapse: collapse;
        }

        .stock-table th,
        .stock-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            vertical-align: middle;
        }

        .stock-table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 800;
        }

        .stock-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-name {
            font-weight: 700;
            color: #0F172A;
            text-transform: capitalize;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.35rem 0.6rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .badge-plant {
            background: #ECFDF5;
            color: #047857;
        }

        .badge-inventory {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .text-right {
            text-align: right;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .status-badge.warning {
            background: #FEF3C7;
            color: #B45309;
            border: 1px solid #FDE68A;
        }

        .status-badge.safe {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #BBF7D0;
        }

        .status-badge.danger {
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        @media (max-width: 767.98px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stock-filters {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection