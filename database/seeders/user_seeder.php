<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class user_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        User::create([
            'name' => 'Arya Riza Pratama',
            'email' => 'riz@gmail.com',
            'password' => bcrypt('password'),
            'alamat' => 'Graha',
            'telefon' => '0858',
        ]);
    }
}
