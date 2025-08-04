<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $blackout = DB::table('categories')->where('name', 'Blackout')->first();
        $duo = DB::table('categories')->where('name', 'Duo')->first();

        DB::table('products')->insert([
            [
                'name' => 'Persiana Blackout Beige',
                'description' => 'Bloqueo total de luz. Ideal para recámaras.',
                'image' => 'blackout1.jpg',
                'precio_m2' => 199,
                'category_id' => $blackout->id,
            ],
            [
                'name' => 'Persiana Dúo Gris',
                'description' => 'Transparencia y privacidad combinadas.',
                'image' => 'duo1.jpg',
                'precio_m2' => 179,
                'category_id' => $duo->id,
            ],
        ]);
    }
}
