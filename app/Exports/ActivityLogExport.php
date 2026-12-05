<?php

namespace App\Exports;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class ActivityLogExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    ShouldAutoSize,
    WithColumnFormatting
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query(): Builder
    {
        return $this->query->latest();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Pengguna',
            'Email',
            'Jenis Aktivitas',
            'Deskripsi',
            'IP Address',
            'Waktu Aktivitas',
        ];
    }

    public function map($log): array
    {
        return [
            $log->id,
            $log->actor_name,
            $log->actor_email ?? '-',
            $log->action,
            $log->description,
            $log->ip_address ?? '-',
            $log->created_at
                ? $log->created_at->format('d-m-Y H:i:s')
                : '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER,
        ];
    }
}
