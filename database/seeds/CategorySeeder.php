<?php

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Elektronik & Gadget'],
            ['name' => 'Pakaian Pria'],
            ['name' => 'Aksesoris'],
            ['name' => 'Perlengkapan Rumah'],
        ];

        foreach ($categories as $cat) {
            \App\Category::firstOrCreate($cat);
        }
    }
}
