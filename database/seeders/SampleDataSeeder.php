<?php


namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Clients
        DB::table('clients')->insert([
            ['name' => 'Pedro', 'lastname' => 'Pérez', 'identification' => '1001'],
            ['name' => 'María', 'lastname' => 'Torres', 'identification' => '1002'],
            ['name' => 'Juan', 'lastname' => 'Gómez', 'identification' => '1003'],
        ]);


        // Products
        DB::table('products')->insert([
            ['name' => 'Televisor', 'reference' => '100-342', 'price' => 1500000],
            ['name' => 'Nevera', 'reference' => '100-343', 'price' => 3000000],
            ['name' => 'Microondas', 'reference' => '100-344', 'price' => 500000],
        ]);


        // Orders (example data)
        DB::table('orders')->insert([
            ['client_id' => 1, 'product_id' => 1, 'quantity' => 10, 'total' => 15000000],
            ['client_id' => 3, 'product_id' => 1, 'quantity' => 2, 'total' => 3000000],
            ['client_id' => 2, 'product_id' => 1, 'quantity' => 6, 'total' => 9000000],
            ['client_id' => 2, 'product_id' => 2, 'quantity' => 5, 'total' => 15000000],
            ['client_id' => 1, 'product_id' => 3, 'quantity' => 5, 'total' => 2500000],
        ]);
    }
}
