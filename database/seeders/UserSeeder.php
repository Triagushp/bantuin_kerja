<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role_users;


class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name'              => 'Admin DISPERINAKER Kabupaten Trenggalek',
            'kode_transaksi'    => 'admin',
            'telp'              => '08155183395',
            'email'             => 'admin@jobfair-trenggalekkab.id',
            'password'          =>  bcrypt('Tranggalek_2023'),
            'email_verified_at' => '2022-10-05 10:24:13'
        ]);

        Role_users::create([
            'user_id'   => 1,
            'role_id'   => 2
        ]);

    }
}
