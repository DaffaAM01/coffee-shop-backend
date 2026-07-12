<?php

namespace App\Exports;

use App\Models\Transaksi;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TransaksiExport implements FromView, WithEvents
{
    protected $transaksi;

    public function __construct($search = null)
    {
        $query = Transaksi::query();

        if ($search) {

            $query->where(function ($q) use ($search) {

                $q->where('kode_transaksi', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%");

            });

        }

        $this->transaksi = $query
            ->latest()
            ->get();
    }

    public function view(): View
    {
        return view('exports.transaksi', [

            'transaksi' => $this->transaksi,

        ]);
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                /*
                ==================================================
                Judul
                ==================================================
                */

                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');

                $sheet->getStyle('A1:I2')->applyFromArray([

                    'font' => [

                        'bold' => true,

                        'size' => 16,

                    ],

                    'alignment' => [

                        'horizontal' => Alignment::HORIZONTAL_CENTER,

                        'vertical' => Alignment::VERTICAL_CENTER,

                    ]

                ]);

                /*
                ==================================================
                Header Tabel
                ==================================================
                */

                $sheet->getStyle('A4:I4')->applyFromArray([

                    'font' => [

                        'bold' => true,

                        'color' => [
                            'rgb' => 'FFFFFF'
                        ]

                    ],

                    'fill' => [

                        'fillType' => Fill::FILL_SOLID,

                        'startColor' => [
                            'rgb' => 'D97706'
                        ]

                    ],

                    'alignment' => [

                        'horizontal' => Alignment::HORIZONTAL_CENTER,

                        'vertical' => Alignment::VERTICAL_CENTER,

                    ]

                ]);

                /*
                ==================================================
                Border
                ==================================================
                */

                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A4:I{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                ==================================================
                Alignment
                ==================================================
                */

                $sheet->getStyle("A5:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("D5:H{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("I5:I{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                /*
                ==================================================
                Format Rupiah
                ==================================================
                */

                $sheet->getStyle("I5:I{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                /*
                ==================================================
                Tinggi Baris
                ==================================================
                */

                $sheet->getRowDimension(1)->setRowHeight(28);
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getRowDimension(4)->setRowHeight(24);

                /*
                ==================================================
                Freeze Header
                ==================================================
                */

                $sheet->freezePane('A5');

                /*
                ==================================================
                Filter
                ==================================================
                */

                $sheet->setAutoFilter('A4:I4');

                /*
                ==================================================
                Auto Size
                ==================================================
                */

                foreach (range('A', 'I') as $column) {

                    $sheet->getColumnDimension($column)
                        ->setAutoSize(true);

                }

                /*
                ==================================================
                Ringkasan
                ==================================================
                */

                $ringkasanRow = $highestRow + 3;

                $sheet->mergeCells("A{$ringkasanRow}:B{$ringkasanRow}");

                $sheet->setCellValue("A{$ringkasanRow}", "RINGKASAN");

                $sheet->getStyle("A{$ringkasanRow}:B{$ringkasanRow}")
                    ->applyFromArray([

                        'font' => [

                            'bold' => true,

                            'color' => [
                                'rgb' => 'FFFFFF'
                            ]

                        ],

                        'fill' => [

                            'fillType' => Fill::FILL_SOLID,

                            'startColor' => [
                                'rgb' => 'D97706'
                            ]

                        ],

                        'alignment' => [

                            'horizontal' => Alignment::HORIZONTAL_CENTER

                        ]

                    ]);

                /*
                ==================================================
                Isi Ringkasan
                ==================================================
                */

                $sheet->setCellValue("A".($ringkasanRow+1), "Total Transaksi");
                $sheet->setCellValue("B".($ringkasanRow+1), $this->transaksi->count());

                $sheet->setCellValue("A".($ringkasanRow+2), "Total Pendapatan");
                $sheet->setCellValue("B".($ringkasanRow+2), $this->transaksi->sum('total'));

                $sheet->setCellValue("A".($ringkasanRow+3), "Transaksi Online");
                $sheet->setCellValue("B".($ringkasanRow+3),
                    $this->transaksi->where('tipe_transaksi','Online')->count()
                );

                $sheet->setCellValue("A".($ringkasanRow+4), "Transaksi Offline");
                $sheet->setCellValue("B".($ringkasanRow+4),
                    $this->transaksi->where('tipe_transaksi','Offline')->count()
                );

                $sheet->setCellValue("A".($ringkasanRow+5), "Status Lunas");
                $sheet->setCellValue("B".($ringkasanRow+5),
                    $this->transaksi->where('status_pembayaran','Lunas')->count()
                );

                $sheet->setCellValue("A".($ringkasanRow+6), "Belum Bayar");
                $sheet->setCellValue("B".($ringkasanRow+6),
                    $this->transaksi->where('status_pembayaran','Belum Bayar')->count()
                );

                /*
                ==================================================
                Border Ringkasan
                ==================================================
                */

                $sheet->getStyle("A{$ringkasanRow}:B".($ringkasanRow+6))
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                ==================================================
                Format Rupiah Ringkasan
                ==================================================
                */

                $sheet->getStyle("B".($ringkasanRow+2))
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

            }

        ];
    }
}
