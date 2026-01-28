<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use App\Models\User; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        for ($i = 0; $i < 22; $i++) {
            $user = new User();
            $user->email = $faker->unique()->safeEmail;
            $user->address = $faker->address;
            $user->name = $faker->name;
            $user->phone = $faker->phoneNumber;
            $user->image = $faker->imageUrl(640, 480); // Adjust image dimensions
            $user->type = $faker->randomElement(['PrivateCustomer', 'Tobaccionist']);
            $user->email_verified_at = now();
            $user->password = $faker->password;
            $user->save();
        }

        $user = new User();
        $user->email = 'FumandoAndoAdmin@admin.com';
        $user->address = 'Calle Falsa 123';
        $user->name = 'Fumando Ando Admin';
        $user->phone = '34-1234567890';
        $user->image = $faker->imageUrl(640, 480); // Adjust image dimensions
        $user->type = 'Admin';
        $user->password = bcrypt('admin'); // Hashing the password
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'PrivateCustomer@customer.com';
        $user->address = 'Calle Falsa 123';
        $user->name = 'Roberto Fajardo';
        $user->phone = '34-1234567890';
        $user->image = $faker->imageUrl(640, 480); // Adjust image dimensions
        $user->type = 'PrivateCustomer';
        $user->password = bcrypt('customer'); // Hashing the password
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'Tobacconist@tobacconist.com';
        $user->address = 'Calle Falsa 123';
        $user->name = 'Ramón Valdez';
        $user->phone = '34-1234567890';
        $user->image = $faker->imageUrl(640, 480); // Adjust image dimensions
        $user->type = 'Tobaccionist';
        $user->password = bcrypt('tobacconist'); // Hashing the password
        $user->email_verified_at = now();
        $user->save();


        $user = new User();
        $user->email = 'lepiti@gmail.com';
        $user->address = 'Madrid City';
        $user->name = 'Pablo Piti';
        $user->phone = '256-652342332';
        $user->image = 'https://fotografias.larazon.es/clipping/cmsimages02/2019/08/22/2F8D8810-5220-49C2-8A8C-2D06229F8D49/98.jpg?crop=668,376,x0,y65&width=1900&height=1069&optimize=low&format=webply'; 
        $user->type = 'Tobaccionist';
        $user->password = bcrypt('lePitiFumon'); 
        $user->email_verified_at = now();
        $user->save();


        $user = new User();
        $user->email = 'jorjon@gmail.com';
        $user->address = 'Petrer City';
        $user->name = 'Jorge Huedo';
        $user->phone = '7-654348332';
        $user->image = 'https://static.wikia.nocookie.net/doblaje/images/2/2f/George-o-curioso-1-totem-60cm-10-mini-displays-D_NQ_NP_958891-MLB26734248127_012018-F.jpg/revision/latest?cb=20180809173353&path-prefix=es'; 
        $user->type = 'PrivateCustomer';
        $user->password = bcrypt('jorjonGuapo'); 
        $user->email_verified_at = now();
        $user->save();


        $user = new User();
        $user->email = 'josefju@gmail.com';
        $user->address = 'Sanvi City';
        $user->name = 'Josef ElPatron';
        $user->phone = '378-654942332';
        $user->image = 'https://publish-p47754-e237306.adobeaemcloud.com/adobe/dynamicmedia/deliver/dm-aid--d87c0847-5443-4641-9e08-7425288a549c/_330830945339.app.png?preferwebp=true&width=312'; 
        $user->type = 'PrivateCustomer';
        $user->password = bcrypt('josefElPatron'); 
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'jandrotet@gmail.com';
        $user->address = 'Alicante City';
        $user->name = 'Jandro Ferri';
        $user->phone = '86-654342312';
        $user->image = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRl941aTh6FOvUvl-Ag0aTgaCplnlhlrrCdmT2Za77bxw&s'; 
        $user->type = 'PrivateCustomer';
        $user->password = bcrypt('vivaEspania'); 
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'eliPetrero@gmail.com';
        $user->address = 'Petrer City';
        $user->name = 'Eliecer Rave';
        $user->phone = '376-654344332';
        $user->image = 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ-z0jrY8Qptg7lNhnJNvkoQMCaR0lpdZtJhaEHG-9_gg&s'; 
        $user->type = 'Tobaccionist';
        $user->password = bcrypt('tengoNOvia'); 
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'estherPer@gmail.com';
        $user->address = 'Sanju City';
        $user->name = 'Esther Pera';
        $user->phone = '591-654346332';
        $user->image = 'https://www.hola.com/imagenes/mascotas/20220811215146/mapaches-curiosidades-dn/1-124-915/mapaches-curiosidades-mascota-m.jpg?im=Resize=(680)'; 
        $user->type = 'Tobaccionist';
        $user->password = bcrypt('holQuetla'); 
        $user->email_verified_at = now();
        $user->save();

        $user = new User();
        $user->email = 'vivaMexico@gmail.com';
        $user->address = 'Mexico City';
        $user->name = 'La Yare';
        $user->phone = '52-654343332';
        $user->image = 'https://hips.hearstapps.com/elle-es/assets/16/48/1480410787-narcos-201-01595rc.jpeg'; 
        $user->type = 'PrivateCustomer';
        $user->password = bcrypt('vivaMexico'); 
        $user->email_verified_at = now();
        $user->save();
    }
}

