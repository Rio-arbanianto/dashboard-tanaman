@extends('layouts.main')

@section('title', 'Katalog Barang')

@section('content')
    @php
        $displayItems = collect($items);
    @endphp

    <div class="catalog-page">
        <div class="page-header">
            <div>
                <h1 class="page-title">Katalog Barang</h1>
                <p class="page-subtitle">Kelola tanaman dan inventaris pendukung</p>
            </div>
            <button type="button" class="primary-btn" id="addItemTrigger">
                <i class="bi bi-plus"></i>
                Tambah Barang
            </button>
        </div>

        @if (session('status'))
            <div class="catalog-alert" role="status">{{ session('status') }}</div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="catalog-alert catalog-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Daftar Barang</h2>
                    <p class="panel-subtitle">Status ketersediaan dan data seluruh barang</p>
                </div>
            </div>

            <div class="stock-filters">
                <label class="stock-search" for="catalogSearch">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input id="catalogSearch" type="search" value="{{ $query }}" placeholder="Cari nama barang..." aria-label="Cari nama barang" autocomplete="off">
                </label>

                <label class="stock-filter">
                    <span>Kelompok</span>
                    <select id="catalogGroupFilter">
                        <option value="all" {{ $tab === 'all' ? 'selected' : '' }}>Semua kelompok</option>
                        <option value="indoor" {{ $tab === 'indoor' ? 'selected' : '' }}>Indoor</option>
                        <option value="outdoor" {{ $tab === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                        <option value="inventaris" {{ ($tab === 'inventory' || $tab === 'inventaris') ? 'selected' : '' }}>Inventaris</option>
                    </select>
                </label>

                <label class="stock-filter">
                    <span>Status</span>
                    <select id="catalogStatusFilter">
                        <option value="all">Semua status</option>
                        <option value="danger">Habis</option>
                        <option value="warning">Hampir Habis</option>
                        <option value="safe">Aman</option>
                    </select>
                </label>
            </div>
            <div class="stock-filter-summary" id="catalogFilterSummary" aria-live="polite"></div>

            <div class="table-responsive">
                <table class="catalog-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kelompok</th>
                            <th class="text-right">Harga</th>
                            <th class="text-right">Stok</th>
                            <th class="text-right">Limit</th>
                            <th class="text-right">Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($displayItems->isEmpty())
                            <tr>
                                <td colspan="7" class="empty-state">Tidak ada data</td>
                            </tr>
                        @else
                            @foreach ($displayItems as $item)
                                @php
                                    $statusClass = match (true) {
                                        $item['stock'] === 0 => 'danger',
                                        $item['stock'] <= $item['limit'] => 'warning',
                                        default => 'safe',
                                    };
                                    $itemGroup = ($item['rawGroup'] ?? $item['group']) === 'inventaris' || $item['group'] === 'inventory' ? 'inventaris' : $item['group'];
                                    $isInventory = $itemGroup === 'inventaris';
                                @endphp
                                <tr data-catalog-row data-group="{{ $itemGroup }}" data-status="{{ $statusClass }}">
                                    <td class="item-name">{{ Str::title($item['name']) }}</td>
                                    <td>
                                        <span class="badge {{ $isInventory ? 'badge-inventory' : 'badge-plant' }}">
                                            {{ $item['groupLabel'] ?? match ($item['group']) { 'indoor' => 'Tanaman Indoor', 'outdoor' => 'Tanaman Outdoor', 'inventory', 'inventaris' => 'Inventaris Pendukung', default => 'Belum ditentukan' } }}
                                        </span>
                                    </td>
                                    <td class="text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $item['stock'] }}</td>
                                    <td class="text-right">{{ $item['limit'] }}</td>
                                    <td class="text-right">
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $item['status'] ?? match ($statusClass) { 'danger' => 'Habis', 'warning' => 'Hampir Habis', default => 'Aman' } }}
                                        </span>
                                    </td>
                                    <td class="text-right action-cell">
                                        <div class="action-cell-wrap">
                                            @if (!empty($item['editUrl']))
                                                <button
                                                    type="button"
                                                    class="icon-btn edit-btn"
                                                    data-edit-url="{{ $item['editUrl'] }}"
                                                    data-edit-name="{{ $item['name'] }}"
                                                    data-edit-group="{{ $item['rawGroup'] ?? $item['group'] }}"
                                                    data-edit-price="{{ (int) round((float) $item['price']) }}"
                                                    data-edit-limit="{{ $item['limit'] }}"
                                                    aria-label="Edit {{ $item['name'] }}"
                                                    title="Edit barang"
                                                >
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            @endif
                                            @if (!empty($item['deleteUrl']))
                                                <button
                                                    type="button"
                                                    class="icon-btn delete-btn"
                                                    data-delete-url="{{ $item['deleteUrl'] }}"
                                                    data-delete-name="{{ $item['name'] }}"
                                                    aria-label="Hapus {{ $item['name'] }}"
                                                    title="Hapus barang"
                                                >
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <tr id="catalogNoResults" hidden>
                                <td colspan="7" class="stock-no-results">Tidak ada barang yang cocok dengan pencarian atau filter.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <dialog class="catalog-dialog" id="catalogModal" aria-labelledby="catalogModalLabel">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="catalogModalLabel">Edit Barang</h5>
                <button type="button" class="btn-close-modal" data-dialog-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="editPlantForm" method="POST" action="">
                    @csrf
                    @method('PATCH')

                    <div class="grid-form">
                        <div class="field-group">
                            <label for="editPlantName">Nama</label>
                            <input id="editPlantName" name="nama_tanaman" type="text" maxlength="100" required>
                            <span class="field-error-js text-danger" id="editPlantNameError" style="font-size: 0.8rem; display: none;">Nama barang sudah ada, gunakan nama yang berbeda.</span>
                        </div>

                        <div class="field-group">
                            <label for="editPlantGroup">Kelompok</label>
                            <select id="editPlantGroup" name="kelompok" required>
                                <option value="indoor">Tanaman Indoor</option>
                                <option value="outdoor">Tanaman Outdoor</option>
                                <option value="inventaris">Inventaris Pendukung</option>
                            </select>
                        </div>

                        <div class="grid-2">
                            <div class="field-group">
                                <label for="editPlantPrice">Harga Jual</label>
                                <input id="editPlantPrice" name="harga_jual" type="number" min="0" step="1" inputmode="numeric" required>
                            </div>
                            <div class="field-group">
                                <label for="editPlantLimit">Limit Stok</label>
                                <input id="editPlantLimit" name="batas_stok" type="number" min="0" step="1" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="secondary-btn" data-dialog-close>Batal</button>
                <button type="submit" class="primary-btn" form="editPlantForm">Simpan perubahan</button>
            </div>
        </div>
    </dialog>

    <dialog class="catalog-dialog" id="addItemModal" aria-labelledby="addItemModalLabel">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemModalLabel">Tambah Barang</h5>
                <button type="button" class="btn-close-modal" data-dialog-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addPlantForm" method="POST" action="{{ route('tanaman.store') }}">
                    @csrf
                    <div class="grid-form">
                        <div class="field-group">
                            <label for="newItemName">Nama</label>
                            <input id="newItemName" name="nama_tanaman" type="text" placeholder="Masukkan nama barang" maxlength="100" required>
                            <span class="field-error-js text-danger" id="newItemNameError" style="font-size: 0.8rem; display: none;">Nama barang sudah ada, gunakan nama yang berbeda.</span>
                        </div>

                        <div class="grid-2">
                            <div class="field-group">
                                <label for="newItemGroup">Kelompok</label>
                                <select id="newItemGroup" name="kelompok" required>
                                    <option value="indoor">Tanaman Indoor</option>
                                    <option value="outdoor">Tanaman Outdoor</option>
                                    <option value="inventaris">Inventaris Pendukung</option>
                                </select>
                            </div>
                            <div class="field-group">
                                <label for="newItemPrice">Harga Jual</label>
                                <input id="newItemPrice" name="harga_jual" type="number" min="0" step="1" inputmode="numeric" value="0" required>
                            </div>
                        </div>

                        <div class="field-group">
                            <label for="newItemLimit">Limit Stok</label>
                            <input id="newItemLimit" name="batas_stok" type="number" min="0" step="1" value="0" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="secondary-btn" data-dialog-close>Batal</button>
                <button type="submit" class="primary-btn" form="addPlantForm">Simpan</button>
            </div>
        </div>
    </dialog>

    <dialog class="catalog-dialog" id="deleteModal" aria-labelledby="deleteModalLabel">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Hapus barang?</h5>
                <button type="button" class="btn-close-modal" data-dialog-close aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body">
                <p class="delete-message" id="deleteMessage">Barang ini akan dihapus permanen.</p>
                <form id="deletePlantForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="secondary-btn" data-dialog-close>Batal</button>
                <button type="submit" class="danger-btn" form="deletePlantForm">Hapus</button>
            </div>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('catalogSearch');
            const tabButtons = document.querySelectorAll('.tab-btn');
            const modalElement = document.getElementById('catalogModal');
            const addModalElement = document.getElementById('addItemModal');
            const addTrigger = document.getElementById('addItemTrigger');
            const editForm = document.getElementById('editPlantForm');
            const nameInput = document.getElementById('editPlantName');
            const groupInput = document.getElementById('editPlantGroup');
            const priceInput = document.getElementById('editPlantPrice');
            const limitInput = document.getElementById('editPlantLimit');
            const deleteModalElement = document.getElementById('deleteModal');
            const deleteForm = document.getElementById('deletePlantForm');
            const deleteMessage = document.getElementById('deleteMessage');

            const addForm = document.getElementById('addPlantForm');
            const newNameInput = document.getElementById('newItemName');
            const newNameError = document.getElementById('newItemNameError');
            const editNameError = document.getElementById('editPlantNameError');
            let currentEditingOriginalName = '';

            const getExistingNames = () => {
                return Array.from(document.querySelectorAll('[data-catalog-row] .item-name')).map((el) => el.textContent.trim().toLowerCase());
            };

            const clearAddItemName = () => {
                if (newNameInput) {
                    newNameInput.value = '';
                    newNameInput.classList.remove('input-error');
                }
                if (newNameError) {
                    newNameError.style.display = 'none';
                }
            };

            newNameInput?.addEventListener('input', function () {
                if (newNameError) newNameError.style.display = 'none';
                newNameInput.classList.remove('input-error');
            });

            nameInput?.addEventListener('input', function () {
                if (editNameError) editNameError.style.display = 'none';
                nameInput.classList.remove('input-error');
            });

            addForm?.addEventListener('submit', function (e) {
                const val = (newNameInput ? newNameInput.value : '').trim().toLowerCase();
                const existingNames = getExistingNames();
                if (val && existingNames.includes(val)) {
                    e.preventDefault();
                    if (newNameError) newNameError.style.display = 'block';
                    newNameInput?.classList.add('input-error');
                    newNameInput?.focus();
                }
            });

            editForm?.addEventListener('submit', function (e) {
                const val = (nameInput ? nameInput.value : '').trim().toLowerCase();
                const existingNames = getExistingNames();
                if (val && val !== currentEditingOriginalName.toLowerCase() && existingNames.includes(val)) {
                    e.preventDefault();
                    if (editNameError) editNameError.style.display = 'block';
                    nameInput?.classList.add('input-error');
                    nameInput?.focus();
                }
            });

            document.querySelectorAll('[data-edit-url]').forEach((button) => {
                button.addEventListener('click', function () {
                    editForm.action = this.dataset.editUrl;
                    nameInput.value = this.dataset.editName;
                    currentEditingOriginalName = this.dataset.editName || '';
                    if (editNameError) editNameError.style.display = 'none';
                    nameInput.classList.remove('input-error');
                    groupInput.value = this.dataset.editGroup;
                    priceInput.value = Math.round(Number(this.dataset.editPrice || 0));
                    limitInput.value = this.dataset.editLimit;
                    modalElement.showModal();
                });
            });

            document.querySelectorAll('.delete-btn').forEach((button) => {
                button.addEventListener('click', function () {
                    deleteForm.action = this.dataset.deleteUrl;
                    deleteMessage.textContent = `"${this.dataset.deleteName}" akan dihapus permanen.`;
                    deleteModalElement.showModal();
                });
            });

            addTrigger.addEventListener('click', function () {
                clearAddItemName();
                addModalElement.showModal();
            });

            addModalElement?.addEventListener('close', clearAddItemName);

            document.querySelectorAll('[data-dialog-close]').forEach((button) => {
                button.addEventListener('click', function () {
                    this.closest('dialog').close();
                });
            });



            const groupFilter = document.getElementById('catalogGroupFilter');
            const statusFilter = document.getElementById('catalogStatusFilter');
            const filterSummary = document.getElementById('catalogFilterSummary');
            const noResultsRow = document.getElementById('catalogNoResults');
            const catalogRows = Array.from(document.querySelectorAll('[data-catalog-row]'));

            function filterCatalogRows() {
                const searchTerm = searchInput ? searchInput.value.trim().toLocaleLowerCase('id-ID') : '';
                const selectedGroup = groupFilter ? groupFilter.value : 'all';
                const selectedStatus = statusFilter ? statusFilter.value : 'all';
                let visibleCount = 0;

                catalogRows.forEach(function (row) {
                    const searchableText = row.textContent.toLocaleLowerCase('id-ID');
                    const matchesSearch = searchableText.includes(searchTerm);
                    const rowGroup = row.dataset.group;
                    const matchesGroup = selectedGroup === 'all'
                        || rowGroup === selectedGroup
                        || (selectedGroup === 'inventaris' && rowGroup === 'inventory')
                        || (selectedGroup === 'inventory' && rowGroup === 'inventaris');
                    const matchesStatus = selectedStatus === 'all' || row.dataset.status === selectedStatus;
                    const isVisible = matchesSearch && matchesGroup && matchesStatus;

                    row.hidden = !isVisible;
                    if (isVisible) {
                        visibleCount += 1;
                    }
                });

                if (noResultsRow) {
                    noResultsRow.hidden = visibleCount > 0;
                }
                if (filterSummary) {
                    filterSummary.textContent = `Menampilkan ${visibleCount} dari ${catalogRows.length} barang`;
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterCatalogRows);
            }
            if (groupFilter) {
                groupFilter.addEventListener('change', filterCatalogRows);
            }
            if (statusFilter) {
                statusFilter.addEventListener('change', filterCatalogRows);
            }
            filterCatalogRows();
        });
    </script>

    <style>
        .catalog-page {
            min-height: 100%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 1.5rem;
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

        .primary-btn,
        .secondary-btn,
        .danger-btn {
            border: none;
            border-radius: 10px;
            padding: 0.7rem 1rem;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .primary-btn {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: white;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.2);
        }

        .primary-btn:hover {
            background: #047857;
            color: white;
            box-shadow: 0 6px 14px rgba(5, 150, 105, 0.3);
            transform: translateY(-1px);
        }

        .secondary-btn {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
        }

        .secondary-btn:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(220, 38, 38, 0.3);
            transform: translateY(-1px);
        }

        .danger-btn {
            background: linear-gradient(135deg, #991b1b 0%, #7f1d1d 100%);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(153, 27, 27, 0.25);
        }

        .danger-btn:hover {
            background: linear-gradient(135deg, #7f1d1d 0%, #450a0a 100%);
            color: #ffffff;
            box-shadow: 0 6px 14px rgba(127, 29, 29, 0.35);
            transform: translateY(-1px);
        }

        .primary-btn:active,
        .secondary-btn:active,
        .danger-btn:active {
            transform: translateY(0);
        }

        .panel-card,
        .card {
            background: #FFFFFF !important;
            border: 1px solid #DCE6E0 !important;
            border-radius: 18px !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04) !important;
            overflow: hidden;
        }

        .panel-header,
        .card-header {
            padding: 1.2rem 1.2rem 0.9rem !important;
            background: transparent !important;
            border-bottom: none !important;
        }

        .panel-title,
        .card-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0F172A;
        }

        .panel-subtitle,
        .card-subtitle {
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

        .catalog-table {
            width: 100%;
            border-collapse: collapse;
        }

        .catalog-table th,
        .catalog-table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #E2E8F0;
            text-align: left;
            vertical-align: middle;
        }

        .catalog-table thead th {
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748B;
            font-weight: 800;
        }

        .catalog-table tbody tr:last-child td {
            border-bottom: none;
        }

        .item-name {
            font-weight: 600;
            color: #0F172A;
            text-transform: capitalize;
        }

        .muted {
            color: #64748B;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.65rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: 0.01em;
        }

        .badge-plant {
            background: #ECFDF5;
            color: #047857;
        }

        .badge-inventory {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .badge-secondary {
            background: #F1F5F9;
            color: #475569;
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

        .text-right {
            text-align: right;
        }

        .action-cell {
            white-space: nowrap;
        }

        .action-cell-wrap {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.35rem;
        }

        .icon-btn {
            border: 1px solid transparent;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
            background: #F8FAFC;
            color: #475569;
            border-color: #E2E8F0;
        }

        .icon-btn:hover {
            background: #EFF6FF;
            color: #2563EB;
            border-color: #BFDBFE;
        }

        .icon-btn.delete-btn {
            background: #FEF2F2;
            color: #DC2626;
            border-color: #FECACA;
        }

        .icon-btn.delete-btn:hover {
            background: #FEE2E2;
            color: #DC2626;
            border-color: #FCA5A5;
        }

        .empty-state {
            text-align: center;
            color: #64748B;
            font-weight: 600;
            padding: 1.2rem 1rem;
        }

        .catalog-alert {
            margin-bottom: 1rem;
            padding: 0.8rem 1rem;
            border: 1px solid #BBF7D0;
            border-radius: 10px;
            background: #DCFCE7;
            color: #15803D;
        }

        .catalog-alert-error {
            border-color: #FECACA;
            background: #FEE2E2;
            color: #B91C1C;
        }

        .modal-header,
        .modal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .catalog-dialog {
            width: min(34rem, calc(100vw - 2rem));
            max-width: none;
            max-height: calc(100dvh - 2rem);
            padding: 0;
            overflow-y: auto;
            border: none;
            border-radius: 14px;
            background: #FFFFFF;
            color: #0F172A;
            box-shadow: 0 24px 70px rgba(17, 24, 39, 0.24);
        }

        .catalog-dialog::backdrop {
            background: rgba(18, 35, 25, 0.48);
            backdrop-filter: blur(3px);
        }

        .catalog-dialog .modal-content {
            border: 0;
            border-radius: inherit;
        }

        .modal-header {
            padding: 1rem 1rem 0.75rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .modal-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 800;
            color: #0F172A;
        }

        .btn-close,
        .btn-close-modal {
            border: none;
            background: transparent;
            font-size: 1.2rem;
            color: #64748B !important;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            padding: 0;
            transition: all 0.2s ease;
        }

        .btn-close:hover,
        .btn-close-modal:hover {
            background: #F1F5F9;
            color: #0F172A !important;
        }

        .btn-close-modal i {
            color: #64748B !important;
            font-size: 1.2rem;
            line-height: 1;
            font-weight: 700;
        }

        .modal-body {
            padding: 1rem;
        }

        .grid-form {
            display: grid;
            gap: 1rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
        }

        .field-group {
            display: grid;
            gap: 0.45rem;
        }

        .field-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748B;
        }

        .field-group input,
        .field-group select {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            background: #fff;
            padding: 0.72rem 0.8rem;
            color: #0F172A;
        }

        #editPlantPrice::-webkit-outer-spin-button,
        #editPlantPrice::-webkit-inner-spin-button,
        #newItemPrice::-webkit-outer-spin-button,
        #newItemPrice::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #editPlantPrice,
        #newItemPrice {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        .radio-group {
            display: flex;
            align-items: center;
            gap: 1.2rem;
            flex-wrap: wrap;
            padding: 0.2rem 0;
        }

        .radio-group label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.88rem;
            color: #0F172A;
            font-weight: 600;
        }

        .modal-footer {
            padding: 0.9rem 1rem 1rem;
            gap: 0.75rem;
        }

        .delete-message {
            margin: 0;
            color: #64748B;
        }

        @media (max-width: 767.98px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stock-filters {
                grid-template-columns: 1fr;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection