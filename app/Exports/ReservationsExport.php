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
    protected $status;

    public function __construct($month = null, $year = null, $status = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->status = $status;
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

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->latest()->get()->map(function ($res) {
            return [
                'reference' => $res->reference ?? 'N/A',
                'name' => $res->name,
                'email' => $res->email,
                'phone' => $res->phone ?? 'N/A',
                'date' => $res->date,
                'time' => $res->time,
                'party_size' => $res->party_size,
                'status' => ucfirst($res->status ?? 'pending'),
                'special_requests' => $res->special_requests ?? '-',
                'created_at' => $res->created_at ? $res->created_at->format('Y-m-d H:i:s') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Reference',
            'Guest Name',
            'Email',
            'Phone',
            'Date',
            'Time',
            'Party Size',
            'Status',
            'Special Requests',
            'Created At',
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