@extends('layouts.main')

@section('title', 'Transaksi Harian')

@section('content')
    @php
        $activeTab = old('jenis_aksi') === 'Keluar' ? 'keluar' : 'masuk';
        $oldIdTanamanMasuk = old('jenis_aksi') === 'Masuk' ? old('id_tanaman') : '';
        $oldIdTanamanKeluar = old('jenis_aksi') === 'Keluar' ? old('id_tanaman') : '';
        $selectedItemMasuk = $oldIdTanamanMasuk ? collect($items)->firstWhere('id', $oldIdTanamanMasuk) : null;
        $selectedItemKeluar = $oldIdTanamanKeluar ? collect($items)->firstWhere('id', $oldIdTanamanKeluar) : null;
    @endphp

    <div class="transaction-page">
        <div class="mb-4">
            <h1 class="page-title">Transaksi Harian</h1>
            <p class="page-subtitle">Catat transaksi beli dan jual. Stok diperbarui otomatis.</p>
        </div>

        @if (session('status'))
            <div class="toast-popup" id="toastStatusPopup" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-icon">
                    <i class="bi bi-check-lg"></i>
                </div>
                <div class="toast-content">
                    <span class="toast-title">Berhasil!</span>
                    <span class="toast-message">{{ session('status') }}</span>
                </div>
                <button type="button" class="toast-close" onclick="closeToastPopup()" aria-label="Tutup">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        @endif

        <div class="card form-card">
            <div class="card-content">
                <div class="tabs" role="tablist" aria-label="Transaksi tabs">
                    <button type="button" class="tab {{ $activeTab === 'masuk' ? 'active' : '' }}" data-tab="masuk">
                        <i class="bi bi-plus-circle"></i>
                        Barang Beli
                    </button>
                    <button type="button" class="tab {{ $activeTab === 'keluar' ? 'active' : '' }}" data-tab="keluar">
                        <i class="bi bi-dash-circle"></i>
                        Barang Jual
                    </button>
                </div>

                <div class="tab-panel {{ $activeTab === 'masuk' ? 'active' : '' }}" data-panel="masuk">
                    <form class="transaction-form" method="POST" action="{{ route('transaksi_harian.store') }}" id="form-masuk">
                        @csrf
                        <input type="hidden" name="jenis_aksi" value="Masuk">
                        <input type="hidden" name="id_tanaman" class="combobox-hidden-id" id="masuk-id-tanaman" value="{{ $oldIdTanamanMasuk }}">
                        <div class="form-grid double">
                            <div class="field-group">
                                <label>Nama Barang</label>
                                <div class="combobox-wrapper" data-combobox>
                                    <div class="combobox-input-wrap {{ old('jenis_aksi') === 'Masuk' && $errors->has('id_tanaman') ? 'input-error' : '' }}">
                                        <i class="bi bi-search"></i>
                                        <input type="text" class="combobox-search" value="{{ $selectedItemMasuk['name'] ?? '' }}" placeholder="Cari nama barang..." autocomplete="off">
                                        <button type="button" class="combobox-toggle" aria-label="Buka daftar barang">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="combobox-dropdown" hidden>
                                        <ul class="combobox-options">
                                            @foreach ($items as $item)
                                                <li class="combobox-option" data-value="{{ $item['id'] }}" data-name="{{ $item['name'] }}" data-price="{{ $item['price_sell'] ?? 25000 }}" data-stock="{{ $item['stock'] }}">
                                                    <span class="option-name">{{ $item['name'] }}</span>
                                                    <span class="option-stock-badge badge-safe">Stok: {{ $item['stock'] }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="combobox-empty" hidden>Tidak ada barang yang cocok</div>
                                    </div>
                                </div>
                                @if (old('jenis_aksi') === 'Masuk' && $errors->has('id_tanaman'))
                                    <span class="field-error">{{ $errors->first('id_tanaman') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field-group">
                                <label>Jumlah Beli</label>
                                <input type="number" name="jumlah" min="1" value="1" data-qty-field>
                            </div>
                            <div class="field-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" value="{{ now()->toDateString() }}">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field-group">
                                <label>Harga Satuan</label>
                                <input type="number" name="harga_satuan" min="0" step="1" value="25000" placeholder="25000" data-price-field>
                            </div>
                            <div class="field-group">
                                <label>Keterangan</label>
                                <input type="text" name="keterangan" placeholder="cth. Restock dari CV Hijau Lestari">
                            </div>
                        </div>

                        <div class="total-box total-box-buy">
                            <span>Total Harga</span>
                            <strong data-total-field>Rp 0</strong>
                        </div>

                        <button type="submit" class="submit-btn submit-btn-buy">Simpan Transaksi Harian</button>
                    </form>
                </div>

                <div class="tab-panel {{ $activeTab === 'keluar' ? 'active' : '' }}" data-panel="keluar">
                    <form class="transaction-form" method="POST" action="{{ route('transaksi_harian.store') }}" id="form-keluar" data-selected-stock="{{ $selectedItemKeluar['stock'] ?? '' }}">
                        @csrf
                        <input type="hidden" name="jenis_aksi" value="Keluar">
                        <input type="hidden" name="id_tanaman" class="combobox-hidden-id" id="keluar-id-tanaman" value="{{ $oldIdTanamanKeluar }}">
                        <div class="form-grid double">
                            <div class="field-group">
                                <label>Nama Barang</label>
                                <div class="combobox-wrapper" data-combobox>
                                    <div class="combobox-input-wrap {{ old('jenis_aksi') === 'Keluar' && $errors->has('id_tanaman') ? 'input-error' : '' }}">
                                        <i class="bi bi-search"></i>
                                        <input type="text" class="combobox-search" value="{{ $selectedItemKeluar['name'] ?? '' }}" placeholder="Cari nama barang..." autocomplete="off">
                                        <button type="button" class="combobox-toggle" aria-label="Buka daftar barang">
                                            <i class="bi bi-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="combobox-dropdown" hidden>
                                        <ul class="combobox-options">
                                            @foreach ($items as $item)
                                                <li class="combobox-option {{ $item['stock'] <= 0 ? 'is-out-of-stock' : '' }}" 
                                                    data-value="{{ $item['id'] }}" 
                                                    data-name="{{ $item['name'] }}" 
                                                    data-price="{{ $item['price_sell'] ?? 35000 }}" 
                                                    data-stock="{{ $item['stock'] }}">
                                                    <span class="option-name">{{ $item['name'] }}</span>
                                                    <span class="option-stock-badge {{ $item['stock'] <= 0 ? 'badge-danger' : ($item['stock'] <= 5 ? 'badge-warning' : 'badge-safe') }}">
                                                        {{ $item['stock'] <= 0 ? 'Habis (0)' : 'Stok: ' . $item['stock'] }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <div class="combobox-empty" hidden>Tidak ada barang yang cocok</div>
                                    </div>
                                </div>
                                @if (old('jenis_aksi') === 'Keluar' && $errors->has('id_tanaman'))
                                    <span class="field-error">{{ $errors->first('id_tanaman') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field-group">
                                <div class="field-label-row">
                                    <label for="keluar-jumlah">Jumlah Jual</label>
                                    <span class="stock-info-text {{ isset($selectedItemKeluar) ? ($selectedItemKeluar['stock'] <= 0 ? 'text-danger' : 'text-success') : '' }}" id="keluar-stock-info">
                                        @if ($selectedItemKeluar)
                                            {{ $selectedItemKeluar['stock'] <= 0 ? 'Stok: Habis (0 unit)' : 'Maksimal: ' . $selectedItemKeluar['stock'] . ' unit' }}
                                        @endif
                                    </span>
                                </div>
                                <input type="number" id="keluar-jumlah" name="jumlah" min="1" {{ isset($selectedItemKeluar) && $selectedItemKeluar['stock'] > 0 ? 'max=' . $selectedItemKeluar['stock'] : '' }} value="{{ old('jenis_aksi') === 'Keluar' ? old('jumlah', 1) : 1 }}" data-qty-field>
                                @if (old('jenis_aksi') === 'Keluar' && $errors->has('jumlah'))
                                    <span class="field-error">{{ $errors->first('jumlah') }}</span>
                                @endif
                                <span class="field-error" id="keluar-qty-client-error" hidden></span>
                            </div>
                            <div class="field-group">
                                <label>Tanggal</label>
                                <input type="date" name="tanggal" value="{{ now()->toDateString() }}">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="field-group">
                                <label>Harga Jual</label>
                                <input type="number" name="harga_satuan" min="0" step="1" value="35000" placeholder="35000" data-price-field>
                            </div>
                            <div class="field-group">
                                <label>Keterangan</label>
                                <input type="text" name="keterangan" placeholder="cth. Terjual ke pelanggan atau pengiriman">
                            </div>
                        </div>

                        <div class="total-box total-box-sell">
                            <span>Total Harga</span>
                            <strong data-total-field>Rp 0</strong>
                        </div>

                        <button type="submit" class="submit-btn submit-btn-sell">Simpan Transaksi Harian</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card history-card">
            <div class="history-header">
                <div>
                    <h2>Riwayat Transaksi (<span id="historyTotalCount">{{ count($transactions) }}</span>)</h2>
                    <p class="history-subtitle">Daftar transaksi barang masuk dan keluar</p>
                </div>
                <div class="history-filter-bar">
                    <div class="history-search-box">
                        <i class="bi bi-search"></i>
                        <input type="search" id="historySearchInput" placeholder="Cari nama barang..." autocomplete="off">
                    </div>

                    <div class="history-filter-item">
                        <label for="historyDateFilter" title="Filter tanggal"><i class="bi bi-calendar3"></i></label>
                        <input type="date" id="historyDateFilter" title="Pilih tanggal transaksi">
                    </div>

                    <div class="history-filter-item select-item">
                        <label for="historyKindFilter" title="Filter jenis"><i class="bi bi-funnel"></i></label>
                        <select id="historyKindFilter" title="Pilih jenis transaksi">
                            <option value="all">Semua Jenis</option>
                            <option value="masuk">Beli (Masuk)</option>
                            <option value="keluar">Jual (Keluar)</option>
                        </select>
                    </div>

                    <button type="button" id="historyResetBtn" class="history-reset-btn" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Barang</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Harga</th>
                            <th class="text-right">Total Harga</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        @if (count($transactions) === 0)
                            <tr>
                                <td colspan="7" class="empty-state">Belum ada riwayat transaksi</td>
                            </tr>
                        @else
                            @foreach ($transactions as $transaction)
                                <tr data-history-row data-item-name="{{ strtolower($transaction['itemName']) }}" data-date="{{ $transaction['date'] }}" data-kind="{{ $transaction['kind'] }}">
                                    <td class="date-cell">{{ \Carbon\Carbon::parse($transaction['date'])->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge {{ $transaction['kind'] === 'masuk' ? 'badge-success' : 'badge-danger' }}">
                                            {{ $transaction['kind'] === 'masuk' ? 'Beli' : 'Jual' }}
                                        </span>
                                    </td>
                                    <td class="item-name">{{ $transaction['itemName'] }}</td>
                                    <td class="text-right qty-cell">{{ $transaction['kind'] === 'masuk' ? '+' : '−' }}{{ $transaction['qty'] }}</td>
                                    <td class="text-right">Rp {{ number_format($transaction['price'], 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($transaction['price'] * $transaction['qty'], 0, ',', '.') }}</td>
                                    <td class="muted">{{ $transaction['keterangan'] ?? '—' }}</td>
                                </tr>
                            @endforeach
                            <tr id="historyNoResults" style="display: none;">
                                <td colspan="7" class="empty-state">Tidak ada transaksi yang cocok dengan filter</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="history-pagination" aria-label="Navigasi riwayat transaksi">
                <button type="button" class="pagination-btn" data-page-action="prev" aria-label="Halaman sebelumnya" title="Halaman sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <span id="historyPageInfo" class="history-page-info">Halaman 1</span>
                <button type="button" class="pagination-btn" data-page-action="next" aria-label="Halaman berikutnya" title="Halaman berikutnya"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.tab');
            const panels = document.querySelectorAll('.tab-panel');
            const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0,
            }).format(value || 0);

            const updateTransactionTotal = (form) => {
                const qtyField = form.querySelector('[data-qty-field]');
                const priceField = form.querySelector('[data-price-field]');
                const totalField = form.querySelector('[data-total-field]');

                if (!qtyField || !priceField || !totalField) {
                    return;
                }

                const quantity = Number.parseFloat(qtyField.value) || 0;
                const price = Number.parseFloat(priceField.value) || 0;
                totalField.textContent = formatCurrency(quantity * price);
            };

            const historyRows = Array.from(document.querySelectorAll('[data-history-row]'));
            const historyPageInfo = document.getElementById('historyPageInfo');
            const historyPrev = document.querySelector('[data-page-action="prev"]');
            const historyNext = document.querySelector('[data-page-action="next"]');
            const historySearchInput = document.getElementById('historySearchInput');
            const historyDateFilter = document.getElementById('historyDateFilter');
            const historyKindFilter = document.getElementById('historyKindFilter');
            const historyResetBtn = document.getElementById('historyResetBtn');
            const historyTotalCount = document.getElementById('historyTotalCount');
            const historyNoResults = document.getElementById('historyNoResults');
            const itemsPerPage = 5;
            let currentPage = 1;

            const getFilteredHistoryRows = () => {
                const term = historySearchInput ? historySearchInput.value.trim().toLowerCase() : '';
                const selectedDate = historyDateFilter ? historyDateFilter.value : '';
                const selectedKind = historyKindFilter ? historyKindFilter.value : 'all';

                return historyRows.filter((row) => {
                    const itemCell = row.querySelector('.item-name');
                    const itemName = (itemCell ? itemCell.textContent : (row.dataset.itemName || '')).trim().toLowerCase();
                    const fullText = row.textContent.toLowerCase();
                    const rowDate = row.dataset.date || '';
                    const rowKind = row.dataset.kind || '';

                    const matchesTerm = !term || itemName.includes(term) || fullText.includes(term);
                    const matchesDate = !selectedDate || rowDate === selectedDate;
                    const matchesKind = selectedKind === 'all' || rowKind === selectedKind;

                    return matchesTerm && matchesDate && matchesKind;
                });
            };

            const renderHistoryPage = () => {
                if (!historyPageInfo) {
                    return;
                }

                const filtered = getFilteredHistoryRows();
                const totalPages = Math.max(1, Math.ceil(filtered.length / itemsPerPage));
                if (currentPage > totalPages) {
                    currentPage = totalPages;
                }
                const start = (currentPage - 1) * itemsPerPage;
                const end = start + itemsPerPage;

                historyRows.forEach((row) => {
                    row.style.display = 'none';
                });

                filtered.forEach((row, index) => {
                    if (index >= start && index < end) {
                        row.style.display = '';
                    }
                });

                if (historyNoResults) {
                    historyNoResults.style.display = filtered.length === 0 ? '' : 'none';
                }

                if (historyTotalCount) {
                    historyTotalCount.textContent = filtered.length;
                }

                historyPageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;

                if (historyPrev) {
                    historyPrev.disabled = currentPage === 1;
                }

                if (historyNext) {
                    historyNext.disabled = currentPage >= totalPages;
                }
            };

            if (historySearchInput) {
                ['input', 'search', 'keyup'].forEach((evt) => {
                    historySearchInput.addEventListener(evt, () => {
                        currentPage = 1;
                        renderHistoryPage();
                    });
                });
            }

            if (historyDateFilter) {
                historyDateFilter.addEventListener('change', () => {
                    currentPage = 1;
                    renderHistoryPage();
                });
            }

            if (historyKindFilter) {
                historyKindFilter.addEventListener('change', () => {
                    currentPage = 1;
                    renderHistoryPage();
                });
            }

            if (historyResetBtn) {
                historyResetBtn.addEventListener('click', () => {
                    if (historySearchInput) historySearchInput.value = '';
                    if (historyDateFilter) historyDateFilter.value = '';
                    if (historyKindFilter) historyKindFilter.value = 'all';
                    currentPage = 1;
                    renderHistoryPage();
                });
            }

            if (historyPrev && historyNext) {
                historyPrev.addEventListener('click', () => {
                    if (currentPage > 1) {
                        currentPage -= 1;
                        renderHistoryPage();
                    }
                });

                historyNext.addEventListener('click', () => {
                    const filtered = getFilteredHistoryRows();
                    const totalPages = Math.max(1, Math.ceil(filtered.length / itemsPerPage));
                    if (currentPage < totalPages) {
                        currentPage += 1;
                        renderHistoryPage();
                    }
                });
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', function () {
                    const target = this.dataset.tab;

                    tabs.forEach((item) => item.classList.toggle('active', item === this));
                    panels.forEach((panel) => {
                        panel.classList.toggle('active', panel.dataset.panel === target);
                    });
                });
            });

            document.querySelectorAll('.transaction-form').forEach((form) => {
                const qtyField = form.querySelector('[data-qty-field]');
                const priceField = form.querySelector('[data-price-field]');

                if (!qtyField || !priceField) {
                    return;
                }

                [qtyField, priceField].forEach((field) => {
                    field.addEventListener('input', () => updateTransactionTotal(form));
                    field.addEventListener('change', () => updateTransactionTotal(form));
                });

                updateTransactionTotal(form);
            });

            // Combobox / Searchable select for Nama Barang
            document.querySelectorAll('[data-combobox]').forEach((combobox) => {
                const searchInput = combobox.querySelector('.combobox-search');
                const dropdown = combobox.querySelector('.combobox-dropdown');
                const options = combobox.querySelectorAll('.combobox-option');
                const emptyMsg = combobox.querySelector('.combobox-empty');
                const toggleBtn = combobox.querySelector('.combobox-toggle');
                const form = combobox.closest('form');
                const priceField = form ? form.querySelector('[data-price-field]') : null;
                const hiddenId = form ? form.querySelector('.combobox-hidden-id') : null;

                const openDropdown = () => {
                    dropdown.hidden = false;
                };

                const closeDropdown = () => {
                    dropdown.hidden = true;
                    options.forEach((opt) => opt.classList.remove('highlighted'));
                };

                const filterOptions = (searchQuery) => {
                    const q = (typeof searchQuery === 'string' ? searchQuery : searchInput.value || '').trim().toLowerCase();
                    let matchCount = 0;

                    options.forEach((opt) => {
                        if (opt.classList.contains('placeholder')) {
                            opt.style.display = q ? 'none' : '';
                            return;
                        }
                        const optName = (opt.dataset.name || opt.querySelector('.option-name')?.textContent || opt.textContent || '').trim().toLowerCase();
                        const isMatch = !q || optName.includes(q);
                        if (isMatch) {
                            opt.style.display = 'flex';
                            matchCount++;
                        } else {
                            opt.style.display = 'none';
                        }
                        opt.classList.remove('highlighted');
                    });

                    if (emptyMsg) {
                        emptyMsg.hidden = matchCount > 0;
                    }
                };

                const clearError = () => {
                    const wrap = form ? form.querySelector('.combobox-input-wrap') : null;
                    if (wrap) wrap.classList.remove('input-error');
                    const errSpan = form ? form.querySelector('.field-error-js') : null;
                    if (errSpan) errSpan.remove();
                };

                const selectOption = (opt, shouldClose = true) => {
                    const val = opt.dataset.value;
                    const name = opt.dataset.name || opt.querySelector('.option-name')?.textContent.trim() || opt.textContent.trim();
                    const price = opt.dataset.price;
                    const stock = opt.dataset.stock !== undefined ? parseInt(opt.dataset.stock, 10) : null;

                    if (val) {
                        searchInput.value = name;
                        if (hiddenId) {
                            hiddenId.value = val;
                        }
                        if (priceField && price) {
                            priceField.value = price;
                            updateTransactionTotal(form);
                        }

                        // Form keluar stock handling
                        if (form && form.id === 'form-keluar') {
                            const stockInfo = document.getElementById('keluar-stock-info');
                            const qtyInput = form.querySelector('[data-qty-field]');
                            const clientErr = document.getElementById('keluar-qty-client-error');
                            const submitBtn = form.querySelector('.submit-btn');

                            if (stock !== null) {
                                form.dataset.selectedStock = stock;
                                if (stock <= 0) {
                                    if (stockInfo) {
                                        stockInfo.textContent = 'Stok: Habis (0 unit)';
                                        stockInfo.className = 'stock-info-text text-danger';
                                    }
                                    if (clientErr) {
                                        clientErr.textContent = `Stok "${name}" habis, tidak dapat melakukan penjualan.`;
                                        clientErr.hidden = false;
                                    }
                                    if (qtyInput) {
                                        qtyInput.max = 0;
                                        qtyInput.classList.add('input-error');
                                    }
                                    if (submitBtn) {
                                        submitBtn.disabled = true;
                                    }
                                } else {
                                    if (stockInfo) {
                                        stockInfo.textContent = `Maksimal: ${stock} unit`;
                                        stockInfo.className = 'stock-info-text text-success';
                                    }
                                    if (clientErr) {
                                        clientErr.hidden = true;
                                    }
                                    if (qtyInput) {
                                        qtyInput.max = stock;
                                        qtyInput.classList.remove('input-error');
                                        const currentVal = parseInt(qtyInput.value, 10) || 0;
                                        if (currentVal > stock || currentVal < 1) {
                                            qtyInput.value = 1;
                                        }
                                    }
                                    if (submitBtn) {
                                        submitBtn.disabled = false;
                                    }
                                }
                            }
                        }
                    } else {
                        searchInput.value = '';
                        if (hiddenId) {
                            hiddenId.value = '';
                        }
                        if (form && form.id === 'form-keluar') {
                            form.removeAttribute('data-selected-stock');
                            const stockInfo = document.getElementById('keluar-stock-info');
                            if (stockInfo) stockInfo.textContent = '';
                        }
                    }

                    options.forEach((o) => o.classList.toggle('selected', o === opt));
                    clearError();
                    if (shouldClose) {
                        closeDropdown();
                    }
                };

                searchInput.addEventListener('focus', () => {
                    openDropdown();
                    filterOptions(searchInput.value);
                });

                searchInput.addEventListener('input', () => {
                    clearError();
                    openDropdown();
                    filterOptions(searchInput.value);

                    const selectedOpt = Array.from(options).find((opt) => opt.classList.contains('selected'));
                    const selectedName = selectedOpt ? (selectedOpt.dataset.name || '').toLowerCase() : '';
                    if (searchInput.value.trim().toLowerCase() !== selectedName) {
                        if (hiddenId) {
                            hiddenId.value = '';
                        }
                        options.forEach((o) => o.classList.remove('selected'));
                        if (form && form.id === 'form-keluar') {
                            form.removeAttribute('data-selected-stock');
                            const stockInfo = document.getElementById('keluar-stock-info');
                            if (stockInfo) stockInfo.textContent = '';
                        }
                    }
                });

                searchInput.addEventListener('keydown', (e) => {
                    clearError();
                    const visibleOptions = Array.from(options).filter((opt) => opt.style.display !== 'none' && !opt.classList.contains('placeholder'));

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        openDropdown();
                        let currentIdx = visibleOptions.findIndex((opt) => opt.classList.contains('highlighted'));
                        if (currentIdx >= 0) visibleOptions[currentIdx].classList.remove('highlighted');
                        currentIdx = (currentIdx + 1) % visibleOptions.length;
                        if (visibleOptions[currentIdx]) {
                            visibleOptions[currentIdx].classList.add('highlighted');
                            visibleOptions[currentIdx].scrollIntoView({ block: 'nearest' });
                        }
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        openDropdown();
                        let currentIdx = visibleOptions.findIndex((opt) => opt.classList.contains('highlighted'));
                        if (currentIdx >= 0) visibleOptions[currentIdx].classList.remove('highlighted');
                        currentIdx = (currentIdx - 1 + visibleOptions.length) % visibleOptions.length;
                        if (visibleOptions[currentIdx]) {
                            visibleOptions[currentIdx].classList.add('highlighted');
                            visibleOptions[currentIdx].scrollIntoView({ block: 'nearest' });
                        }
                    } else if (e.key === 'Enter') {
                        e.preventDefault(); // Jangan submit form saat menekan enter di input pencarian
                        const highlighted = visibleOptions.find((opt) => opt.classList.contains('highlighted'));
                        if (highlighted) {
                            selectOption(highlighted, true);
                        } else if (visibleOptions.length === 1) {
                            selectOption(visibleOptions[0], true);
                        }
                    } else if (e.key === 'Escape') {
                        closeDropdown();
                    }
                });

                if (toggleBtn) {
                    toggleBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        if (dropdown.hidden) {
                            openDropdown();
                            filterOptions(searchInput.value);
                        } else {
                            closeDropdown();
                        }
                    });
                }

                options.forEach((opt) => {
                    opt.addEventListener('click', () => {
                        selectOption(opt, true);
                    });
                });

                document.addEventListener('click', (e) => {
                    if (!combobox.contains(e.target)) {
                        closeDropdown();
                    }
                });
            });

            // Live validation for quantity field in form-keluar
            const keluarForm = document.getElementById('form-keluar');
            if (keluarForm) {
                const keluarQty = keluarForm.querySelector('[data-qty-field]');
                const keluarErr = document.getElementById('keluar-qty-client-error');
                const submitBtn = keluarForm.querySelector('.submit-btn');

                const validateKeluarQty = () => {
                    if (!keluarForm.dataset.selectedStock) return true;
                    const stock = parseInt(keluarForm.dataset.selectedStock, 10);
                    const val = parseInt(keluarQty.value, 10) || 0;

                    if (stock <= 0) {
                        keluarErr.textContent = 'Stok habis, tidak dapat melakukan penjualan.';
                        keluarErr.hidden = false;
                        keluarQty.classList.add('input-error');
                        if (submitBtn) submitBtn.disabled = true;
                        return false;
                    }

                    if (val > stock) {
                        keluarErr.textContent = `Jumlah jual tidak boleh melebihi stok yang ada (maksimal ${stock} unit).`;
                        keluarErr.hidden = false;
                        keluarQty.classList.add('input-error');
                        if (submitBtn) submitBtn.disabled = true;
                        return false;
                    }

                    if (val < 1) {
                        keluarErr.textContent = 'Jumlah jual minimal 1 unit.';
                        keluarErr.hidden = false;
                        keluarQty.classList.add('input-error');
                        if (submitBtn) submitBtn.disabled = true;
                        return false;
                    }

                    keluarErr.hidden = true;
                    keluarQty.classList.remove('input-error');
                    if (submitBtn) submitBtn.disabled = false;
                    return true;
                };

                keluarQty.addEventListener('input', validateKeluarQty);
                keluarQty.addEventListener('change', validateKeluarQty);
            }

            renderHistoryPage();

            // Guard: prevent form submit if invalid
            document.querySelectorAll('.transaction-form').forEach((form) => {
                form.addEventListener('submit', (e) => {
                    const hiddenId = form.querySelector('.combobox-hidden-id');
                    if (!hiddenId || !hiddenId.value.trim()) {
                        e.preventDefault();
                        const wrap = form.querySelector('.combobox-input-wrap');
                        if (wrap) {
                            wrap.classList.add('input-error');
                        }
                        let errSpan = form.querySelector('.field-error-js');
                        if (!errSpan) {
                            errSpan = document.createElement('span');
                            errSpan.className = 'field-error field-error-js';
                            errSpan.textContent = 'Pilih nama barang terlebih dahulu.';
                            const comboboxDiv = form.querySelector('.combobox-wrapper');
                            if (comboboxDiv) {
                                comboboxDiv.parentNode.insertBefore(errSpan, comboboxDiv.nextSibling);
                            }
                        }
                        form.querySelector('.combobox-search')?.focus();
                        return;
                    }

                    if (form.id === 'form-keluar') {
                        const stockStr = form.dataset.selectedStock;
                        if (stockStr !== undefined && stockStr !== '') {
                            const stock = parseInt(stockStr, 10);
                            const qtyInput = form.querySelector('[data-qty-field]');
                            const val = parseInt(qtyInput?.value, 10) || 0;
                            const clientErr = document.getElementById('keluar-qty-client-error');

                            if (stock <= 0) {
                                e.preventDefault();
                                if (clientErr) {
                                    clientErr.textContent = 'Stok barang ini habis, penjualan tidak dapat dilakukan.';
                                    clientErr.hidden = false;
                                }
                                qtyInput?.focus();
                                return;
                            }

                            if (val > stock) {
                                e.preventDefault();
                                if (clientErr) {
                                    clientErr.textContent = `Jumlah jual tidak boleh melebihi stok yang ada (maksimal ${stock} unit).`;
                                    clientErr.hidden = false;
                                }
                                qtyInput?.focus();
                                return;
                            }
                        }
                    }
                });
            });

            // Pop-up Toast: Auto-hide setelah 3 detik
            const toast = document.getElementById('toastStatusPopup');
            if (toast) {
                setTimeout(() => {
                    closeToastPopup();
                }, 3000);
            }
        });

        function closeToastPopup() {
            const toast = document.getElementById('toastStatusPopup');
            if (toast) {
                toast.classList.add('hide');
                setTimeout(() => {
                    toast.remove();
                }, 400);
            }
        }
    </script>

    <style>
        .field-error {
            display: block;
            color: #B91C1C;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 0.3rem;
        }

        .combobox-input-wrap.input-error,
        input.input-error {
            border-color: #DC2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12) !important;
        }

        .field-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .stock-info-text {
            font-size: 0.8rem;
            font-weight: 700;
        }

        .stock-info-text.text-success {
            color: #047857;
        }

        .stock-info-text.text-danger {
            color: #B91C1C;
        }

        .combobox-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
        }

        .combobox-option.is-out-of-stock {
            opacity: 0.6;
        }

        .option-stock-badge {
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.15rem 0.5rem;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .badge-safe {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #BBF7D0;
        }

        .badge-warning {
            background: #FEF3C7;
            color: #B45309;
            border: 1px solid #FDE68A;
        }

        .badge-danger {
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        /* Toast Popup Notifikasi diatas Card */
        .toast-popup {
            background: #FFFFFF;
            border-left: 5px solid #059669;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05), 0 2px 6px rgba(5, 150, 105, 0.08);
            border-top: 1px solid #E2E8F0;
            border-right: 1px solid #E2E8F0;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.85rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 1.25rem;
            width: 100%;
            max-width: 840px;
            animation: slideInDown 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            transition: opacity 0.4s ease, transform 0.4s ease, margin 0.4s ease, max-height 0.4s ease;
            max-height: 100px;
            overflow: hidden;
        }

        .toast-popup.hide {
            opacity: 0;
            transform: translateY(-8px);
            margin-bottom: 0;
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            border-top-width: 0;
            border-bottom-width: 0;
        }

        .toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #DCFCE7;
            color: #059669;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .toast-content {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
            flex-grow: 1;
        }

        .toast-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.2;
        }

        .toast-message {
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.3;
        }

        .toast-close {
            background: transparent;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            padding: 0.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            border-radius: 6px;
            transition: all 0.15s ease;
            line-height: 1;
            margin-left: 0.3rem;
        }

        .toast-close:hover {
            color: #0F172A;
            background: #F1F5F9;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .transaction-page {
            min-height: 100%;
        }

        .page-title {
            font-size: clamp(1.9rem, 2vw, 2.4rem);
            font-weight: 800;
            color: #0F172A;
            letter-spacing: -0.03em;
        }

        .page-subtitle {
            margin: 0.25rem 0 0;
            color: #64748B;
            font-size: 0.92rem;
        }

        .card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .form-card {
            max-width: 840px;
            margin-bottom: 1.5rem;
        }

        .card-content {
            padding: 1.3rem 1.2rem 1rem;
        }

        .tabs {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            background: #F8FAFC;
            border-radius: 12px;
            padding: 0.4rem;
        }

        .tab {
            border: 1px solid transparent;
            background: #F1F5F9;
            border-radius: 10px;
            padding: 0.8rem 0.9rem;
            font-weight: 700;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            transition: all 0.2s ease;
        }

        .tab.active[data-tab="masuk"] {
            background: #ECFDF5;
            color: #047857;
            border-color: #A7F3D0;
            box-shadow: 0 2px 8px rgba(5, 150, 105, 0.08);
        }

        .tab.active[data-tab="keluar"] {
            background: #FEF2F2;
            color: #B91C1C;
            border-color: #FECACA;
            box-shadow: 0 2px 8px rgba(185, 28, 28, 0.08);
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .transaction-form {
            display: grid;
            gap: 1rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-grid.double {
            grid-template-columns: 1fr;
        }

        .field-group {
            display: grid;
            gap: 0.45rem;
        }

        .field-group label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #475569;
        }

        .field-group input,
        .field-group select {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            color: #0F172A;
            padding: 0.75rem 0.8rem;
            font-size: 0.95rem;
        }

        .field-group input:focus,
        .field-group select:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        [data-panel="keluar"] .field-group input:focus,
        [data-panel="keluar"] .field-group select:focus {
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }

        [data-panel="keluar"] .combobox-input-wrap:focus-within {
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }

        .total-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            font-weight: 700;
            color: #0F172A;
            margin-top: 0.2rem;
        }

        .total-box strong {
            font-size: 1.05rem;
        }

        .total-box-buy {
            background: #ECFDF5;
            border-color: #A7F3D0;
            color: #047857;
        }

        .total-box-buy strong {
            color: #047857;
        }

        .total-box-sell {
            background: #FEF2F2;
            border-color: #FECACA;
            color: #B91C1C;
        }

        .total-box-sell strong {
            color: #B91C1C;
        }

        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            padding: 0.8rem 1rem;
            margin-top: 0.25rem;
        }

        .submit-btn-buy {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.18);
        }

        .submit-btn-sell {
            background: #DC2626;
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.16);
        }

        .history-card {
            overflow: hidden;
        }

        .combobox-wrapper {
            position: relative;
            width: 100%;
        }

        .combobox-input-wrap {
            display: flex;
            align-items: center;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            padding: 0 0.8rem;
            transition: all 0.2s ease;
        }

        .combobox-input-wrap:focus-within {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .combobox-input-wrap i.bi-search {
            color: #64748B;
            font-size: 0.95rem;
            margin-right: 0.6rem;
            flex-shrink: 0;
        }

        .combobox-search {
            width: 100%;
            border: none !important;
            outline: none !important;
            padding: 0.75rem 0 !important;
            background: transparent !important;
            color: #0F172A;
            font-size: 0.95rem;
            box-shadow: none !important;
        }

        .combobox-toggle {
            background: transparent;
            border: none;
            color: #64748B;
            padding: 0.2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .combobox-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(17, 24, 39, 0.1);
            max-height: 220px;
            overflow-y: auto;
            z-index: 1000;
        }

        .combobox-options {
            list-style: none;
            margin: 0;
            padding: 0.35rem;
        }

        .combobox-option {
            padding: 0.6rem 0.8rem;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #0F172A;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .combobox-option:hover,
        .combobox-option.highlighted {
            background: #F1F5F9;
            color: #475569;
            font-weight: 600;
        }

        .combobox-option.selected {
            background: #ECFDF5;
            color: #047857;
            font-weight: 700;
        }

        .combobox-option.placeholder {
            color: #64748B;
        }

        .combobox-empty {
            padding: 1rem;
            text-align: center;
            color: #64748B;
            font-size: 0.85rem;
        }

        .history-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1.15rem 1.2rem 0.85rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .history-header h2 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0F172A;
        }

        .history-subtitle {
            margin: 0.2rem 0 0;
            font-size: 0.82rem;
            color: #64748B;
            font-weight: 500;
        }

        .history-filter-bar {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .history-search-box {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            padding: 0.45rem 0.75rem;
            min-width: 190px;
        }

        .history-search-box input {
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.85rem;
            color: #0F172A;
            width: 100%;
        }

        .history-search-box i {
            color: #64748B;
            font-size: 0.9rem;
        }

        .history-filter-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            padding: 0.45rem 0.75rem;
        }

        .history-filter-item label {
            color: #64748B;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .history-filter-item input[type="date"],
        .history-filter-item select {
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.85rem;
            color: #0F172A;
            font-family: inherit;
            cursor: pointer;
        }

        .history-filter-item select {
            padding-right: 0.25rem;
        }

        .history-reset-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border: 1px solid #E2E8F0;
            background: #F1F5F9;
            color: #475569;
            border-radius: 10px;
            padding: 0.48rem 0.8rem;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .history-reset-btn:hover {
            background: #E2E8F0;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
        }

        .history-table th,
        .history-table td {
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            vertical-align: middle;
        }

        .history-table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 800;
        }

        .history-table tbody tr:last-child td {
            border-bottom: none;
        }

        .date-cell,
        .muted {
            color: #64748B;
        }

        .item-name {
            font-weight: 700;
            color: #0F172A;
            text-transform: capitalize;
        }

        .qty-cell {
            font-weight: 800;
        }

        .history-table tbody tr[data-kind="masuk"] .qty-cell {
            color: #047857;
        }

        .history-table tbody tr[data-kind="keluar"] .qty-cell {
            color: #B91C1C;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .badge-success {
            background: #DCFCE7;
            color: #15803D;
            border: 1px solid #BBF7D0;
        }

        .badge-danger {
            background: #FEE2E2;
            color: #B91C1C;
            border: 1px solid #FECACA;
        }

        .history-pagination {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.75rem;
            padding: 1rem 1.2rem 1.2rem;
        }

        .pagination-btn {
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

        .pagination-btn:hover:not(:disabled) {
            background: #F8FAFC;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .pagination-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .history-page-info {
            font-size: 0.85rem;
            color: #64748B;
            font-weight: 700;
        }

        .badge-secondary {
            background: #F1F5F9;
            color: #475569;
        }

        .empty-state {
            text-align: center;
            color: #64748B;
            font-weight: 600;
            padding: 1.25rem 1rem;
        }

        @media (max-width: 576px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .tabs {
                grid-template-columns: 1fr;
            }

            .history-header {
                flex-direction: column;
                align-items: stretch;
            }

            .history-filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .history-search-box,
            .history-filter-item,
            .history-reset-btn {
                width: 100%;
            }

            .history-table th,
            .history-table td {
                padding: 0.7rem 0.8rem;
            }
        }
    </style>
@endsection