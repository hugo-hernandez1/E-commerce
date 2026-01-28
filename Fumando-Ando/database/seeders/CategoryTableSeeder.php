<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define las categorías de estancos
        $categories = [
            'Unclassified',
            'Cigarettes',
            'Cigars',
            'Tobacco Snuff',
            'Electronic Cigarettes',
            'Smoking Accessories',
            // Puedes agregar más categorías según sea necesario
        ];

        // Itera sobre las categorías y crea registros en la base de datos
        foreach ($categories as $category) {
            $cat = new Category();
            $cat->name = $category;
            $cat->save();
        }
    }
}
