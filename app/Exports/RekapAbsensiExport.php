<?php

namespace App\Exports;

use App\Models\Agenda;
use App\Models\User;
use App\Models\Absensi;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RekapAbsensiExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate   = $endDate;
    }

    public function headings(): array
    {
        $agendas = Agenda::whereBetween('tanggal', [$this->startDate, $this->endDate])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $headings = ['User'];
        foreach ($agendas as $agenda) {
            $headings[] = $agenda->title . "\n" .
                Carbon::parse($agenda->tanggal)->format('d M Y') . "\n" .
                $agenda->waktu_mulai . ' - ' . $agenda->waktu_selesai;
        }
        return $headings;
    }

    public function array(): array
    {
        $agendas = Agenda::whereBetween('tanggal', [$this->startDate, $this->endDate])
            ->orderBy('tanggal', 'asc')
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        $users = User::orderBy('name', 'asc')->get();
        $data = [];

        foreach ($users as $user) {
            $row = [$user->name];

            foreach ($agendas as $agenda) {
                $absensi = Absensi::where('user_id', $user->id)
                    ->where('agenda_id', $agenda->id)
                    ->first();

                if ($absensi) {
                    switch ($absensi->keterangan) {
                        case 'hadir':
                            $row[] = 'H';
                            break;
                        case 'tidak hadir':
                            $row[] = 'A';
                            break;
                        case 'izin':
                        case 'sakit':
                            $row[] = 'I';
                            break;
                        case 'izin-need-approval':
                        case 'sakit-need-approval':
                            $row[] = 'PS';
                            break;
                        case 'N/A':
                        default:
                            $row[] = 'Belum Absen';
                            break;
                    }
                } else {
                    $row[] = 'N/A';
                }
            }

            $data[] = $row;
        }

        return $data;
    }

    // Styling
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // baris header
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical'   => 'center',
                    'wrapText'   => true,
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Auto size untuk semua kolom
                foreach (range('A', $sheet->getHighestColumn()) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Border
                $sheet->getStyle(
                    'A1:' . $sheet->getHighestColumn() . $sheet->getHighestRow()
                )->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical'   => 'center',
                        'wrapText'   => true,
                    ],
                ]);

                // Loop isi data untuk kasih warna
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                for ($row = 2; $row <= $highestRow; $row++) {
                    for ($col = 'B'; $col <= $highestColumn; $col++) {
                        $cell = $sheet->getCell($col . $row);
                        $value = $cell->getValue();

                        switch ($value) {
                            case 'H':
                                $color = 'C6EFCE'; // hijau muda
                                break;
                            case 'A':
                                $color = 'FFC7CE'; // merah muda
                                break;
                            case 'I':
                                $color = 'FFEB9C'; // kuning
                                break;
                            case 'PS':
                                $color = 'BDD7EE'; // biru muda
                                break;
                            case 'N/A':
                            default:
                                $color = 'E7E6E6'; // abu-abu
                                break;
                        }

                        $sheet->getStyle($col . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB($color);
                    }
                }
            },
        ];
    }
}
