<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Tanaman;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function dashboard(): View
    {
        $currentDate = Carbon::now();
        $currentYear = (int) $currentDate->year;
        $currentMonth = (int) $currentDate->month;
        $currentMonthIndex = $currentMonth - 1;

        // 1. Kartu Stat
        $tanamanTerjualBulanIni = (int) DetailTransaksi::whereHas('transaksi', function (Builder $query) use ($currentYear, $currentMonth): void {
            $query->where('jenis_aksi', 'Keluar')
                ->whereYear('tanggal', $currentYear)
                ->whereMonth('tanggal', $currentMonth);
        })->sum('jumlah');

        $stats = [
            ['title' => 'Bulan', 'value' => $currentDate->locale('id')->translatedFormat('F'), 'icon' => 'bi bi-calendar3'],
            ['title' => 'Tanaman Terjual', 'value' => number_format($tanamanTerjualBulanIni, 0, ',', '.'), 'icon' => 'bi bi-cart-check'],
        ];

        // 2. Ringkasan Stok
        $almostTanaman = Tanaman::where('stok_sekarang', '>', 0)
            ->whereIn('kelompok', ['indoor', 'outdoor'])
            ->where('stok_sekarang', '>', 0)
            ->whereColumn('stok_sekarang', '<=', 'batas_stok')
            ->count();
        $emptyTanaman = Tanaman::whereIn('kelompok', ['indoor', 'outdoor'])->where('stok_sekarang', 0)->count();

        $almostInventaris = Tanaman::where('kelompok', 'inventaris')
            ->where('stok_sekarang', '>', 0)
            ->whereColumn('stok_sekarang', '<=', 'batas_stok')
            ->count();
        $emptyInventaris = Tanaman::where('kelompok', 'inventaris')->where('stok_sekarang', 0)->count();

        $stockSummaries = [
            [
                'title' => 'Tanaman',
                'icon' => 'bi bi-tree',
                'almost' => $almostTanaman,
                'empty' => $emptyTanaman,
            ],
            [
                'title' => 'Inventaris',
                'icon' => 'bi bi-box-seam',
                'almost' => $almostInventaris,
                'empty' => $emptyInventaris,
            ],
        ];

        // 3. Tanaman Paling Laris (Top 15 untuk filter Semua, Tanaman, Inventaris)
        $topPlants = DetailTransaksi::query()
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
            ->leftJoin('tanaman', 'detail_transaksi.id_tanaman', '=', 'tanaman.id_tanaman')
            ->where('transaksi.jenis_aksi', 'Keluar')
            ->selectRaw('
                COALESCE(detail_transaksi.nama_tanaman, tanaman.nama_tanaman, "—") as plant_name,
                COALESCE(detail_transaksi.kelompok, tanaman.kelompok, "indoor") as category_raw,
                SUM(detail_transaksi.jumlah) as sold,
                SUM(detail_transaksi.subtotal) as revenue
            ')
            ->groupBy('plant_name', 'category_raw')
            ->orderByDesc('sold')
            ->take(15)
            ->get()
            ->map(fn ($item): array => [
                'name' => $item->plant_name,
                'category' => match ($item->category_raw) {
                    'indoor' => 'Indoor',
                    'outdoor' => 'Outdoor',
                    default => 'Inventaris',
                },
                'sold' => (int) ($item->sold ?? 0),
                'revenue' => (float) ($item->revenue ?? 0),
            ]);

        // 4. Peringatan Stok Menipis
        $criticalStocks = Tanaman::query()
            ->withSum([
                'detailTransaksi as terjual' => fn (Builder $query): Builder => $query->whereHas(
                    'transaksi',
                    fn (Builder $transactionQuery): Builder => $transactionQuery->where('jenis_aksi', 'Keluar'),
                ),
            ], 'jumlah')
            ->whereColumn('stok_sekarang', '<=', 'batas_stok')
            ->orderByRaw('CASE WHEN stok_sekarang = 0 THEN 0 ELSE 1 END')
            ->orderBy('nama_tanaman')
            ->get()
            ->map(fn (Tanaman $tanaman): array => [
                'name' => $tanaman->nama_tanaman,
                'group' => match ($tanaman->kelompok) {
                    'indoor' => 'Tanaman Indoor',
                    'outdoor' => 'Tanaman Outdoor',
                    default => 'Inventaris Pendukung',
                },
                'stock' => $tanaman->stok_sekarang,
                'limit' => $tanaman->batas_stok,
                'sold' => (int) ($tanaman->terjual ?? 0),
                'status' => match (true) {
                    $tanaman->stok_sekarang === 0 => 'Habis',
                    $tanaman->stok_sekarang <= $tanaman->batas_stok => 'Hampir Habis',
                    default => 'Aman',
                },
            ]);

        // 5. Data Grafik Laba Bersih
        // Laba = (harga_jual - harga_beli_terbaru) × jumlah
        // harga_beli_terbaru = harga satuan pada transaksi Masuk terakhir
        // untuk tanaman yang sama, pada atau sebelum tanggal transaksi Keluar.

        $isSqlite = DB::getDriverName() === 'sqlite';
        $yearSql = $isSqlite ? "CAST(strftime('%Y', transaksi.tanggal) AS INTEGER)" : 'YEAR(transaksi.tanggal)';
        $monthSql = $isSqlite ? "CAST(strftime('%m', transaksi.tanggal) AS INTEGER)" : 'MONTH(transaksi.tanggal)';
        $weekSql = $isSqlite
            ? "(((CAST(strftime('%d', transaksi.tanggal) AS INTEGER) - 1) / 7) + 1)"
            : '(FLOOR((DAY(transaksi.tanggal) - 1) / 7) + 1)';

        // Ambil semua transaksi Masuk: id_tanaman, harga_satuan, tanggal — untuk lookup harga beli terbaru
        $allMasukRows = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
            ->where('transaksi.jenis_aksi', 'Masuk')
            ->select('detail_transaksi.id_tanaman', 'detail_transaksi.nama_tanaman', 'detail_transaksi.harga_satuan', 'transaksi.tanggal')
            ->orderBy('transaksi.tanggal', 'desc')
            ->orderByDesc('detail_transaksi.id_detail')
            ->get();

        // Kelompokkan harga beli per tanaman (berdasarkan ID dan Nama)
        $masukByTanaman = [];
        $masukByName = [];
        foreach ($allMasukRows as $row) {
            $entry = [
                'tanggal' => $row->tanggal,
                'harga' => (float) $row->harga_satuan,
            ];
            if (! empty($row->id_tanaman)) {
                $masukByTanaman[$row->id_tanaman][] = $entry;
            }
            if (! empty($row->nama_tanaman)) {
                $keyName = mb_strtolower(trim($row->nama_tanaman));
                $masukByName[$keyName][] = $entry;
            }
        }

        // Ambil semua detail transaksi Keluar lengkap dengan tanggal & tahun-bulan-minggu
        $keluarRows = DB::table('detail_transaksi')
            ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
            ->leftJoin('tanaman', 'detail_transaksi.id_tanaman', '=', 'tanaman.id_tanaman')
            ->where('transaksi.jenis_aksi', 'Keluar')
            ->selectRaw("
                detail_transaksi.id_tanaman,
                detail_transaksi.nama_tanaman,
                COALESCE(NULLIF(detail_transaksi.kelompok, ''), NULLIF(tanaman.kelompok, ''), 'indoor') as kelompok,
                tanaman.kelompok as tanaman_kelompok,
                detail_transaksi.harga_beli_terbaru,
                detail_transaksi.harga_satuan as harga_jual,
                detail_transaksi.jumlah,
                transaksi.tanggal,
                {$yearSql} as tahun,
                {$monthSql} as bulan,
                {$weekSql} as minggu
            ")
            ->orderBy('transaksi.tanggal')
            ->get();

        /**
         * Untuk satu transaksi Keluar pada tanggal tertentu, cari harga beli terbaru
         * dari transaksi Masuk yang tanggalnya ≤ tanggal Keluar tersebut.
         * Jika tanggalnya tidak cocok, gunakan harga Masuk terbaru barang tersebut.
         *
         * @param  array<string, array<array{tanggal: string, harga: float}>>  $masukByTanaman
         * @param  array<string, array<array{tanggal: string, harga: float}>>  $masukByName
         */
        $getHargaBeli = static function (?string $idTanaman, ?string $namaTanaman, string $tanggalKeluar, array $masukByTanaman, array $masukByName): float {
            $candidates = [];
            if (! empty($idTanaman) && isset($masukByTanaman[$idTanaman])) {
                $candidates = $masukByTanaman[$idTanaman];
            } elseif (! empty($namaTanaman)) {
                $keyName = mb_strtolower(trim($namaTanaman));
                if (isset($masukByName[$keyName])) {
                    $candidates = $masukByName[$keyName];
                }
            }

            if (empty($candidates)) {
                return 0.0;
            }

            // Cari transaksi Masuk yang tanggalnya <= tanggal Keluar (sampai akhir hari transaksi keluar)
            $maxTanggal = Carbon::parse($tanggalKeluar)->endOfDay()->toDateTimeString();
            foreach ($candidates as $masuk) {
                if ($masuk['tanggal'] <= $maxTanggal) {
                    return $masuk['harga'];
                }
            }

            // Fallback: harga beli terbaru barang tersebut jika tanggalnya meleset
            return $candidates[0]['harga'] ?? 0.0;
        };

        // Hitung laba & kuantitas terjual (tanaman vs inventaris) per baris transaksi Keluar
        $availableYearsSet = [];
        $labaPerYearMonth = [];
        $labaPerYearMonthWeek = [];
        $labaPerYear = [];

        $qtyPerYear = [];
        $qtyPerYearMonth = [];
        $qtyPerYearMonthWeek = [];

        foreach ($keluarRows as $row) {
            $hargaBeli = ((float) ($row->harga_beli_terbaru ?? 0) > 0)
                ? (float) $row->harga_beli_terbaru
                : $getHargaBeli($row->id_tanaman, $row->nama_tanaman, $row->tanggal, $masukByTanaman, $masukByName);
            $laba = ((float) $row->harga_jual - $hargaBeli) * (int) $row->jumlah;

            $tahun = (string) $row->tahun;
            $bulan = (int) $row->bulan;
            $minggu = min((int) $row->minggu, 4);
            $jumlah = (int) $row->jumlah;
            $kel = strtolower(trim((string) ($row->kelompok ?? $row->tanaman_kelompok ?? '')));
            $isInventaris = in_array($kel, ['inventaris', 'inventory'], true)
                || str_starts_with((string) ($row->id_tanaman ?? ''), 'INV');

            $availableYearsSet[$tahun] = true;

            // Agregasi Laba (Tanaman vs Inventaris vs Total)
            if (! isset($labaPerYear[$tahun])) {
                $labaPerYear[$tahun] = ['tanaman' => 0.0, 'inventaris' => 0.0, 'total' => 0.0];
            }
            if (! isset($labaPerYearMonth[$tahun][$bulan])) {
                $labaPerYearMonth[$tahun][$bulan] = ['tanaman' => 0.0, 'inventaris' => 0.0, 'total' => 0.0];
            }
            if (! isset($labaPerYearMonthWeek[$tahun][$bulan][$minggu])) {
                $labaPerYearMonthWeek[$tahun][$bulan][$minggu] = ['tanaman' => 0.0, 'inventaris' => 0.0, 'total' => 0.0];
            }

            if ($isInventaris) {
                $labaPerYear[$tahun]['inventaris'] += $laba;
                $labaPerYearMonth[$tahun][$bulan]['inventaris'] += $laba;
                $labaPerYearMonthWeek[$tahun][$bulan][$minggu]['inventaris'] += $laba;
            } else {
                $labaPerYear[$tahun]['tanaman'] += $laba;
                $labaPerYearMonth[$tahun][$bulan]['tanaman'] += $laba;
                $labaPerYearMonthWeek[$tahun][$bulan][$minggu]['tanaman'] += $laba;
            }
            $labaPerYear[$tahun]['total'] += $laba;
            $labaPerYearMonth[$tahun][$bulan]['total'] += $laba;
            $labaPerYearMonthWeek[$tahun][$bulan][$minggu]['total'] += $laba;

            // Agregasi Kuantitas Terjual
            if (! isset($qtyPerYear[$tahun])) {
                $qtyPerYear[$tahun] = ['tanaman' => 0, 'inventaris' => 0, 'total' => 0];
            }
            if (! isset($qtyPerYearMonth[$tahun][$bulan])) {
                $qtyPerYearMonth[$tahun][$bulan] = ['tanaman' => 0, 'inventaris' => 0, 'total' => 0];
            }
            if (! isset($qtyPerYearMonthWeek[$tahun][$bulan][$minggu])) {
                $qtyPerYearMonthWeek[$tahun][$bulan][$minggu] = ['tanaman' => 0, 'inventaris' => 0, 'total' => 0];
            }

            if ($isInventaris) {
                $qtyPerYear[$tahun]['inventaris'] += $jumlah;
                $qtyPerYearMonth[$tahun][$bulan]['inventaris'] += $jumlah;
                $qtyPerYearMonthWeek[$tahun][$bulan][$minggu]['inventaris'] += $jumlah;
            } else {
                $qtyPerYear[$tahun]['tanaman'] += $jumlah;
                $qtyPerYearMonth[$tahun][$bulan]['tanaman'] += $jumlah;
                $qtyPerYearMonthWeek[$tahun][$bulan][$minggu]['tanaman'] += $jumlah;
            }
            $qtyPerYear[$tahun]['total'] += $jumlah;
            $qtyPerYearMonth[$tahun][$bulan]['total'] += $jumlah;
            $qtyPerYearMonthWeek[$tahun][$bulan][$minggu]['total'] += $jumlah;
        }

        $availableYears = array_keys($availableYearsSet);
        sort($availableYears);
        if (empty($availableYears)) {
            $availableYears = [(string) $currentYear];
        }

        // Yearly chart (Laba & Qty)
        $yearlyProfitChart = array_map(fn (string $yr): array => [
            'label' => $yr,
            'value' => $labaPerYear[$yr]['total'] ?? 0.0,
            'tanaman' => $labaPerYear[$yr]['tanaman'] ?? 0.0,
            'inventaris' => $labaPerYear[$yr]['inventaris'] ?? 0.0,
        ], $availableYears);

        $yearlyQtyChart = array_map(fn (string $yr): array => [
            'label' => $yr,
            'value' => $qtyPerYear[$yr]['total'] ?? 0,
            'tanaman' => $qtyPerYear[$yr]['tanaman'] ?? 0,
            'inventaris' => $qtyPerYear[$yr]['inventaris'] ?? 0,
        ], $availableYears);

        // Monthly chart (Laba & Qty)
        $monthShortNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyProfitChart = [];
        $monthlyQtyChart = [];
        foreach ($availableYears as $yearStr) {
            $monthlyProfitChart[$yearStr] = [];
            $monthlyQtyChart[$yearStr] = [];
            for ($m = 1; $m <= 12; $m++) {
                $monthlyProfitChart[$yearStr][] = [
                    'label' => $monthShortNames[$m - 1],
                    'value' => $labaPerYearMonth[$yearStr][$m]['total'] ?? 0.0,
                    'tanaman' => $labaPerYearMonth[$yearStr][$m]['tanaman'] ?? 0.0,
                    'inventaris' => $labaPerYearMonth[$yearStr][$m]['inventaris'] ?? 0.0,
                ];
                $monthlyQtyChart[$yearStr][] = [
                    'label' => $monthShortNames[$m - 1],
                    'value' => $qtyPerYearMonth[$yearStr][$m]['total'] ?? 0,
                    'tanaman' => $qtyPerYearMonth[$yearStr][$m]['tanaman'] ?? 0,
                    'inventaris' => $qtyPerYearMonth[$yearStr][$m]['inventaris'] ?? 0,
                ];
            }
        }

        // Weekly chart (Laba & Qty)
        $weeklyProfitChart = [];
        $weeklyQtyChart = [];
        foreach ($availableYears as $yearStr) {
            foreach (range(1, 12) as $m) {
                if (! isset($labaPerYearMonthWeek[$yearStr][$m]) && ! isset($qtyPerYearMonthWeek[$yearStr][$m])) {
                    continue;
                }

                if (! isset($weeklyProfitChart[$yearStr])) {
                    $weeklyProfitChart[$yearStr] = [];
                    $weeklyQtyChart[$yearStr] = [];
                }

                $weeklyProfitChart[$yearStr][$m - 1] = [
                    [
                        'label' => 'Mg 1',
                        'value' => $labaPerYearMonthWeek[$yearStr][$m][1]['total'] ?? 0.0,
                        'tanaman' => $labaPerYearMonthWeek[$yearStr][$m][1]['tanaman'] ?? 0.0,
                        'inventaris' => $labaPerYearMonthWeek[$yearStr][$m][1]['inventaris'] ?? 0.0,
                    ],
                    [
                        'label' => 'Mg 2',
                        'value' => $labaPerYearMonthWeek[$yearStr][$m][2]['total'] ?? 0.0,
                        'tanaman' => $labaPerYearMonthWeek[$yearStr][$m][2]['tanaman'] ?? 0.0,
                        'inventaris' => $labaPerYearMonthWeek[$yearStr][$m][2]['inventaris'] ?? 0.0,
                    ],
                    [
                        'label' => 'Mg 3',
                        'value' => $labaPerYearMonthWeek[$yearStr][$m][3]['total'] ?? 0.0,
                        'tanaman' => $labaPerYearMonthWeek[$yearStr][$m][3]['tanaman'] ?? 0.0,
                        'inventaris' => $labaPerYearMonthWeek[$yearStr][$m][3]['inventaris'] ?? 0.0,
                    ],
                    [
                        'label' => 'Mg 4',
                        'value' => $labaPerYearMonthWeek[$yearStr][$m][4]['total'] ?? 0.0,
                        'tanaman' => $labaPerYearMonthWeek[$yearStr][$m][4]['tanaman'] ?? 0.0,
                        'inventaris' => $labaPerYearMonthWeek[$yearStr][$m][4]['inventaris'] ?? 0.0,
                    ],
                ];

                $weeklyQtyChart[$yearStr][$m - 1] = [
                    [
                        'label' => 'Mg 1',
                        'value' => $qtyPerYearMonthWeek[$yearStr][$m][1]['total'] ?? 0,
                        'tanaman' => $qtyPerYearMonthWeek[$yearStr][$m][1]['tanaman'] ?? 0,
                        'inventaris' => $qtyPerYearMonthWeek[$yearStr][$m][1]['inventaris'] ?? 0,
                    ],
                    [
                        'label' => 'Mg 2',
                        'value' => $qtyPerYearMonthWeek[$yearStr][$m][2]['total'] ?? 0,
                        'tanaman' => $qtyPerYearMonthWeek[$yearStr][$m][2]['tanaman'] ?? 0,
                        'inventaris' => $qtyPerYearMonthWeek[$yearStr][$m][2]['inventaris'] ?? 0,
                    ],
                    [
                        'label' => 'Mg 3',
                        'value' => $qtyPerYearMonthWeek[$yearStr][$m][3]['total'] ?? 0,
                        'tanaman' => $qtyPerYearMonthWeek[$yearStr][$m][3]['tanaman'] ?? 0,
                        'inventaris' => $qtyPerYearMonthWeek[$yearStr][$m][3]['inventaris'] ?? 0,
                    ],
                    [
                        'label' => 'Mg 4',
                        'value' => $qtyPerYearMonthWeek[$yearStr][$m][4]['total'] ?? 0,
                        'tanaman' => $qtyPerYearMonthWeek[$yearStr][$m][4]['tanaman'] ?? 0,
                        'inventaris' => $qtyPerYearMonthWeek[$yearStr][$m][4]['inventaris'] ?? 0,
                    ],
                ];
            }
        }

        $chartData = [
            'profit' => [
                'weekly' => $weeklyProfitChart,
                'monthly' => $monthlyProfitChart,
                'yearly' => $yearlyProfitChart,
            ],
            'quantity' => [
                'weekly' => $weeklyQtyChart,
                'monthly' => $monthlyQtyChart,
                'yearly' => $yearlyQtyChart,
            ],
            'weekly' => $weeklyProfitChart,
            'monthly' => $monthlyProfitChart,
            'yearly' => $yearlyProfitChart,
        ];

        return view('dashboard', [
            'key' => 'dashboard',
            'stats' => $stats,
            'stockSummaries' => $stockSummaries,
            'topPlants' => $topPlants,
            'criticalStocks' => $criticalStocks,
            'chartData' => $chartData,
            'availableYears' => $availableYears,
            'currentYear' => $currentYear,
            'currentMonthIndex' => $currentMonthIndex,
        ]);
    }

    public function transaksi_harian(): View
    {
        $dbItems = Tanaman::query()
            ->orderBy('nama_tanaman')
            ->get()
            ->map(fn (Tanaman $tanaman): array => [
                'id' => $tanaman->id_tanaman,
                'name' => $tanaman->nama_tanaman,
                'stock' => $tanaman->stok_sekarang,
                'price_sell' => (float) $tanaman->harga_jual,
                'type' => $tanaman->kelompok === 'inventaris' ? 'inventory' : 'tanaman',
            ]);

        $items = $dbItems;

        $transactions = Transaksi::with(['detailTransaksi.tanaman'])
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get()
            ->flatMap(fn (Transaksi $transaksi) => $transaksi->detailTransaksi->map(fn (DetailTransaksi $detail): array => [
                'id' => $detail->id_detail,
                'date' => $transaksi->tanggal->toDateString(),
                'time' => $transaksi->created_at ? $transaksi->created_at->format('H:i') : null,
                'kind' => strtolower($transaksi->jenis_aksi) === 'masuk' ? 'masuk' : 'keluar',
                'itemName' => $detail->nama_tanaman ?? $detail->tanaman?->nama_tanaman ?? '—',
                'qty' => $detail->jumlah,
                'price' => (float) $detail->harga_satuan,
                'keterangan' => $transaksi->keterangan,
            ]))
            ->sortByDesc(fn (array $item) => $item['id'])
            ->values();

        $outTypes = ['Terjual Eceran', 'Pesanan Toko', 'Pengiriman', 'Lainnya'];

        return view('transaksi_harian', [
            'key' => 'transaksi_harian',
            'items' => $items,
            'transactions' => $transactions,
            'outTypes' => $outTypes,
        ]);
    }

    public function storeTransaksi(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jenis_aksi' => ['required', Rule::in(['Masuk', 'Keluar'])],
            'id_tanaman' => ['required', 'string', 'exists:tanaman,id_tanaman'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'id_tanaman.required' => 'Pilih nama barang terlebih dahulu.',
            'id_tanaman.exists' => 'Barang yang dipilih tidak ditemukan di database.',
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.min' => 'Jumlah minimal 1.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
        ]);

        $tanaman = Tanaman::find($validated['id_tanaman']);
        $jumlah = (int) $validated['jumlah'];
        $hargaSatuan = (float) $validated['harga_satuan'];
        if ($validated['jenis_aksi'] === 'Keluar' && $hargaSatuan <= 0 && $tanaman && (float) $tanaman->harga_jual > 0) {
            $hargaSatuan = (float) $tanaman->harga_jual;
        }
        $subtotal = $jumlah * $hargaSatuan;

        if ($validated['jenis_aksi'] === 'Keluar') {
            if ($tanaman->stok_sekarang <= 0) {
                return back()
                    ->withInput()
                    ->withErrors(['id_tanaman' => "Stok untuk {$tanaman->nama_tanaman} sudah habis (0 unit), tidak dapat melakukan penjualan."]);
            }

            if ($jumlah > $tanaman->stok_sekarang) {
                return back()
                    ->withInput()
                    ->withErrors(['jumlah' => "Jumlah jual melebihi stok yang ada. Maksimal penjualan untuk {$tanaman->nama_tanaman} adalah {$tanaman->stok_sekarang} unit."]);
            }
        }

        DB::transaction(function () use ($validated, $tanaman, $jumlah, $hargaSatuan, $subtotal): void {
            $idTransaksi = 'TRX-'.strtoupper(Str::random(8));

            $transaksi = Transaksi::create([
                'id_transaksi' => $idTransaksi,
                'tanggal' => Carbon::parse($validated['tanggal'])->setTimeFrom(now()),
                'jenis_aksi' => $validated['jenis_aksi'],
                'total_bayar' => $subtotal,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $hargaBeliTerbaru = 0.0;
            if ($validated['jenis_aksi'] === 'Keluar') {
                $cutoffDate = Carbon::parse($validated['tanggal'])->endOfDay();

                // 1. Cari transaksi Masuk berdasarkan id_tanaman dengan tanggal <= cutoffDate
                $latestMasuk = DB::table('detail_transaksi')
                    ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
                    ->where('transaksi.jenis_aksi', 'Masuk')
                    ->where('detail_transaksi.id_tanaman', $validated['id_tanaman'])
                    ->where('transaksi.tanggal', '<=', $cutoffDate)
                    ->orderBy('transaksi.tanggal', 'desc')
                    ->orderByDesc('detail_transaksi.id_detail')
                    ->value('detail_transaksi.harga_satuan');

                // 2. Jika belum ditemukan, cari berdasarkan nama_tanaman dengan tanggal <= cutoffDate
                if ($latestMasuk === null && $tanaman?->nama_tanaman) {
                    $latestMasuk = DB::table('detail_transaksi')
                        ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
                        ->where('transaksi.jenis_aksi', 'Masuk')
                        ->where('detail_transaksi.nama_tanaman', $tanaman->nama_tanaman)
                        ->where('transaksi.tanggal', '<=', $cutoffDate)
                        ->orderBy('transaksi.tanggal', 'desc')
                        ->orderByDesc('detail_transaksi.id_detail')
                        ->value('detail_transaksi.harga_satuan');
                }

                // 3. Fallback: cari transaksi Masuk terbaru tanpa batasan tanggal
                if ($latestMasuk === null) {
                    $latestMasuk = DB::table('detail_transaksi')
                        ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
                        ->where('transaksi.jenis_aksi', 'Masuk')
                        ->where('detail_transaksi.id_tanaman', $validated['id_tanaman'])
                        ->orderBy('transaksi.tanggal', 'desc')
                        ->orderByDesc('detail_transaksi.id_detail')
                        ->value('detail_transaksi.harga_satuan');
                }

                if ($latestMasuk === null && $tanaman?->nama_tanaman) {
                    $latestMasuk = DB::table('detail_transaksi')
                        ->join('transaksi', 'detail_transaksi.id_transaksi', '=', 'transaksi.id_transaksi')
                        ->where('transaksi.jenis_aksi', 'Masuk')
                        ->where('detail_transaksi.nama_tanaman', $tanaman->nama_tanaman)
                        ->orderBy('transaksi.tanggal', 'desc')
                        ->orderByDesc('detail_transaksi.id_detail')
                        ->value('detail_transaksi.harga_satuan');
                }

                $hargaBeliTerbaru = (float) ($latestMasuk ?? 0.0);
            }

            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id_transaksi,
                'id_tanaman' => $tanaman?->id_tanaman,
                'nama_tanaman' => $tanaman?->nama_tanaman,
                'kelompok' => $tanaman?->kelompok,
                'harga_beli_terbaru' => $hargaBeliTerbaru,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'subtotal' => $subtotal,
            ]);

            if ($tanaman) {
                if ($validated['jenis_aksi'] === 'Masuk') {
                    $tanaman->increment('stok_sekarang', $jumlah);
                } else {
                    $tanaman->decrement('stok_sekarang', $jumlah);
                }
            }
        });

        return redirect()->route('transaksi_harian')->with('status', 'Transaksi berhasil disimpan.');
    }

    public function katalog_barang(Request $request): View
    {
        $searchQuery = $request->string('q')->toString();
        $requestedTab = $request->query('tab', 'all');
        $activeTab = in_array($requestedTab, ['all', 'indoor', 'outdoor', 'inventory'], true)
            ? $requestedTab
            : 'all';

        $items = Tanaman::query()
            ->withSum([
                'detailTransaksi as terjual' => fn (Builder $query): Builder => $query->whereHas(
                    'transaksi',
                    fn (Builder $transactionQuery): Builder => $transactionQuery->where('jenis_aksi', 'Keluar'),
                ),
            ], 'jumlah')
            ->when($searchQuery !== '', fn (Builder $query): Builder => $query->where('nama_tanaman', 'like', "%{$searchQuery}%"))
            ->when($activeTab === 'indoor' || $activeTab === 'outdoor', fn (Builder $query): Builder => $query->where('kelompok', $activeTab))
            ->when($activeTab === 'inventory', fn (Builder $query): Builder => $query->where('kelompok', 'inventaris'))
            ->orderBy('nama_tanaman')
            ->get()
            ->map(fn (Tanaman $tanaman): array => [
                'type' => $tanaman->kelompok === 'inventaris' ? 'inventory' : 'tanaman',
                'id' => $tanaman->id_tanaman,
                'name' => $tanaman->nama_tanaman,
                'group' => $tanaman->kelompok === 'inventaris' ? 'inventory' : $tanaman->kelompok,
                'groupLabel' => match ($tanaman->kelompok) {
                    'indoor' => 'Tanaman Indoor',
                    'outdoor' => 'Tanaman Outdoor',
                    default => 'Inventaris Pendukung',
                },
                'rawGroup' => $tanaman->kelompok,
                'price' => (float) $tanaman->harga_jual,
                'stock' => $tanaman->stok_sekarang,
                'limit' => $tanaman->batas_stok,
                'sold' => (int) ($tanaman->terjual ?? 0),
                'status' => match (true) {
                    $tanaman->stok_sekarang === 0 => 'Habis',
                    $tanaman->stok_sekarang <= $tanaman->batas_stok => 'Hampir Habis',
                    default => 'Aman',
                },
                'editUrl' => route('tanaman.update', $tanaman),
                'deleteUrl' => route('tanaman.destroy', $tanaman),
            ]);

        return view('katalog_barang', [
            'key' => 'katalog_barang',
            'items' => $items,
            'query' => $searchQuery,
            'tab' => $activeTab,
        ]);
    }

    public function storeTanaman(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:100', Rule::unique('tanaman', 'nama_tanaman')],
            'kelompok' => ['required', Rule::in(['indoor', 'outdoor', 'inventaris'])],
            'harga_jual' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'batas_stok' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'nama_tanaman.unique' => 'Nama barang sudah ada, gunakan nama yang berbeda.',
            'harga_jual.integer' => 'Harga jual harus berupa bilangan bulat.',
        ]);

        $prefix = $validated['kelompok'] === 'inventaris' ? 'INV' : 'TNM';
        $latestId = Tanaman::where('id_tanaman', 'like', "{$prefix}-%")->max('id_tanaman');
        $nextNum = 1;
        if ($latestId && preg_match('/-(\d+)$/', $latestId, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }
        $newId = sprintf('%s-%03d', $prefix, $nextNum);
        while (Tanaman::where('id_tanaman', $newId)->exists()) {
            $nextNum++;
            $newId = sprintf('%s-%03d', $prefix, $nextNum);
        }

        Tanaman::create([
            'id_tanaman' => $newId,
            'nama_tanaman' => $validated['nama_tanaman'],
            'kelompok' => $validated['kelompok'],
            'harga_jual' => $validated['harga_jual'],
            'stok_sekarang' => 0,
            'batas_stok' => $validated['batas_stok'],
        ]);

        return redirect()->route('katalog_barang')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function updateTanaman(Request $request, Tanaman $tanaman): RedirectResponse
    {
        $validated = $request->validate([
            'nama_tanaman' => ['required', 'string', 'max:100', Rule::unique('tanaman', 'nama_tanaman')->ignore($tanaman->id_tanaman, 'id_tanaman')],
            'kelompok' => ['required', Rule::in(['indoor', 'outdoor', 'inventaris'])],
            'harga_jual' => ['required', 'integer', 'min:0', 'max:9999999999'],
            'batas_stok' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'nama_tanaman.unique' => 'Nama barang sudah ada, gunakan nama yang berbeda.',
            'harga_jual.integer' => 'Harga jual harus berupa bilangan bulat.',
        ]);

        $tanaman->update($validated);

        return redirect()->route('katalog_barang')->with('status', 'Data barang berhasil diperbarui.');
    }

    public function destroyTanaman(Tanaman $tanaman): RedirectResponse
    {
        $tanaman->detailTransaksi()->update(['id_tanaman' => null]);
        $tanaman->delete();

        return redirect()->route('katalog_barang')->with('status', 'Barang berhasil dihapus.');
    }

    public function stok(): View
    {
        $items = Tanaman::query()
            ->withSum([
                'detailTransaksi as terjual' => fn (Builder $query): Builder => $query->whereHas(
                    'transaksi',
                    fn (Builder $transactionQuery): Builder => $transactionQuery->where('jenis_aksi', 'Keluar'),
                ),
            ], 'jumlah')
            ->orderBy('nama_tanaman')
            ->get()
            ->map(fn (Tanaman $tanaman): array => [
                'name' => $tanaman->nama_tanaman,
                'category' => match ($tanaman->kelompok) {
                    'indoor' => 'Tanaman Indoor',
                    'outdoor' => 'Tanaman Outdoor',
                    default => 'Inventaris Pendukung',
                },
                'group' => $tanaman->kelompok,
                'stock' => $tanaman->stok_sekarang,
                'limit' => $tanaman->batas_stok,
                'sold' => (int) ($tanaman->terjual ?? 0),
                'status' => match (true) {
                    $tanaman->stok_sekarang === 0 => 'Habis',
                    $tanaman->stok_sekarang <= $tanaman->batas_stok => 'Hampir Habis',
                    default => 'Aman',
                },
            ])
            ->sortBy(fn ($item) => strtolower($item['name']))
            ->values();

        $totalStock = $items->sum('stock');
        $lowStockCount = $items->filter(fn ($item) => $item['stock'] <= $item['limit'] && $item['stock'] > 0)->count();
        $emptyStockCount = $items->filter(fn ($item) => $item['stock'] === 0)->count();
        $safeStockCount = $items->filter(fn ($item) => $item['stock'] > $item['limit'])->count();

        return view('stok', [
            'key' => 'stok',
            'items' => $items,
            'totalStock' => $totalStock,
            'lowStockCount' => $lowStockCount,
            'emptyStockCount' => $emptyStockCount,
            'safeStockCount' => $safeStockCount,
        ]);
    }

    public function pengaturan()
    {
        $user = auth()->user();

        return view('pengaturan', [
            'key' => 'pengaturan',
            'userName' => $user?->nama ?? 'Admin',
            'userEmail' => $user?->email ?? '-',
        ]);
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak cocok.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus mengandung huruf besar, huruf kecil, dan angka.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.different' => 'Kata sandi baru harus berbeda dari kata sandi saat ini.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui!');
    }
}
