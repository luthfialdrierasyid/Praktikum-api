<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class KaprodiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('prodis')->insert([
            'fakultas_id' => '1',
            'nama_prodi' => 'Teknik Informatika',
            'nama_kaprodi' => 'Safni Marwah, S.T., M.Sc',
        ]);
    }
}
