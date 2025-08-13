<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Siswa;
use Carbon\Carbon;

class SiswaImport implements ToCollection, WithHeadingRow
{
    public $duplicateNisn = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Jika NISN sudah ada
            if (Siswa::where('nisn', $row['nisn'])->exists()) {
                $this->duplicateNisn[] = $row['nisn']; // Simpan NISN duplikat
                continue;
            }

            Siswa::create([
                'nisn'           => $row['nisn'],
                'nama'           => $row['nama'],
                'jenis_kelamin'  => $row['jenis_kelamin'],
                'tanggal_lahir'  => is_numeric($row['tanggal_lahir'])
                    ? Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row['tanggal_lahir']))
                    : Carbon::parse($row['tanggal_lahir']),
                'alamat'         => $row['alamat'],
                'jenjang'        => $row['jenjang'],
                'kelas_id'       => $row['kelas_id'],
            ]);
        }
    }
}
