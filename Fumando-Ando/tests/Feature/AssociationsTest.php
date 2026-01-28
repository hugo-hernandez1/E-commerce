<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

use App\Models\Product;
use App\Models\CigaretteMachine;
use App\Models\PrivateCustomer;
use App\Models\Category;

class AssociationsTest extends TestCase
{
     /**
     * Checks the association Machine-User
     *
     * @return void
     */
    public function testAssociationMachineUser()
    {
        $customer = new PrivateCustomer();
        $customer->name = 'John Doe';
        $customer->email='Pruebae@gmail.com';
        $customer->address='Calle Falsa 123';
        $customer->phone=123456789;
        $customer->save();

        $machine = new CigaretteMachine();
        $machine->rentPrice=100;
        $machine->brand='Ciggy';
        $machine->address='Calle Falsa 123';
        $machine->PrivateCustomers()->associate($customer);
        $machine->save();

   

        $this->assertEquals($machine->privateCustomers->name, 'John Doe');

        $this->assertEquals($customer->machines[0]->address, 'Calle Falsa 123');
        

        $machine->delete();
        $customer->delete();
        
    }
    

    /**
     * Checks the association Product-Machine
     *
     * @return void
     * 
     * */
    public function testAssociationProductMachine()
    {
        $category = Category::all();

        $customer = new PrivateCustomer();
        $customer->name = 'John Doe';
        $customer->email='JohnDoeExample@gmail.com';
        $customer->address='Calle Falsa 123';
        $customer->phone=123456789;
        $customer->save();


        $machine = new CigaretteMachine();
        $machine->rentPrice=100;
        $machine->brand='Ciggy';
        $machine->address='Calle Falsa 123';
        $machine->PrivateCustomers()->associate($customer);
        $machine->save();

        $product1 = new Product();
        $product1->name = 'Winston Classic';
        $product1->tobbaconistsPrice=20;
        $product1->privateCustPrice=37;
        $product1->stock=100;
        $product1->image='https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/886-large_default.jpg';
        $product1->category_id=$category[0]->id;
        $product1->save();
        $product1->CigaretteMachines()->attach($machine->id);
        

        $product2 = new Product();
        $product2->name = 'Phillip Morris Red';
        $product2->tobbaconistsPrice=15;
        $product2->privateCustPrice=32.50;
        $product2->stock=100;
        $product2->image='https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/884-large_default.jpg';
        $product2->save();
        $product2->CigaretteMachines()->attach($machine->id);
        

        
        
        $this->assertEquals($machine->Products[0]->name, 'Winston Classic');
        $this->assertEquals($machine->Products[1]->name, 'Phillip Morris Red');
        $this->assertEquals($machine->privateCustomers->name, 'John Doe');
        $this->assertEquals($product1->cigaretteMachines[0]->brand, 'Ciggy');
        $this->assertEquals($product2->cigaretteMachines[0]->brand, 'Ciggy');

        
        $product1->CigaretteMachines()->detach($machine->id);
        $product2->CigaretteMachines()->detach($machine->id);
        $machine->delete();
        $product1->delete();
        $product2->delete();
        $customer->delete();
    }

}
