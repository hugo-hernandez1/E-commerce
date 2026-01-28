<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\User;

class OrdersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*
        name	varchar(255)	
        email	varchar(255)	
        address	varchar(255)	
        phone	varchar(255)	
        repeat	tinyint(1)
        */

        $this->seedPrivateCustomerDefault();
        $this->seedTobbaconistDefault();
        $this->seedPrivateCust2();
        $this->seedTobbaconist2();
        $this->seedPrivateCust3();
        $this->seedTobbaconist3();
    }

    private function seedPrivateCustomerDefault() {
        $user1 = User::getUserByEmail("PrivateCustomer@customer.com");

        $order = new Order();
        $order->name = $user1->name;
        $order->email = $user1->email;
        $order->address = $user1->address;
        $order->phone = $user1->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'FAST';
        $order->delivered_on = '2024-03-24';
        $order->expected_delivery_date = '2024-03-24';
        $order->repeat = 'MONTHLY';
        $order->price = 442.60; 
        $order->created_at = '2024-03-22';
        $order->save();

        $order = new Order();
        $order->name = $user1->name;
        $order->email = $user1->email;
        $order->address = $user1->address;
        $order->phone = $user1->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = '2024-04-11';
        $order->expected_delivery_date = '2024-04-11';
        $order->price = 101.40; 
        $order->repeat = 'WEEKLY';
        $order->created_at = '2024-04-10';
        $order->save();

        $order = new Order();
        $order->name = $user1->name;
        $order->email = $user1->email;
        $order->address = $user1->address;
        $order->phone = $user1->phone;
        $order->delivery_option = 'NORMAL';
        $order->status = 'PENDING';
        $order->expected_delivery_date = today()->addDays(3);
        $order->delivered_on = null;

        $order->price = 71.25;

        $order->repeat = 'DAILY';
        $order->save();


        $order = new Order();
        $order->name = $user1->name;
        $order->email = $user1->email;
        $order->address = $user1->address;
        $order->phone = $user1->phone;
        $order->delivery_option = 'NORMAL';
        $order->status = 'PENDING';
        $order->expected_delivery_date = today()->addDays(15);
        $order->delivered_on = null;

        $order->price = 67.20;

        $order->repeat = 'no';
        $order->save();
    }

    private function seedTobbaconistDefault() {
        $user2 = User::getUserByEmail("Tobacconist@tobacconist.com");

        $order = new Order();
        $order->name = $user2->name;
        $order->email = $user2->email;
        $order->address = $user2->address;
        $order->phone = $user2->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'FAST';
        $order->delivered_on = '2024-03-24';
        $order->expected_delivery_date = '2024-03-24';
        $order->repeat = 'MONTHLY';
        $order->price = 2474.40; 
        $order->save();

        $order = new Order();
        $order->name = $user2->name;
        $order->email = $user2->email;
        $order->address = $user2->address;
        $order->phone = $user2->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = '2024-04-11';
        $order->expected_delivery_date = '2024-04-11';
        $order->price = 3753.1; 
        $order->repeat = 'WEEKLY';
        $order->save();

        $order = new Order();
        $order->name = $user2->name;
        $order->email = $user2->email;
        $order->address = $user2->address;
        $order->phone = $user2->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = '2024-04-11';
        $order->expected_delivery_date = '2024-04-11';
        $order->price = 652.5; 
        $order->repeat = 'WEEKLY';
        $order->save();

        $order = new Order();
        $order->name = $user2->name;
        $order->email = $user2->email;
        $order->address = $user2->address;
        $order->phone = $user2->phone;
        $order->delivery_option = 'NORMAL';
        $order->status = 'PENDING';
        $order->expected_delivery_date = today()->addDays(3);
        $order->delivered_on = null;

        $order->price = 5837.5;

        $order->repeat = 'DAILY';
        $order->save();
    }

    private function seedPrivateCust2() {
        $user3 = User::getUserByEmail("vivaMexico@gmail.com");

        $order = new Order();
        $order->name = $user3->name;
        $order->email = $user3->email;
        $order->address = $user3->address;
        $order->phone = $user3->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'FAST';
        $order->delivered_on = '2024-02-29';
        $order->expected_delivery_date = '2024-02-29';
        $order->repeat = 'MONTHLY';
        $order->price = 133.0;

        $order->save();


        $order = new Order();
        $order->name = $user3->name;
        $order->email = $user3->email;
        $order->address = $user3->address;
        $order->phone = $user3->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = '2024-03-15';
        $order->expected_delivery_date = '2024-03-15';
        $order->repeat = 'WEEKLY';
        $order->price = 281.39;

        $order->save();


        $order = new Order();
        $order->name = $user3->name;
        $order->email = $user3->email;
        $order->address = $user3->address;
        $order->phone = $user3->phone;
        $order->delivery_option = 'NORMAL';
        $order->status = 'PENDING';
        $order->expected_delivery_date = today()->addDays(3);
        $order->delivered_on = null;
        $order->price = 110.85;
        $order->repeat = 'DAILY';

        $order->save();
    }

    private function seedTobbaconist2() {
        $user4 = User::getUserByEmail("lepiti@gmail.com");

        $order = new Order();
        $order->name = $user4->name;
        $order->email = $user4->email;
        $order->address = $user4->address;
        $order->phone = $user4->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'FAST';
        $order->delivered_on = '2024-02-14';
        $order->expected_delivery_date = '2024-02-14';
        $order->repeat = 'MONTHLY';
        $order->price = 43.95;

        $order->save();


        $order = new Order();
        $order->name = $user4->name;
        $order->email = $user4->email;
        $order->address = $user4->address;
        $order->phone = $user4->phone;
        $order->status = 'PENDING';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = null;
        $order->expected_delivery_date = today()->addDays(1);
        $order->price = 202.7;
        $order->repeat = 'WEEKLY';

        $order->save();
    }

    private function seedPrivateCust3() {
        $user5 = User::getUserByEmail("jorjon@gmail.com");

        $order = new Order();
        $order->name = $user5->name;
        $order->email = $user5->email;
        $order->address = $user5->address;
        $order->phone = $user5->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'FAST';
        $order->delivered_on = '2024-01-20';
        $order->expected_delivery_date = '2024-01-20';
        $order->repeat = 'no';
        $order->price = 236.6;

        $order->save();


        $order = new Order();
        $order->name = $user5->name;
        $order->email = $user5->email;
        $order->address = $user5->address;
        $order->phone = $user5->phone;
        $order->status = 'DELIVERED';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = '2024-02-11';
        $order->expected_delivery_date = '2024-02-11';
        $order->repeat = 'no';
        $order->price = 69.2;

        $order->save();


        $order = new Order();
        $order->name = $user5->name;
        $order->email = $user5->email;
        $order->address = $user5->address;
        $order->phone = $user5->phone;
        $order->delivery_option = 'NORMAL';
        $order->status = 'DELIVERED';
        $order->expected_delivery_date = today()->addDays(-3);
        $order->delivered_on = today()->addDays(-3);
        $order->price =  82.7;
        $order->repeat = 'MONTHLY';
        
        $order->save();

    }

    private function seedTobbaconist3() {
        $user6 = User::getUserByEmail("eliPetrero@gmail.com");

        $order = new Order();
        $order->name = $user6->name;
        $order->email = $user6->email;
        $order->address = $user6->address;
        $order->phone = $user6->phone;
        $order->status = 'PENDING';
        $order->delivery_option = 'ULTRAFAST';
        $order->delivered_on = null;
        $order->expected_delivery_date = today()->addDays(1);
        $order->price = 183.9;
        $order->repeat = 'WEEKLY';

        $order->save();


        $order = new Order();
        $order->name = $user6->name;
        $order->email = $user6->email;
        $order->address = $user6->address;
        $order->phone = $user6->phone;
        $order->status = 'PENDING';
        $order->delivery_option = 'FAST';
        $order->delivered_on = null;
        $order->expected_delivery_date = today()->addDays(2);
        $order->repeat = 'MONTHLY';
        $order->price = 13.8;

        $order->save();
    }
}
