<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use App\Models\Product;
use App\Models\CigaretteMachine;
use App\Models\PrivateCustomer;
use App\Models\Category;

class DataTest extends TestCase
{
    /**
     * Checks the number and names of the machines
     *
     * @return void
     */
    public function testMachineData()
    {
        $count = CigaretteMachine::all()->count();
        $this->assertEquals($count, 10);
        $this->assertDatabaseHas('cigarette_machines', ['address' => 'Calle de los gnomos 37']);
        $this->assertDatabaseHas('cigarette_machines', ['address' => 'Calle Peru 44']);
    }


    /**
     * Checks the number and names of the customers
     *
     * @return void
     */
    public function testCustomersData()
    {
        $count = PrivateCustomer::all()->count();
        $this->assertEquals(50, $count);
        $this->assertDatabaseHas('private_customers', ['email' => 'niclasmorxilo@example.com']);
        $this->assertDatabaseHas('private_customers', ['email' => 'adrijud3@example.com']);
        $this->assertDatabaseHas('private_customers', ['email' => 'pidocruzado@example.com']);
        $this->assertDatabaseHas('private_customers', ['email' => 'criscortagrin@example.com']);
        $this->assertDatabaseHas('private_customers', ['email' => 'mauripolaco@example.com']);
        
    }

    /**
     * Checks the number and data of the products
     *
     * @return void
     */
    public function testProductsData()
    {
        $count = Product::all()->count();
        $this->assertEquals($count, 103);
        $this->assertDatabaseHas('products', ['name' => 'Cajetilla Camel']);
        $this->assertDatabaseHas('products', ['name' => 'Cajetilla Fortuna 22']);

    }

    /**
     * Checks the teams associated to the sponsors
     *
     * @return void
     */
    public function testMachinesPerUser()
    {
        $machines = CigaretteMachine::where('private_customers_id', 1)->get();
        $count = $machines->count();
        $this->assertEquals($count,3);
        foreach ($machines as $machine) {
            $this->assertEquals($machine->privateCustomers->name, 'Niclas Morxilo');
        }
    }
}
