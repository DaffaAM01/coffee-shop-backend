<?php

namespace App\Exports;

use App\Models\Barang;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class BarangExport implements FromView, WithEvents
{
    private $search;
    private $barang;

    public function __construct($search = null)
    {
        $this->search = $search;
    }

    public function view(): View
    {
        $query = Barang::query();

        if (!empty($this->search)) {

            $query->where(function ($q) {

                $q->where('nama', 'like', "%{$this->search}%")
                    ->orWhere('kategori', 'like', "%{$this->search}%")
                    ->orWhere('deskripsi', 'like', "%{$this->search}%")
                    ->orWhere('harga_beli', 'like', "%{$this->search}%")
                    ->orWhere('harga_jual', 'like', "%{$this->search}%")
                    ->orWhere('stok', 'like', "%{$this->search}%");

            });

        }

        $this->barang = $query
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('exports.barang', [
            'barang'           => $this->barang,
            'totalStok'        => $this->barang->sum('stok'),
            'totalHargaBeli'   => $this->barang->sum('harga_beli'),
            'totalHargaJual'   => $this->barang->sum('harga_jual'),
        ]);
    }

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $barang = $this->barang;

                            /*
                |--------------------------------------------------------------------------
                | Judul
                |--------------------------------------------------------------------------
                */

                $sheet->mergeCells('A1:G1');
                $sheet->mergeCells('A2:G2');

                $sheet->getStyle('A1:G1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 18,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A2:G2')->applyFromArray([
                    'font' => [
                        'size' => 11,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | Header Tabel
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle('A4:G4')->applyFromArray([

                    'font' => [
                        'bold' => true,
                        'color' => [
                            'rgb' => 'FFFFFF',
                        ],
                    ],

                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => 'D97706',
                        ],
                    ],

                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],

                ]);

                $highestRow = $sheet->getHighestRow();

                /*
                |--------------------------------------------------------------------------
                | Border
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle("A4:G{$highestRow}")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                |--------------------------------------------------------------------------
                | Alignment
                |--------------------------------------------------------------------------
                */

                $sheet->getStyle("A5:A{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("C5:C{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("F5:F{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle("D5:E{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                /*
                |--------------------------------------------------------------------------
                | Tinggi Baris
                |--------------------------------------------------------------------------
                */

                $sheet->getRowDimension(1)->setRowHeight(30);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension(4)->setRowHeight(24);

                /*
                |--------------------------------------------------------------------------
                | Freeze Header
                |--------------------------------------------------------------------------
                */

                $sheet->freezePane('A5');

                /*
                |--------------------------------------------------------------------------
                | Auto Filter
                |--------------------------------------------------------------------------
                */

                $sheet->setAutoFilter("A4:G4");

                /*
                |--------------------------------------------------------------------------
                | Auto Size
                |--------------------------------------------------------------------------
                */

                foreach (range('A', 'G') as $column) {
                    $sheet->getColumnDimension($column)->setAutoSize(true);
                }
                                /*
                |--------------------------------------------------------------------------
                | Ringkasan
                |--------------------------------------------------------------------------
                */

                $ringkasanRow = $highestRow + 3;

                // Judul Ringkasan
                $sheet->mergeCells("A{$ringkasanRow}:B{$ringkasanRow}");
                $sheet->setCellValue("A{$ringkasanRow}", "RINGKASAN");

                $sheet->getStyle("A{$ringkasanRow}:B{$ringkasanRow}")
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                            'color' => [
                                'rgb' => 'FFFFFF',
                            ],
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'D97706',
                            ],
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);

                // Isi Ringkasan
                $sheet->setCellValue("A".($ringkasanRow+1), "Total Barang");
                $sheet->setCellValue("B".($ringkasanRow+1), $this->barang->count());

                $sheet->setCellValue("A".($ringkasanRow+2), "Total Stok");
                $sheet->setCellValue("B".($ringkasanRow+2), $this->barang->sum('stok'));

                $sheet->setCellValue("A".($ringkasanRow+3), "Total Harga Beli");
                $sheet->setCellValue("B".($ringkasanRow+3), $this->barang->sum('harga_beli'));

                $sheet->setCellValue("A".($ringkasanRow+4), "Total Harga Jual");
                $sheet->setCellValue("B".($ringkasanRow+4), $this->barang->sum('harga_jual'));

                // Border Ringkasan
                $sheet->getStyle("A{$ringkasanRow}:B".($ringkasanRow+4))
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // Header Ringkasan rata tengah
                $sheet->getStyle("A{$ringkasanRow}:B{$ringkasanRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Label rata kiri
                $sheet->getStyle("A".($ringkasanRow+1).":A".($ringkasanRow+4))
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Nilai rata kanan
                $sheet->getStyle("B".($ringkasanRow+1).":B".($ringkasanRow+4))
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Format Rupiah
                $sheet->getStyle("B".($ringkasanRow+3).":B".($ringkasanRow+4))
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

            }

        ];

    }

}
