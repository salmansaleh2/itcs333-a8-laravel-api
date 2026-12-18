<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 100],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 250],
            ['name' => 'Pencil', 'price' => 0.75, 'stock' => 300],
            ['name' => 'Eraser', 'price' => 0.50, 'stock' => 150],
            ['name' => 'Ruler', 'price' => 1.00, 'stock' => 80],
            ['name' => 'Stapler', 'price' => 6.90, 'stock' => 40],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}