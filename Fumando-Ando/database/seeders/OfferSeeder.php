<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Offer;
use App\Models\Category;
use Faker\Factory as Faker;

class OfferSeeder extends Seeder
{
    public function run()
    {
        /*$faker = Faker::create();
        
        for ($i = 0; $i < 10; $i++) {
            // Crear una oferta
            $offer = Offer::create([
                'discount' => $faker->numberBetween(5, 50),
                'boughtProdNeeded' => $faker->numberBetween(3, 10)
            ]);

            
        }*/
        $offer = new Offer();
        $offer->discount = 20; 
        $offer->boughtProdNeeded = 5; 
        $offer->save();

        $offer = new Offer();
        $offer->discount = 15; 
        $offer->boughtProdNeeded = 3; 
        $offer->save();
        
        $offer = new Offer();
        $offer->discount = 30; 
        $offer->boughtProdNeeded = 7; 
        $offer->save();

        $offer = new Offer();
        $offer->discount = 50; 
        $offer->boughtProdNeeded = 10; 
        $offer->save();
    }
}
