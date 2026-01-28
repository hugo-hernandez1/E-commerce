<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CigaretteMachine;
use App\Models\User;
use App\Models\MachinesModels;
use App\Models\Product;
use Faker\Factory as Faker;

class CigarretteMachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $faker = Faker::create();

        $profiles = User::inRandomOrder()->take(10)->get(); // Obtener 10 usuarios al azar
        foreach ($profiles as $user) {
            $machine = new CigaretteMachine();
            $machineModel = MachinesModels::inRandomOrder()->first(); // Obtener un modelo de máquina aleatorio

            
            $machine->machines_model()->associate($machineModel->id);

            $machine->user()->associate($user->id);
            $machine->save();

            $maxCapacity = $machineModel->max_capacity_prods;
            for ($i = 0; $i < $maxCapacity; $i++) {
                $product = Product::inRandomOrder()->first(); // Obtener un producto aleatorio
                $machine->products()->attach($product->id);
            }
            
            $machine->save();
            
        }


    }

}
