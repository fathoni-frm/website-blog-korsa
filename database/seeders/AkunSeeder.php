<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $user = [
            'name' => 'editor',
            'email' => 'editor@example.com',
            'password' => bcrypt('1234')
        ];

        User::create($user);
        // foreach ($user as $value){
        // }
    }
}
