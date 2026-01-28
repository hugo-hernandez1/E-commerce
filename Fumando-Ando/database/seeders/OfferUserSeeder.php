<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Offer;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;


class OfferUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        $offerIds = Offer::pluck('id')->toArray();
        $userIds = User::pluck('id')->toArray();
        // Iterar para asociar ofertas con perfiles
        foreach ($offerIds as $offerId) {
            // Escoger un número aleatorio de perfiles asociados a cada oferta (entre 1 y 3)
            $numUsers = rand(1, 3);

            // Generar datos ficticios para cada perfil asociado
            for ($i = 0; $i < $numUsers; $i++) {
                $userId = $faker->randomElement($userIds);

                // Insertar registros en la tabla pivote offer_profile
                DB::table('offer_user')->insert([
                    'offer_id' => $offerId,
                    'user_id' => $userId,
                    // Otras columnas que desees agregar
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }   
    }
}



