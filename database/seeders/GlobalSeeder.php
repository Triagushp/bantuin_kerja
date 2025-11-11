<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sekolah;
use App\Models\ProfilModel;


class GlobalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sekolah = array('SD', 'SMP', 'SMA', 'SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3');
        for ($i = 0; $i < count($sekolah); $i++) {
            Sekolah::create([
                'nama'  => $sekolah[$i]
            ]);
        }

        ProfilModel::create([
            'nama_dinas'    => 'DISPERINAKER Kab. Trenggalek',
            'logo'          => 'logo.png',
            'poster'        => NULL,
            'video'         => NULL,
            'alamat'        => 'Jl. Kapiten Pattimura, Jonogaran, Ngantru, Kec. Trenggalek, Kabupaten Trenggalek, Jawa Timur 66311',
            'email'         => 'admin@jobfair-trenggalekkab.id',
            'wa'            => '08155183395',
            'telp'          => '(0354)'
        ]);
    }
}
