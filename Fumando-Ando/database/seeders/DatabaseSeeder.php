<?php

namespace Database\Seeders;
use App\Models\CigaretteMachine;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call( CategoryTableSeeder ::class );
        $this->call( UserSeeder ::class );
        
        
        $this->call( MachinesModelsSeeder ::class);
        $this->call( ProductsTableSeeder ::class);
        $this->call( CigarretteMachineSeeder ::class );
	
	    $this->call( OfferSeeder ::class );
        $this->call( OfferUserSeeder ::class );
        
        $this->call( CigarretteMachineSeeder ::class );
 
        $this->call( OrdersTableSeeder ::class ); 
        $this->call( OrderLinesTableSeeder ::class );
    }
}
