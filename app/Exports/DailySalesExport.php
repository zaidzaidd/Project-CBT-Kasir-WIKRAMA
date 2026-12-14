<?php

namespace App\Exports;

use App\Models\TransactionItem;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DailySalesExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithColumnFormatting
{
    public function __construct(private string $selectedDate)
    {
    }

    public function collection(): Collection
    {
        return TransactionItem::query()
            ->with(['transaction.user'])
            ->whereHas('transaction', function ($transactionQuery): void {
                $transactionQuery->whereDate('created_at', $this->selectedDate);
            })
            ->latest('id')
            ->get()
            ->map(static function (TransactionItem $saleItem, int $index): array {
                return [
                    $index + 1,
                    $saleItem->transaction?->kasir_name ?? $saleItem->transaction?->user?->name ?? '-',
                    $saleItem->transaction?->created_at?->format('H:i') ?? '-',
                    $saleItem->nama_produk,
                    $saleItem->kategori,
                    (float) $saleItem->harga,
                    (int) $saleItem->qty,
                    (float) $saleItem->subtotal,
                    $saleItem->transaction?->metode_pembayaran ?? 'Cash',
                    $saleItem->transaction?->kategori_pelanggan ?? '-',
                    $saleItem->transaction?->kode_transaksi ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'No',
            'Kasir',
            'Waktu',
            'Nama Produk',
            'Kategori',
            'Harga',
            'Qty',
            'Subtotal',
            'Pembayaran',
            'Pelanggan',
            'Kode Transaksi',
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        $lastRow = $sheet->getHighestRow();
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:K{$lastRow}");
        $sheet->getRowDimension(1)->setRowHeight(24);

        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9E1F2'],
                ],
                'alignment' => ['horizontal' => 'left', 'vertical' => 'center'],
            ],
            "A1:K{$lastRow}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '808080'],
                    ],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 22,
            'C' => 12,
            'D' => 28,
            'E' => 18,
            'F' => 16,
            'G' => 8,
            'H' => 16,
            'I' => 16,
            'J' => 22,
            'K' => 24,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '"Rp" #,##0',
            'H' => '"Rp" #,##0',
        ];
    }
}
