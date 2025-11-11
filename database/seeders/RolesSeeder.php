<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = new Role;
        $user->name = "user";
        $user->save();
        $user1 = new Role;
        $user1->name = "admin";
        $user1->save();
        $user2 = new Role;
        $user2->name = "perusahaan";
        $user2->save();
        $user3 = new Role;
        $user3->name = "superadmin";
        $user3->save();
    }
}
