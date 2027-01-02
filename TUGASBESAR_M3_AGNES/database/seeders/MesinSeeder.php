<?php

namespace Database\Seeders;

use App\Models\Mesin;
use Illuminate\Database\Seeder;

class MesinSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Mesin Cuci 1',
                'jenis' => 'Mesin Cuci',
                'merek' => 'LG',
                'kapasitas' => 10,
                'status' => 'Operasional',
            ],
            [
                'nama' => 'Mesin Cuci 2',
                'jenis' => 'Mesin Cuci',
                'merek' => 'Samsung',
                'kapasitas' => 12,
                'status' => 'Perawatan',
            ],
            [
                'nama' => 'Mesin Pengering 1',
                'jenis' => 'Mesin Pengering',
                'merek' => 'Electrolux',
                'kapasitas' => 10,
                'status' => 'Operasional',
            ],
        ];

        foreach ($data as $row) {
            Mesin::updateOrCreate(
                ['nama' => $row['nama']],
                $row
            );
        }
    }
}
