<?php

namespace App\Http\Controllers;

use App\Exports\DailySalesExport;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel as BaseExcel;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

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
            ->whereHas('transaction', function ($transactionQuery) use ($selectedDate): void {
                $transactionQuery->whereDate('created_at', $selectedDate);
            })
            ->sum('qty');

        $topProduct = TransactionItem::query()
            ->select('nama_produk', DB::raw('SUM(qty) as total_qty'))
            ->whereHas('transaction', function ($transactionQuery) use ($selectedDate): void {
                $transactionQuery->whereDate('created_at', $selectedDate);
            })
            ->groupBy('nama_produk')
            ->orderByDesc('total_qty')
            ->first();

        $saleItemsQuery = TransactionItem::query()
            ->with(['transaction.user'])
            ->whereHas('transaction', function ($transactionQuery) use ($selectedDate): void {
                $transactionQuery->whereDate('created_at', $selectedDate);
            });

        if ($selectedProduct !== 'all' && $selectedProduct !== '') {
            $saleItemsQuery->where('nama_produk', $selectedProduct);
        }

        if ($search !== '') {
            $saleItemsQuery->where(function ($saleItemsSearchQuery) use ($search): void {
                $saleItemsSearchQuery->where('nama_produk', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhereHas('transaction', function ($transactionSearchQuery) use ($search): void {
                        $transactionSearchQuery->where('kode_transaksi', 'like', "%{$search}%")
                            ->orWhere('metode_pembayaran', 'like', "%{$search}%")
                            ->orWhere('kasir_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($cashierSearchQuery) use ($search): void {
                                $cashierSearchQuery->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        $saleItems = $saleItemsQuery->latest('id')->get();

        $productOptions = Product::query()
            ->orderBy('nama_produk')
            ->pluck('nama_produk')
            ->merge(
                TransactionItem::query()
                    ->whereHas('transaction', function ($transactionQuery) use ($selectedDate): void {
                        $transactionQuery->whereDate('created_at', $selectedDate);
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
     * Export daily sales items as a formatted Excel workbook.
     */
    public function export(Request $request): BinaryFileResponse
    {
        $selectedDate = $request->string('tanggal', now()->toDateString())->toString();
        $filename = "Laporan-Penjualan-{$selectedDate}.xlsx";

        return Excel::download(new DailySalesExport($selectedDate), $filename, BaseExcel::XLSX);
    }
}
