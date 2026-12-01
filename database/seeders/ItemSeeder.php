<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Susu UHT',
            'description' => 'Susu segar siap minum',
            'price' => 12000,
            'stock' => 8,
            'available' => true,
        ]);

        Item::create([
            'name' => 'Beras 5kg',
            'description' => 'Beras berkualitas untuk kebutuhan harian',
            'price' => 65000,
            'stock' => 4,
            'available' => true,
        ]);

        Item::create([
            'name' => 'Minyak Goreng',
            'description' => 'Satu liter minyak goreng premium',
            'price' => 18000,
            'stock' => 0,
            'available' => false,
        ]);
    }
}
