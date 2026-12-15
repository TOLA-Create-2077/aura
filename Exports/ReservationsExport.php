<?php

namespace App\Exports;

use App\Models\Reservation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReservationsExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithTitle
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        $query = Reservation::query();

        if ($this->month) {
            $query->whereMonth('date', $this->month);
        }

        if ($this->year) {
            $query->whereYear('date', $this->year);
        }

        return $query->latest()->get()->map(function ($res) {
            return [
                'name' => $res->name,
                'email' => $res->email,
                'phone' => $res->phone ?? 'N/A',
                'created_at' => $res->created_at ? $res->created_at->format('Y-m-d H:i:s') : '-',
                'date' => $res->date,
                'time' => $res->time,
                'party_size' => $res->party_size,
                'special_requests' => $res->special_requests ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Guest Name',
            'Email',
            'Phone',
            'Created At',
            'Date',
            'Time',
            'Party Size',
            'Special Requests',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->freezePane('A2');

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => '0D4F3B']
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Reservations';
    }
}