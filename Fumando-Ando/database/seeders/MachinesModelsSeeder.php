<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\MachinesModels;

class MachinesModelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $machineModel = new MachinesModels();
        $machineModel->name = 'Vending machine 14 brands , last generation';
        $machineModel->image= 'https://www.expendedorasautomaticas.com/575-large_default/renting-tabaco-expendedora-14-marcas-ultima-generacion.jpg';
        $machineModel->description = 'ERAVENDING TABAC S 15/14 technical sheet<br>
        Channels:14<br>
        Capacity (packs): 348<br>
        Dimensions (mm) 1555x460x390<br>
        Payment systems Credit card, Banknotes and Coins<br>
        Change purse: 5 Tubes<br>
        Credit card<br>
        Touch Control';
        $machineModel->max_capacity_prods = 14;
        $machineModel->rent_price = 137.94;
        $machineModel->save();


        $machineModel = new MachinesModels();
        $machineModel->name = 'GMVending CRYSTAL 36/30 tobacco vending machine';
        $machineModel->image= 'https://sp-ao.shortpixel.ai/client/to_webp,q_glossy,ret_img,w_510,h_510/https://deasvending.es/wp-content/uploads/2016/08/crystal-maxi.jpg';
        $machineModel->description = 'No. of selections 36 No. of columns 30<br>
         Product dimensions (mm) 1555 x 650 x 500<br>
        Packaging dimensions (mm) 1675 x 700 x 600<br>
         Net weight / gross weight (kg) 145 / 150<br>
         Payment systems Credit card, Banknotes and Coins<br>
         Change purse: 5 Tubes<br>
         Hopper Preinstallation<br>
         Voltage 230V – 50Hz Connection type Single-phase';
        $machineModel->max_capacity_prods = 36;
        $machineModel->rent_price = 304.99;
        $machineModel->save();


        $machineModel = new MachinesModels();
        $machineModel->name = 'GMVending AVANT M23 tobacco vending machine';
        $machineModel->image= 'https://sp-ao.shortpixel.ai/client/to_webp,q_glossy,ret_img,w_510,h_510/https://deasvending.es/wp-content/uploads/2016/06/avant.jpg';
        $machineModel->description = 'No. of selections 28<br>
        No. of columns 23<br>
        Product dimensions (mm) 1700 x 650 x 380<br>
        Weight (kg) 128<br>
        Payment systems Credit card, Banknotes and Coins<br>
        Hopper Preinstallation<br>
        Voltage 230V – 50Hz<br>
        Connection type Single-phase
        ';
        $machineModel->max_capacity_prods = 28;
        $machineModel->rent_price = 224.99;
        $machineModel->save();


        $machineModel = new MachinesModels();
        $machineModel->name = 'GMVending LC Slim 24/21 tobacco vending machine';
        $machineModel->image= 'https://sp-ao.shortpixel.ai/client/to_webp,q_glossy,ret_img,w_510/https://deasvending.es/wp-content/uploads/2019/10/Maquina-expendedora-de-tabaco-GMVending-LC-Slim-1212-510x510.png';
        $machineModel->description = 'No. of selections 24 .<br>
        No. of columns 21<br>
        Product dimensions (mm) 1600 x 550 x 300<br>
        Weight (kg) 118<br>
        Payment systems Credit card, Banknotes and Coins<br>
        Hopper Preinstallation<br>
        Voltage 230V – 50Hz<br>
        Connection type Single-phase
        ';
        $machineModel->max_capacity_prods = 24;
        $machineModel->rent_price = 178.99;
        $machineModel->save();
    }
}
