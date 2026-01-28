<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderLine;
use App\Models\Product;

class OrderLinesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedPrivateCustomerDefault();
        $this->seedTobbaconistDefault();
        $this->seedPrivateCust2();
        $this->seedTobbaconist2();
        $this->seedPrivateCust3();
        $this->seedTobbaconist3();
    }

    private function seedPrivateCustomerDefault() {
        $ol = new OrderLine();
        
        $ol->quantity = 1;
        $ol->price = 20.8;
        $ol->image = 'https://www.lacasadelhabano-tenerife.com/images/500x500_CIGA000293_01.jpg';
        $ol->name = 'Bolivar Royal Coronas Cigar';
        $ol->order_id = 1;
        $ol->product_id=Product::where('name','Bolivar Royal Coronas Cigar')->first()->id;
        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 4;
        $ol->price = 76.80;
        $ol->image = 'https://www.lacasadelhabano-tenerife.com/images/500x500_CIGA000293_01.jpg';
        $ol->name = 'Bolivar Belicosos Finos Cigar';
        $ol->order_id = 1;
        $ol->product_id=Product::where('name','Bolivar Belicosos Finos Cigar')->first()->id;

        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 3;
        $ol->price = 345.00;
        $ol->image = 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_Cohiba_SigloVI_Tub_sgl.jpg';
        $ol->name = 'Cohiba Siglo VI Tubed Cigar';
        $ol->order_id = 1;
        $ol->product_id=Product::where('name','Cohiba Siglo VI Tubed Cigar')->first()->id;

        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 4;
        $ol->price = 67.80;
        $ol->image = 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/v/a/vaporesso-xros-mini-pod-kit-4.jpg';
        $ol->name = 'Vaporesso XROS Mini Pod Kit';
        $ol->order_id = 2;
        $ol->product_id=Product::where('name','Vaporesso XROS Mini Pod Kit')->first()->id;
        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 2;
        $ol->price = 22.60;
        $ol->image = 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/1003-thickbox_default.jpg';
        $ol->name = 'Marlboro 70G';
        $ol->order_id = 2;
        $ol->product_id= Product::where('name','Marlboro 70G')->first()->id;
        $ol->save();


        $ol = new OrderLine();
        $ol->quantity = 2;
        $ol->price = 11.00;
        $ol->image = 'https://merlin.ro/wp-content/uploads/2023/06/lucky-strike.png.webp';
        $ol->name = 'Lucky Strike Red';
        $ol->order_id = 2;
        $ol->product_id=Product::where('name','Lucky Strike Red')->first()->id;
        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 1;
        $ol->price = 25.95;
        $ol->image = 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/n/i/nitecore-ums2-cargador.jpg';
        $ol->name = 'NITECORE UMS2 Charger';
        $ol->order_id = 3;
        $ol->product_id=Product::where('name','NITECORE UMS2 Charger')->first()->id;
        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 2;
        $ol->price = Product::where('name','Camel 30Gx5')->first()->privateCustPrice * $ol->quantity;
        $ol->image = Product::where('name','Camel 30Gx5')->first()->image;
        $ol->name = 'Camel 30Gx5';
        $ol->order_id = 3;
        $ol->product_id=Product::where('name','Camel 30Gx5')->first()->id;
        $ol->save();

        $ol = new OrderLine();
        $ol->quantity = 14;
        $ol->price = Product::where('name','Winston Xstyle Blue')->first()->privateCustPrice * $ol->quantity;
        $ol->image = Product::where('name','Winston Xstyle Blue')->first()->image;
        $ol->name = 'Winston Xstyle Blue';
        $ol->order_id = 4;
        $ol->product_id=Product::where('name','Winston Xstyle Blue')->first()->id;
        $ol->save();
    }

    private function seedTobbaconistDefault() {
        // Order lines for order_id 5
        $orderLinesData = [
            ['name' => 'Hoyo de Monterrey Epicure No. 1 - Tubed Cigar', 'quantity' => 4],
            ['name' => 'Vaporesso Sky Solo Plus Kit 3000mAh', 'quantity' => 30],
            ['name' => 'Fleur du Pays 40Gx5', 'quantity' => 5],
            ['name' => 'Camel Yellow', 'quantity' => 100],
            ['name' => 'Marlboro Red KS', 'quantity' => 100],
            ['name' => 'Marlboro Fine Touch XL', 'quantity' => 50],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->tobbaconistsPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 5;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 6
        $orderLinesData = [
            ['name' => 'Joyetech eGo AIO Kit', 'quantity' => 80],
            ['name' => 'VOOPOO Vinci 3 1800mAh', 'quantity' => 20],
            ['name' => 'UWELL Caliburn G POD', 'quantity' => 65],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->tobbaconistsPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 6;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order line for order_id 7
        $ol = new OrderLine();
        $prod = Product::where('name', 'West Blue 100')->first();

        $ol->quantity = 145;
        $ol->price = $prod->tobbaconistsPrice * $ol->quantity;
        $ol->image = $prod->image;
        $ol->name = $prod->name;
        $ol->order_id = 7;
        $ol->product_id = $prod->id;
        $ol->save();

        // Order lines for order_id 8
        $orderLinesData = [
            ['name' => 'Camel 30Gx5', 'quantity' => 50],
            ['name' => 'Ducados Rubio 170G', 'quantity' => 50],
            ['name' => 'Marlboro 30Gx5', 'quantity' => 35],
            ['name' => 'Marlboro 70G', 'quantity' => 40],
            ['name' => 'Horizon 30Gx5', 'quantity' => 50],
            ['name' => 'Horizon Blue 30Gx5', 'quantity' => 30],
            ['name' => 'Horizon Virgínia 30Gx5', 'quantity' => 40],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->tobbaconistsPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 8;
            $ol->product_id = $prod->id;
            $ol->save();
        }
    }

    private function seedPrivateCust2() {
        // Order lines for order_id 9
        $orderLinesData = [
            ['name' => 'Montecristo Open Master Cigar', 'quantity' => 2],
            ['name' => 'Montecristo Petit Edmundo Cigar', 'quantity' => 1],
            ['name' => 'Joyetech Exceed Edge Cartridge 2ml', 'quantity' => 1],
            ['name' => 'Wpuff Red Berries 600 puffs', 'quantity' => 4],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 9;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 10
        $orderLinesData = [
            ['name' => 'Marlboro 30Gx5', 'quantity' => 4],
            ['name' => 'Horizon Virgínia 30Gx5', 'quantity' => 3],
            ['name' => 'Fleur du Pays 40Gx5', 'quantity' => 1],
            ['name' => 'Ducados Rubio 170G', 'quantity' => 2],
            ['name' => 'Marlboro Red KS', 'quantity' => 1],
            ['name' => 'RAW Rolling Paper Tips Filter 50 Pieces', 'quantity' => 6],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 10;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 11
        $orderLinesData = [
            ['name' => 'Hoyo de Monterrey Epicure No. 1 - Tubed Cigar', 'quantity' => 1],
            ['name' => 'Hoyo de Monterrey Epicure Especial Cigar', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 11;
            $ol->product_id = $prod->id;
            $ol->save();
        }
    }

    private function seedTobbaconist2() {
        // Order lines for order_id 12
        $orderLinesData = [
            ['name' => 'Camel Compact', 'quantity' => 2],
            ['name' => 'Marlboro Red 100’S', 'quantity' => 1],
            ['name' => 'Marlboro Red KS', 'quantity' => 1],
            ['name' => 'Winston Red 35s', 'quantity' => 3],
            ['name' => 'Lucky Strike Red', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 12;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 13
        $orderLinesData = [
            ['name' => 'Drum Original 50Gx5', 'quantity' => 4],
            ['name' => 'Ducados Rubio 170G', 'quantity' => 1],
            ['name' => 'Marlboro 70G', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 13;
            $ol->product_id = $prod->id;
            $ol->save();
        }
    }

    private function seedPrivateCust3() {
        // Order lines for order_id 14
        $orderLinesData = [
            ['name' => 'Vaporesso Luxe XR Max POD', 'quantity' => 4],
            ['name' => 'Wpuff Red Berries 600 puffs', 'quantity' => 1],
            ['name' => 'Vaporesso Sky Solo Plus Kit 3000mAh', 'quantity' => 2],
            ['name' => 'Joyetech eGo AIO Kit', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 14;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 15
        $orderLinesData = [
            ['name' => 'Horizon Virgínia 30Gx5', 'quantity' => 2],
            ['name' => 'Joyetech Exceed Edge Cartridge 2ml', 'quantity' => 1],
            ['name' => 'RAW ¼ Rolling Paper Tips Filter 50 Pieces', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 15;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 16
        $orderLinesData = [
            ['name' => 'Montecristo Petit Edmundo Cigar', 'quantity' => 1],
            ['name' => 'Trinidad Vigia Tubed Cigar', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 16;
            $ol->product_id = $prod->id;
            $ol->save();
        }
    }

    private function seedTobbaconist3() {
        // Order lines for order_id 17
        $orderLinesData = [
            ['name' => 'Drum Original 50Gx5', 'quantity' => 4],
            ['name' => 'Winston Red 35s', 'quantity' => 2],
            ['name' => 'Marlboro 70G', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 17;
            $ol->product_id = $prod->id;
            $ol->save();
        }

        // Order lines for order_id 18
        $orderLinesData = [
            ['name' => 'Raw Cotton Filters 200 Uds', 'quantity' => 1],
            ['name' => 'Raw Filters Regular 200 Uds', 'quantity' => 1],
            ['name' => 'Marlboro 70G', 'quantity' => 1],
        ];

        foreach ($orderLinesData as $data) {
            $ol = new OrderLine();
            $prod = Product::where('name', $data['name'])->first();
            
            $ol->quantity = $data['quantity'];
            $ol->price = $prod->privateCustPrice * $ol->quantity;
            $ol->image = $prod->image;
            $ol->name = $prod->name;
            $ol->order_id = 18;
            $ol->product_id = $prod->id;
            $ol->save();
        }
    }
}
