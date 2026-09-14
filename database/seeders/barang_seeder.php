<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class barang_seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Barang::create(['nama_barang' => 'barang A', 'stok' => 10, 'harga' => 10000]);
        Barang::create(['nama_barang' => 'barang B', 'stok' => 20, 'harga' => 15000]);
        Barang::create(['nama_barang' => 'barang C', 'stok' => 30, 'harga' => 20000]);
    }
}
