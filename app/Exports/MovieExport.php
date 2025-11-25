<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // mengambil semua data movie dari database menggunakan model Movie
        return Movie::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Film',
            'Durasi',
            'Genre',
            'Sutradara',
            'Usia Minimal',
            'Poster',
            'Sinopsis',
        ];
    }
    public function map($movie): array
    {
        return [
          ++$this->key,
           $movie->title,       
           // format 1 jam 30 menit,data asal :1:00:00
           // parse() : mengubah string menjadi format waktu
           // // format() : mengubah format waktu menjadi format yang diinginkan
              Carbon::parse($movie->duration)->format("H") . ' jam ' . Carbon::parse
              ($movie->duration)->format("i") . ' menit',
              $movie->genre,
                $movie->director,
                // usia minimum diambil dari database, ditambah kata tahun
                $movie->age_rating . "+",
                // asset() : mengambil data dari folder public
                asset('storage/') . $movie->poster,
                $movie->description

        ];
    }
}
