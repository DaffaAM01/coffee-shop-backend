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

class DetailTransaksiExport implements FromView, WithEvents
{
    protected $transaksi;

    public function __construct($id)
    {
        $this->transaksi = Transaksi::with([
            'detailTransaksi.barang'
        ])->findOrFail($id);
    }

    public function view(): View
    {
        return view('exports.detail_transaksi', [
    'transaksi' => $this->transaksi,
    'detail' => $this->transaksi->detailTransaksi
]);
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                /*
                |--------------------------------------------------------------------------
                | Judul
                |--------------------------------------------------------------------------
                */

                $sheet->mergeCells('A1:F1');
                $sheet->mergeCells('A2:F2');

                $sheet->getStyle('A1:E2')->applyFromArray([

                    'font'=>[
                        'bold'=>true,
                        'size'=>16
                    ],

                    'alignment'=>[
                        'horizontal'=>Alignment::HORIZONTAL_CENTER,
                        'vertical'=>Alignment::VERTICAL_CENTER
                    ]

                ]);

                /*
                |--------------------------------------------------------------------------
                | Header tabel barang
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A12:F12')->applyFromArray([

                    'font'=>[
                        'bold'=>true,
                        'color'=>[
                            'rgb'=>'FFFFFF'
                        ]
                    ],

                    'fill'=>[
                        'fillType'=>Fill::FILL_SOLID,
                        'startColor'=>[
                            'rgb'=>'D97706'
                        ]
                    ],

                    'alignment'=>[
                        'horizontal'=>Alignment::HORIZONTAL_CENTER
                    ]

                ]);

                /*
                |--------------------------------------------------------------------------
                | Border
                |--------------------------------------------------------------------------
                */

                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle("A13:F{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                |--------------------------------------------------------------------------
                | Bold informasi transaksi
                |--------------------------------------------------------------------------
                */

                foreach ([
                    'A4','A5','A6','A7','A8',
                    'D4','D5','D6','D7'
                ] as $cell){

                    $sheet->getStyle($cell)->getFont()->setBold(true);

                }

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle("C15:C{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("E15:E{$highestRow}")
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                /*
                |--------------------------------------------------------------------------
                | Alignment
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle("A14:E{$highestRow}")
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                $sheet->getStyle("A15:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("D15:D{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                /*
                |--------------------------------------------------------------------------
                | Freeze
                |--------------------------------------------------------------------------
                */

                $sheet->freezePane('A15');

                /*
                |--------------------------------------------------------------------------
                | Auto Size
                |--------------------------------------------------------------------------
                */

                foreach(range('A','E') as $column){

                    $sheet->getColumnDimension($column)
                        ->setAutoSize(true);

                }

                /*
                |--------------------------------------------------------------------------
                | Total
                |--------------------------------------------------------------------------
                */

                $detail = $this->transaksi->detailTransaksi;

                $totalRow = $highestRow;


                /*
                |--------------------------------------------------------------------------
                | Ringkasan
                |--------------------------------------------------------------------------
                */

                $ringkasan = $totalRow + 3;

                $sheet->mergeCells("A{$ringkasan}:B{$ringkasan}");

                $sheet->setCellValue("A{$ringkasan}","RINGKASAN");

                $sheet->getStyle("A{$ringkasan}:B{$ringkasan}")
                    ->applyFromArray([

                        'font'=>[
                            'bold'=>true,
                            'color'=>[
                                'rgb'=>'FFFFFF'
                            ]
                        ],

                        'fill'=>[
                            'fillType'=>Fill::FILL_SOLID,
                            'startColor'=>[
                                'rgb'=>'D97706'
                            ]
                        ],

                        'alignment'=>[
                            'horizontal'=>Alignment::HORIZONTAL_CENTER
                        ]

                    ]);

                $sheet->setCellValue("A".($ringkasan+1),"Jumlah Item");
                $sheet->setCellValue("B".($ringkasan+1),$detail->count());

                $sheet->setCellValue("A".($ringkasan+2),"Total Qty");
                $sheet->setCellValue("B".($ringkasan+2),$detail->sum('jumlah'));

                $sheet->setCellValue("A".($ringkasan+3),"Total Penjualan");
                $sheet->setCellValue("B".($ringkasan+3),$detail->sum('subtotal'));

                $sheet->setCellValue("A".($ringkasan+4),"Total Belanja");
                $sheet->setCellValue("B".($ringkasan+4),$detail->sum('total'));

                $sheet->getStyle("B".($ringkasan+3))
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("A{$ringkasan}:B".($ringkasan+3))
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);
                    $sheet->getStyle("B".($ringkasan+4))
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle("A{$ringkasan}:B".($ringkasan+4))
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

            }

        ];
    }
}
