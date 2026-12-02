<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the daily sales recap report.
     */
    public function index(Request $request): View
    {
        $selectedDate = $request->string('tanggal', now()->toDateString())->toString();
        try {
            $parsedDate = Carbon::parse($selectedDate);
        } catch (\Throwable) {
            $parsedDate = now();
            $selectedDate = $parsedDate->toDateString();
        }

        $selectedProduct = $request->string('produk', 'all')->toString();
        $search = trim($request->string('search', '')->toString());

        $totalOmzet = (float) Transaction::query()
            ->whereDate('created_at', $selectedDate)
            ->sum('total');

        $yesterdayOmzet = (float) Transaction::query()
            ->whereDate('created_at', $parsedDate->copy()->subDay()->toDateString())
            ->sum('total');

        $omzetGrowth = $yesterdayOmzet > 0
            ? round((($totalOmzet - $yesterdayOmzet) / $yesterdayOmzet) * 100)
            : ($totalOmzet > 0 ? 100 : 0);

        $totalTransaksi = Transaction::query()
            ->whereDate('created_at', $selectedDate)
            ->count();

        $totalItemTerjual = (int) TransactionItem::query()
            ->whereHas('transaction', function ($query) use ($selectedDate): void {
                $query->whereDate('created_at', $selectedDate);
            })
            ->sum('qty');

        $topProduct = TransactionItem::query()
            ->select('nama_produk', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('transaction', function ($query) use ($selectedDate): void {
                $query->whereDate('created_at', $selectedDate);
            })
            ->groupBy('nama_produk')
            ->orderByDesc('total_qty')
            ->first();

        $itemsQuery = TransactionItem::query()
            ->with('transaction')
            ->whereHas('transaction', function ($query) use ($selectedDate): void {
                $query->whereDate('created_at', $selectedDate);
            });

        if ($selectedProduct !== 'all' && $selectedProduct !== '') {
            $itemsQuery->where('nama_produk', $selectedProduct);
        }

        if ($search !== '') {
            $itemsQuery->where(function ($query) use ($search): void {
                $query->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('transaction', function ($trxQuery) use ($search): void {
                        $trxQuery->where('kode_transaksi', 'like', "%{$search}%")
                            ->orWhere('metode_pembayaran', 'like', "%{$search}%");
                    });
            });
        }

        $saleItems = $itemsQuery->latest('id')->get();

        $productOptions = Product::query()
            ->orderBy('nama_produk')
            ->pluck('nama_produk')
            ->merge(
                TransactionItem::query()
                    ->whereHas('transaction', function ($query) use ($selectedDate): void {
                        $query->whereDate('created_at', $selectedDate);
                    })
                    ->pluck('nama_produk')
            )
            ->unique()
            ->sort()
            ->values();

        return view('reports.index', [
            'selectedDate' => $selectedDate,
            'parsedDate' => $parsedDate,
            'selectedProduct' => $selectedProduct,
            'search' => $search,
            'totalOmzet' => $totalOmzet,
            'omzetGrowth' => $omzetGrowth,
            'totalTransaksi' => $totalTransaksi,
            'totalItemTerjual' => $totalItemTerjual,
            'topProduct' => $topProduct,
            'saleItems' => $saleItems,
            'productOptions' => $productOptions,
            'settings' => Setting::allMapped(),
        ]);
    }

    /**
     * Export daily sales items as CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $selectedDate = $request->string('tanggal', now()->toDateString())->toString();
        $filename = "Laporan-Penjualan-{$selectedDate}.csv";

        $items = TransactionItem::query()
            ->with('transaction')
            ->whereHas('transaction', function ($query) use ($selectedDate): void {
                $query->whereDate('created_at', $selectedDate);
            })
            ->latest('id')
            ->get();

        return response()->streamDownload(function () use ($items): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Kode Transaksi', 'Waktu', 'Nama Produk', 'Kategori', 'Harga', 'Qty', 'Subtotal', 'Pembayaran', 'Pelanggan']);

            foreach ($items as $index => $item) {
                fputcsv($handle, [
                    $index + 1,
                    $item->transaction?->kode_transaksi ?? '-',
                    $item->transaction?->created_at?->format('H:i') ?? '-',
                    $item->nama_produk,
                    $item->kategori,
                    (int) $item->harga,
                    $item->qty,
                    (int) $item->subtotal,
                    $item->transaction?->metode_pembayaran ?? 'Cash',
                    $item->transaction?->kategori_pelanggan ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
