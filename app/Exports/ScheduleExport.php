<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use carbon\carbon;

class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    private $key =0;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Schedule::all();

    }
    public function headings(): array
    {
        return ['no', 'Nama Bioskop', 'Judul Film','jadwal tayang','harga'];
    }
    public function map($Schedule): array
    {
       return [
            ++$this->key,
            $Schedule->cinema->name,
            $Schedule->movie->title,
            implode(', ', $Schedule->hours ?? []) ?: '-',
            'Rp ' . number_format($Schedule->price,0,'.','.'),
        ];
    }
}
