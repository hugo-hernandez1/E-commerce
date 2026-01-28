<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Faker\Factory as Faker;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $this->seedCigarrettes();
        $this->seedPuros();
        $this->seedTabacoLiar();
        $this->seedElectronincCigarettes();
        $this->seedAccessories();


    }


    private function seedAccessories(){
        $accessories=Category::where('name','Smoking Accessories')->first();

        
        $product = new Product();
        $product->name = 'NITECORE UMS2 Charger';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/n/i/nitecore-ums2-cargador.jpg';
        $product->stock=1500;
        $product->description = 'From the U range of Nitecore chargers comes this UMS2, a charger with two slots to safely and comfortably charge two batteries simultaneously. This charger has a maximum total output of 4000mAh allowing a maximum output of 3000mAh in a single slot, which gives it impressive speed when charging the batteries. Thanks to its design and technology, it allows you to charge up to 80% of a battery with an autonomy of 3500mAh in less than an hour.<br><br>It also has an LCD screen that shows useful information about the charging process. charge in addition to battery status in real time. Details such as battery voltage, charging volume or charging current can be obtained. It also allows you to automatically detect the charge level, select the voltage or choose between 3 different charging modes (CC, CV and -dV/dt).<br><br>The UMS2 is compatible with the following batteries: IMR/Li-ion/LiFePO4: 10440, 14500, 14650, 16500, 16340(RCR123), 16650, 17350, 17500, 17650, 17670, 17700, 18350, 18490, 18500, 0, 18700, 20700, 21700, 22500 , 22650, 25500, 26500, 26650, 26700, Ni-MH/Ni-Cd: AA, AAA, AAAA, C, D.';
        $product->tobbaconistsPrice=21.90;
        $product->privateCustPrice=25.95;
        $product->category()->associate($accessories);
        $product->save();

        $product = new Product();
        $product->name = 'Joyetech Exceed Edge Cartridge 2ml';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/J/o/Joyetech-Exceed-Edge-Cartridge-2ml_4.jpg';
        $product->stock=1500;
        $product->description='The Joyetech Exceed Edge cartridge has been designed for the Exceed Edge starter kit with a liquid capacity of 2ml, easy filling design, fluid air absorption system and interchangeable EX 1.2 ohm MTL resistances that provide a pure and original flavor. In addition, the Edge cartridge is optimized for more flavor and with a unique design for users who want a higher concentration of nicotine.';
        $product->tobbaconistsPrice=21.90;
        $product->privateCustPrice=25.95;
        $product->category()->associate($accessories);
        $product->save();


        $product = new Product();
        $product->name = 'RAW Rolling Paper Tips Filter 50 Pieces';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/1800x/040ec09b1e35df139433887a97daa66f/r/a/xraw_ks_02.jpg.pagespeed.ic.SO8U98cGih.webp';
        $product->stock=3000;
        $product->description='Raw Single Wide Classic 70mm cigarette paper, contains fifty sheets per booklet of paper that is one hundred percent chlorine-free and unbleached, 100% natural, which gives the paper its natural light copper color.<br>br>The hybrid blend and unbleached fibers result in a thin, virtually translucent rolling paper. Each paper is watermarked with Criss Cross which helps prevent runs and creates a more uniform laminated paper. Online sale of small rolling papers. Due to the hemp gum used, if the gum doesn`t stick as well as you like, run the flame of your lighter along the length of the paper to give it a little more viscosity. Once lit, enjoy the clean, pure and natural flavor. A single bundle contains fifty rolling papers.<br><br>Length and width: 70 x 36 mm';
        $product->tobbaconistsPrice=0.50;
        $product->privateCustPrice=0.99;
        $product->category()->associate($accessories);
        $product->save();

        $product = new Product();
        $product->name = 'RAW ¼ Rolling Paper Tips Filter 50 Pieces';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/1800x/040ec09b1e35df139433887a97daa66f/1/-/x1-4-raw-classic-4.jpg.pagespeed.ic.Fpr1DxGymK.webp';
        $product->stock=2000;
        $product->description='Raw ¼ Classic rolling papers are 100% chlorine-free and unbleached, which gives a natural light copper color due to the hybrid blend and unbleached fibers, resulting in a thin, almost golden rolling paper. The paper is individually cross-shaped watermarked which helps prevent runs and creates a longer lasting paper during burning. Once ready, the flavor is clean, pure and natural. A single package contains 50 sheets.<br><br>Length and width: 76 x 44mm';
        $product->tobbaconistsPrice=0.50;
        $product->privateCustPrice=0.75;
        $product->category()->associate($accessories);
        $product->save();


        $product = new Product();
        $product->name = 'RAW  ½ Rolling Paper Tips Filter 33 Pieces';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/1800x/040ec09b1e35df139433887a97daa66f/r/a/xraw-1-1-2-classic.jpg.pagespeed.ic.LHQ6PmUaOC.webp';
        $product->stock=1000;
        $product->description='The Raw 1½ Classic rolling papers are noticeably wider than regular 1 ¼ size papers which come in 60mm width and 77mm length. RAW Classic is 100% chlorine-free and unbleached, giving the paper a natural light tan color. The hybrid blend and unbleached fibers result in a thin, almost translucent golden-colored rolling paper. Each Raw paper is individually watermarked with Criss Cross which helps prevent runs and creates a more uniform laminated paper. Because of the hemp gum used, if the gum doesn`` stick as well as you like, run the flame of your lighter along the length of the paper to give it a little more viscosity. Once ready, the flavor is clean, pure and natural. The booklet contains 33 Raw Classic 1 1/2 papers.<br><br>Length and width: 77 x 60 mm';
        $product->tobbaconistsPrice=0.50;
        $product->privateCustPrice=0.99;
        $product->category()->associate($accessories);
        $product->save();


        $product = new Product();
        $product->name = 'Raw Cotton Filters 200 Uds';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/f/i/filtros-slim-raw-2.jpg';
        $product->stock=2000;
        $product->description='Raw Cotton Filters are made from unrefined cotton, and are available in regular and slim sizes. They are biodegradable and can be used as a substitute for traditional paper filters.';
        $product->tobbaconistsPrice=1.00;
        $product->privateCustPrice=1.25;
        $product->category()->associate($accessories);
        $product->save();


        $product = new Product();
        $product->name = 'Raw Filters Regular 200 Uds';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/1800x/040ec09b1e35df139433887a97daa66f/f/i/filtros-raw-regular2.jpg';
        $product->stock=2000;
        $product->description='Raw cotton filters are an environmentally friendly option as they are made from 100% biodegradable cotton without chlorine or chemicals. These filters are a more natural and sustainable alternative to conventional plastic filters. In addition, being made of cotton, they provide a cleaner flavor when smoking.';
        $product->tobbaconistsPrice=1.00;
        $product->privateCustPrice=1.25;
        $product->category()->associate($accessories);
        $product->save();

        $product = new Product();
        $product->name = 'Raw Cellulose Filters 200 Uds';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/f/i/380x380xfiltros-raw-celulosa.jpg.pagespeed.ic.bVetLGBO90.webp';
        $product->stock=2000;
        $product->description='Biodegradable and 100% natural Raw cellulose filters.';
        $product->tobbaconistsPrice=1.25;
        $product->privateCustPrice=1.65;
        $product->category()->associate($accessories);
        $product->save();


        $product = new Product();
        $product->name = 'Raw Clipper lighter';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/c/l/clipper-raw-oficial_1.jpg';
        $product->stock=2000;
        $product->description='Rechargeable and presser included :)';
        $product->tobbaconistsPrice=0.75;
        $product->privateCustPrice=1.65;
        $product->category()->associate($accessories);
        $product->save();

        $product = new Product();
        $product->name = ' Raw Zippo Black Murder';
        $product->image= 'https://www.papelraw.com/media/catalog/product/cache/1/image/9df78eab33525d08d6e5fb8d27136e95/r/a/raw_zippo_black_black_01.jpg';
        $product->stock=2000;
        $product->description='Zippo Black Murder is a variant of the iconic Zippo lighter that features a matte or glossy black finish on the outer surface. It is made of high-quality materials such as solid brass and stainless steel, making it strong and durable. Like all Zippo lighters, it features the brand`s signature windproof ignition mechanism and is rechargeable with Zippo gasoline.<br><br>The matte or gloss black finish gives a sleek and modern look to the Zippo Black Murder making it a popular choice for gifts and collections. Additionally, the Zippo Black Murder`s classic design has been used in movies, television shows, and artwork, making it a popular culture icon. Overall, the Zippo Black Murder is a popular variant of the classic Zippo lighter, offering a different and eye-catching appearance.';
        $product->tobbaconistsPrice=50.00;
        $product->privateCustPrice=59.95;
        $product->category()->associate($accessories);
        $product->save();




        
    }

    private function seedElectronincCigarettes(){
        $electronicCigarettes=Category::where('name','Electronic Cigarettes')->first();

        $product = new Product();
        $product->name = 'Vaporesso XROS Mini Pod Kit';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/v/a/vaporesso-xros-mini-pod-kit-4.jpg';
        $product->stock=1500;
        $product->description = 'The Vaporesso In addition, it has a USB-C port that allows fast and safe charging. This model uses the XROS series pods, which have a capacity of 2ml and are filled from the top in a comfortable and clean way. These pods are equipped with mesh coils that give you pure flavor and optimal vapor production.';
        $product->tobbaconistsPrice=13.90;
        $product->privateCustPrice=16.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();


        $product = new Product();
        $product->name = 'Vaporesso Luxe XR Max POD';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/l/u/luxe_xr_n-2.jpg';
        $product->stock=1500;
        $product->description = 'Introducing the new Vaporesso Pod Kit, the Luxe XR Max. This device exhibits a futuristic and modern design, ideal for enjoying a vaping experience in DTL or MTL mode. Its versatility is due to the two compatible mesh resistances: the 0.2 ohm GTX and the 0.4 ohm GTX, as well as its adjustable power of up to 80W, which allows us to enjoy nicotine salts. The Luxe XR Max is compatible with Luxe pods and is equipped with an internal battery that offers up to 40% longer battery life compared to similar products. Thanks to its high density and its 2800 mAh rechargeable via a USB Type C port, it guarantees a long-lasting experience. In addition, it incorporates the innovative COREX heating technology, which uses the exclusive Morph-Mesh structure and Cumulus cotton to achieve faster and more uniform heating. This advancement improves vaporization efficiency by 50%, providing pure flavor and longer shelf life. <br><br>The Pod system features a premium 0.54" OLED display, complemented by two RGB LED lights. Its durable three-layer coating body can withstand daily wear and tear and impacts. SSS Leak-Resistant technology prevents leaks by blocking the liquid inside the device. The AXON chip, equipped with intelligent control, automatically recognizes the pod`s resistances and adjusts the power to deliver a powerful and tasty experience. In addition, the device automatically locks after 8 seconds of pressing the button. , avoiding accidental ignitions.';
        $product->tobbaconistsPrice=35.90;
        $product->privateCustPrice=39.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();


        $product = new Product();
        $product->name = 'Wpuff Red Berries 600 puffs';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/f/r/frutos_rojos.jpg';
        $product->stock=1500;
        $product->description = 'Liquideo presents Wpuff with Red Berries flavor, a new and ecological proposal in disposable and recyclable POD format, Wpuff with an immense variety of flavors!<br><br>600 Puffs.<br><br>600 mAh battery.';
        $product->tobbaconistsPrice=4.99;
        $product->privateCustPrice=6.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();

        $product = new Product();
        $product->name = 'Wpuff Apple Slushie 600 puffs';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/w/p/wpuff-600-puffs-granizado-de-manzana.jpg';
        $product->stock=1500;
        $product->description = 'Wpuff Apple Slushie, get such a sweet and refreshing apple flavor that will delight your palate with every puff.<br><br>600 Puffs.<br><br>600 mAh battery.';
        $product->tobbaconistsPrice=4.99;
        $product->privateCustPrice=6.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();

        $product = new Product();
        $product->name = 'Wpuff Nano 600 Wonder Mango - Liquideo';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/w/o/wonder_mango.jpg';
        $product->stock=1500;
        $product->description = 'The Wpuff Nano Wonder Mango offers us a delicious and tropical flavor of the classic sweet mango that will delight all your senses. Approximate number of puffs.<br><br>Built-in 600 mAh battery.<br><br>Size: 66 x 35 x 16mm';
        $product->tobbaconistsPrice=4.99;
        $product->privateCustPrice=6.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();


        $product = new Product();
        $product->name = 'Vaporesso Sky Solo Plus Kit 3000mAh';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/s/k/sky-solo-plus-3000mah-04.jpg';
        $product->stock=1500;
        $product->description='The Vaporesso Sky Solo Plus is a perfect device for those who want to quit smoking and want to get started in the world of vaping. This kit has an integrated battery, grid resistances, and the tank is attached to the atomizer (all-in-one) so you will not be able to use it with other types of atomizers. The result is a simple kit for those taking their first steps.<br><br> It has a 3000mAh battery, which allows you enormous vaping autonomy. The device has a diameter of 30mm, making it comfortable to carry in your hand and hold. The battery also features Vaporesso`s well-known patented Omni Board technology that provides great performance as well as a multitude of safety features.<br><br>It incorporates a shutter button located on the front of the device. This button, as in practically all electronic cigarette models, is what controls the operation of the mod. It is turned on and off by pressing the fire button five times consecutively. The raised button is easy to press and on the back it has an LED light that shows the remaining battery level.';
        $product->tobbaconistsPrice=20.9;
        $product->privateCustPrice=23.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();

        $product = new Product();
        $product->name = 'Joyetech eGo AIO Kit';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/j/o/joyetech-aio-1_8.jpg';
        $product->stock=1500;
        $product->description='If you have been vaping for a while and know Joyetech products, you might think that the new eGo AIO is a new version of the already known eGo One but in reality we are looking at a completely new product with a unique design.<br><br>This is a new electronic cigarette designed with the battery and atomizer integrated in the best possible way. The atomizer works with a coil (resistance) very similar to the one found in the Joyetech Cubis model. The Joyetech AIO battery has a capacity of 1500mAh and can work with the Cubis resistors from 0.5 ohm upwards. The atomizer can hold up to 2ml of liquid and produces a very generous amount of vapor.<br><br>The price/quality is unbeatable and can be chosen in a number of different colors (depending on availability). The atomizer mouthpiece has a novel design with an integrated spiral so that liquid leaks are avoided and when taking even strong puffs, the liquid will never “spark” through the mouthpiece.<br><br>When you press the fire button on the eGo AIO, an LED light will illuminate the glass of the tank so you can clearly see how much liquid is left in the tank, even in the dark! The lid of the atomizer also has a safety lock so you have to press down at the same time as you turn the lid to open and close. It also has a “hidden” airflow control system like Joyetech`s Cubis and Tron atomizers. To achieve the greatest air flow you only have to align the two points drawn on the atomizer cover. If you want to vape with your lungs, it is advisable to open the air flow as much as possible.';
        $product->tobbaconistsPrice=19.65;
        $product->privateCustPrice=21.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();


        $product = new Product();
        $product->name = 'VOOPOO Vinci 3 1800mAh';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/f/i/fibra_carbono_azul_1.jpg';
        $product->stock=1500;
        $product->description='Voopoo`s new Vinci 3 device is ideal for vapers looking for maximum convenience and versatility.<br><br>It features a powerful built-in 1800mAh battery rechargeable via a USB Type-C port, allowing you to enjoy long-lasting vaping without interruptions. Its compact size makes it very easy to carry.<br><br>The Voopoo Vinci 3 pod allows you to adjust the desired power between 5-50W, allowing you to quickly adjust the desired power. In addition, the airflow system provides us with a vaping experience with a wide range of airflow settings to cover all your inhalation needs, from a mouth-lung puff to a full-lung puff.<br><br>This device incorporates two vaping styles, button activation and depression activation (automatic puff), this way you have the possibility of choosing the one you most like at any time. The cartridge refill system is superior and its system is clean and easy to use to prevent leaks.<br><br>The Vinci 3 device is compatible with all Voopoo PnP Coil coils. So, although Voopoo PnP-TW30 (0.3Ω) and Voopoo PnP-DW60 (0.6Ω) resistors are included as standard, you can purchase any of the Voopoo PnP Coil resistors.';
        $product->tobbaconistsPrice=33.33;
        $product->privateCustPrice=35.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();

        $product = new Product();
        $product->name = 'Vuse ePen';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/e/p/epen_pod_solo_1.jpg';
        $product->stock=1500;
        $product->description='Compact and powerful closed system vape, ePen has a long-lasting 650 mAh battery but in case you need it, through fast charging, you will have an 80% charge in just 30 minutes. Plus, with ePen you can vape while charging the device.';
        $product->tobbaconistsPrice=5.00;
        $product->privateCustPrice=8.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();


        $product = new Product();
        $product->name = 'UWELL Caliburn G POD';
        $product->image= 'https://cdn.vapo.es/media/catalog/product/cache/0631a30874d52acf0f203e96e98e3a74/u/w/uwell-caliburn-g-pod_1.jpg';
        $product->stock=1500;
        $product->description='The well-known brand UWELL brings us the new Caliburn G Pod, a Pod-type device that has a great design that highlights both its simplicity and its features. Made of PCTG and an aluminum alloy, it is a lightweight and ergonomic device perfect for getting started in vaping. It has a 690mAh internal battery and an output power of 18W, making it perfect for use with nicotine salts.<br><br>Its cartridges are secured to the body of the device using magnets to prevent them from being accidentally separated. The Caliburn G Pod can be activated either by the fire button or simply automatically by puffing. Its performance is exceptional, allowing two different types of vaping depending on the air inlet we choose (which will depend on the position in which we place the cartridge). These cartridges are easily filled from the top by simply removing the nozzle. In addition, its cartridges allow the use of interchangeable resistances once their useful life ends. Finally, it has a type C charging port, allowing ultra-fast battery recharging.';
        $product->tobbaconistsPrice=23.30;
        $product->privateCustPrice=26.95;
        $product->category()->associate($electronicCigarettes);
        $product->save();







    }

    private function seedTabacoLiar(){
        $tabacoLiar=Category::where('name','Tobacco Snuff')->first();

                
        $product = new Product();
        $product->name = 'Camel 30Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/924-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Camel de Liar version of rolling tobacco (30 g) from the Camel brand is an ideal option for those smokers who prefer to make their own cigarettes. This rolling pin is characterized by its excellent quality and distinctive flavor, which has been carefully crafted to provide a unique smoking experience.<br><br>Camel Picadura rolling tobacco comes in a practical 30 gram container, making it perfect to take anywhere. Its adequate consistency and humidity facilitate the rolling process, allowing you to obtain well-formed cigarettes with uniform combustion.';
        $product->tobbaconistsPrice=21.25;
        $product->privateCustPrice=22.65;
        $product->category()->associate($tabacoLiar);
        $product->save();


        $product = new Product();
        $product->name = 'Drum Original 50Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/967-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'Drum rolling tobacco (50g) from the Drum brand is a popular choice among smokers who prefer to roll their own cigarettes. This rolling tobacco is characterized by its distinctive flavor and superior quality. With a moderate nicotine content, it offers a smooth and satisfying smoking experience.<br><br>Drum Rolling Tobacco comes in a 50 gram pack, making it a convenient option for those who smoke occasionally or prefer to carry a smaller amount with them. Its loose leaf presentation allows smokers to customize the size and density of their cigarettes, providing greater flexibility and control over the smoking experience.';
        $product->tobbaconistsPrice=37.95;
        $product->privateCustPrice=40.35;
        $product->category()->associate($tabacoLiar);
        $product->save();


        $product = new Product();
        $product->name = 'Ducados Rubio 170G';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/997-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Ducados Rubio version of rolling tobacco (170 g) from the Ducados brand is a popular choice among smokers who prefer to make their own cigarettes. This rolling tobacco is characterized by its intense and smooth flavor at the same time, making it an ideal choice for those looking for a unique smoking experience.<br><br>The Ducados brand is recognized for its quality and tradition in the manufacture of tobacco products, and this version of rolling tobacco is no exception. Ducados Rubio rolling tobacco comes in a 170 gram package, which guarantees a good amount of tobacco to enjoy for a long time. Its presentation in the form of loose strands makes it easier to manipulate when assembling cigarettes, allowing smokers to personalize their smoking experience according to their preferences. Furthermore, this rolling tobacco is characterized by its easy combustion and pleasant aroma, which contributes to a satisfying smoking experience.';
        $product->tobbaconistsPrice=25.20;
        $product->privateCustPrice=30.00;
        $product->category()->associate($tabacoLiar);
        $product->save();


        $product = new Product();
        $product->name = 'Marlboro 30Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/921-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Marlboro Red Tubing & Rolling version of rolling tobacco (30 g) from the Marlboro brand is an ideal option for those smokers who prefer to make their own cigarettes. This rolling tobacco comes in a practical 30 gram container, which allows you to carry it comfortably anywhere.<br><br>The Marlboro Red Tubing & Rolling is characterized by its intense and smooth flavor at the same time, offering a unique smoking experience. Its blend of selected tobaccos guarantees uniform and long-lasting combustion, providing an unmistakable aroma and flavor. In addition, its texture facilitates the rolling process, allowing you to obtain perfectly assembled cigarettes.';
        $product->tobbaconistsPrice=22.20;
        $product->privateCustPrice=27.10;
        $product->category()->associate($tabacoLiar);
        $product->save();

        $product = new Product();
        $product->name = 'Marlboro 70G';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/1003-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Marlboro Red Tubing & Rolling version of rolling tobacco (30 g) from the Marlboro brand is an ideal option for those smokers who prefer to make their own cigarettes. This rolling tobacco comes in a practical 30 gram container, which allows you to carry it comfortably anywhere.<br><br>The Marlboro Red Tubing & Rolling is characterized by its intense and smooth flavor at the same time, offering a unique smoking experience. Its blend of selected tobaccos guarantees uniform and long-lasting combustion, providing an unmistakable aroma and flavor. In addition, its texture facilitates the rolling process, allowing you to obtain perfectly assembled cigarettes.';
        $product->tobbaconistsPrice=9.95;
        $product->privateCustPrice=11.30;
        $product->category()->associate($tabacoLiar);
        $product->save();


        $product = new Product();
        $product->name = 'Horizon 30Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/948-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Horizon rolling tobacco version (30 g) from the Horizon brand is an ideal option for smokers who prefer to make their own cigarettes. This rolling tobacco is characterized by its excellent quality and flavor, offering a unique and satisfying smoking experience.<br><br>Horizon Rolling Tobacco comes in a convenient 30 gram container, making it a convenient option to take anywhere. Furthermore, its presentation in the form of loose strands makes it easier to handle and allows the amount of tobacco in each cigarette to be adjusted according to the preferences of each smoker.';
        $product->tobbaconistsPrice=19.50;
        $product->privateCustPrice=21.25;
        $product->category()->associate($tabacoLiar);
        $product->save();


        $product = new Product();
        $product->name = 'Horizon Blue 30Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/952-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Horizon Blue version of rolling tobacco (30 g) from the Horizon brand is an ideal option for those smokers who prefer to make their own cigarettes. This rolling tobacco is characterized by its smooth and balanced flavor, which provides a pleasant and satisfying smoking experience.<br><br>Horizon Blue rolling tobacco comes in a 30 gram format, making it a convenient option for those who want to carry it with them everywhere. In addition, its presentation in a bag allows you to keep the tobacco fresh and in optimal conservation conditions.';
        $product->tobbaconistsPrice=19.50;
        $product->privateCustPrice=21.25;
        $product->category()->associate($tabacoLiar);
        $product->save();

        $product = new Product();
        $product->name = 'Horizon Virgínia 30Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/950-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Horizon Virginia version of rolling tobacco (30 g) from the Horizon brand is an ideal option for those smokers who prefer to make their own cigarettes. This rolling tobacco is characterized by its smooth and aromatic flavor, which provides a pleasant and satisfying smoking experience.<br><br>Horizon Virginia rolling tobacco comes in a 30 gram format, making it a convenient option for those looking for an adequate amount for personal consumption. Furthermore, its presentation in a bag allows the tobacco to be kept fresh and in optimal conditions, preserving its characteristic flavor and aroma.';
        $product->tobbaconistsPrice=19.50;
        $product->privateCustPrice=21.25;
        $product->category()->associate($tabacoLiar);
        $product->save();

        $product = new Product();
        $product->name = 'Fleur du Pays 40Gx5';
        $product->image= 'https://www.les1000pipes.com/modules/wkwatermarkimage/views/img/product/974-thickbox_default.jpg';
        $product->stock=1500;
        $product->description = 'The Fleur Du Pays No. 1 Blond rolling tobacco version (40 g) from the Fleur Du Pays brand is an ideal option for those tobacco lovers who prefer to make their own cigarettes. This rolling tobacco is characterized by its smooth and delicate flavor, perfect for those looking for a lighter smoking experience.<br><br>Fleur Du Pays No. 1 Blond comes in a 40 gram format, making it a convenient and long-lasting option for regular smokers. Its presentation in a bag allows the tobacco to be kept fresh and in optimal conditions, thus guaranteeing a quality smoking experience with each cigarette.';
        $product->tobbaconistsPrice=32.50;
        $product->privateCustPrice=37.25;
        $product->category()->associate($tabacoLiar);
        $product->save();
    }

    private function seedPuros(){
        $puros=Category::where('name','Cigars')->first();
        
        
        $product = new Product();
        $product->name = 'Montecristo No. 5 Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_CIGA000079_01.jpg';
        $product->stock=1500;
        $product->description = 'The Montecristo Montecristo No.5 cigars from the Montecristo brand are a true gem for cigar lovers. With a length of 5 inches and a gauge of 42, these cigars offer an exceptional smoking experience. Its layer of carefully selected tobacco leaves and its long filler filling provide a smooth and balanced flavor, with notes of wood, spices and a touch of sweetness.';
        $product->tobbaconistsPrice=9.88;
        $product->privateCustPrice=11.36;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Montecristo Open Master Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_MonteOpenMaster.jpg';
        $product->stock=1500;
        $product->description = 'The Montecristo Open Master Box cigars are an excellent option for lovers of quality cigars. Manufactured by the renowned Montecristo brand, these cigars offer a unique and satisfying experience for the most demanding palates. Measuring 5 7/8 x 50, these cigars are the perfect length to enjoy a relaxing and enjoyable smoke. <br><br>The Montecristo Open Master stands out for its smooth and balanced flavor, which combines notes of wood, spices and a light touch of sweetness. Its light brown coating and impeccable construction ensure even burning and firm ash. Furthermore, its captivating and soft aroma invites you to enjoy each puff with delight.';
        $product->tobbaconistsPrice=20.8;
        $product->privateCustPrice=29.9;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Montecristo Petit Edmundo Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_CIGA000083_01.jpg';
        $product->stock=1500;
        $product->description = 'The Montecristo Petit Edmundo cigars  are an excellent option for lovers of cigars with an intense flavor and medium body. Coming from the prestigious Montecristo brand, these cigars are known for their quality and exquisiteness. With a size of 110 mm long and a caliber of 52, they offer a smoke of approximately 45 minutes, making them a perfect option to enjoy at any time of the day.';
        $product->tobbaconistsPrice=16.9;
        $product->privateCustPrice=19.45;
        $product->category()->associate($puros);
        $product->save();



        $product = new Product();
        $product->name = 'Bolivar Royal Coronas Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/500x500_CIGA000293_01.jpg';
        $product->stock=1500;
        $product->description = 'The BOLIVAR Royal Coronas cigars from the Bolívar brand are a perfect choice for lovers of high-quality cigars. These cigars are known for their intense flavor and distinctive aroma, making them a unique experience for the most demanding smokers. Each cigar is carefully handcrafted by expert rollers, using only the best tobacco leaves selected from the most prestigious regions of Cuba.';
        $product->tobbaconistsPrice=18.1;
        $product->privateCustPrice=20.8;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Bolivar Belicosos Finos Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/500x500_CIGA000293_01.jpg';
        $product->stock=1500;
        $product->description = 'The BOLIVAR Belicosos Finos cigars from the Bolívar brand are a true gem for cigar lovers. These cigars are characterized by their bellicose format, which gives them an elegant and sophisticated appearance. Their size of 14.29 cm long and a caliber of 52 makes them a perfect option to enjoy a long and flavorful smoke.';
        $product->tobbaconistsPrice=16.7;
        $product->privateCustPrice=19.2;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Cohiba Siglo VI Tubed Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_Cohiba_SigloVI_Tub_sgl.jpg';
        $product->stock=1500;
        $product->description = 'The BOLIVAR Belicosos Finos cigars from the Bolívar brand are a true gem for cigar lovers. These cigars are characterized by their bellicose format, which gives them an elegant and sophisticated appearance. Their size of 14.29 cm long and a caliber of 52 makes them a perfect option to enjoy a long and flavorful smoke.';
        $product->tobbaconistsPrice=100;
        $product->privateCustPrice=115;
        $product->category()->associate($puros);
        $product->save();

        $product = new Product();
        $product->name = 'Hoyo de Monterrey Epicure No. 1 - Tubed Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_hoyoepicureno1.jpeg';
        $product->stock=1500;
        $product->description = 'COHIBA Robustos cigars from the Cohiba brand are a perfect choice for lovers of high-quality cigars. These cigars are known for their intense flavor and impeccable construction. Each cigar is hand-rolled by expert rollers, using only the finest hand-selected tobacco leaves. The result is a cigar that offers an exceptional smoking experience. COHIBA Robustos are 124 mm long and have a gauge of 50, making them a medium to large size cigar. Its robust format allows for a longer and more satisfying smoke. These cigars have a dark, oily wrapper, which is indicative of their quality and maturity. When you light them, you can appreciate their rich and complex aroma, with notes of wood, spices and leather.';
        $product->tobbaconistsPrice=75.6;
        $product->privateCustPrice=86.95;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Hoyo de Monterrey Epicure Especial Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_CIGA000243_03..jpg';
        $product->stock=1500;
        $product->description = 'HOYO DE MONTERREY Epicure Especial Caja cigars are a true gem for lovers of quality cigars. This brand, recognized worldwide for its excellence in cigar manufacturing, has created a masterpiece with this particular model. <br><br>The HOYO DE MONTERREY Epicure Especial is a robustly sized cigar, with a length of 5.6 inches and a gauge of 50. Its tobacco leaf wrapper is a dark, oily tone, giving it an elegant and attractive appearance. When you light it, you can appreciate its intense and captivating aroma, which anticipates an exceptional smoking experience.';
        $product->tobbaconistsPrice=20.8;
        $product->privateCustPrice=23.9;
        $product->category()->associate($puros);
        $product->save();

        $product = new Product();
        $product->name = 'Trinidad Vigia Tubed Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_Trinidad_Vigia_Tubed_3pk.JPG';
        $product->stock=1500;
        $product->description = 'TRINIDAD Vigia cigars from the Trinidad brand are a perfect option for lovers of high-quality cigars. These cigars are known for their smooth and balanced flavor, combining notes of wood, spices and a light touch of sweetness. Their compact size, 110 mm long and 54 caliber, makes them an ideal option to enjoy at any time of the day. <br><br>Made from carefully selected and aged tobacco leaves, TRINIDAD Vigia cigars offer an exceptional smoking experience. Its dark, oily layer, from the Vuelta Abajo region in Cuba, guarantees uniform combustion and firm ash. In addition, its impeccable construction and perfect draft make each smoke a true pleasure.';
        $product->tobbaconistsPrice=55;
        $product->privateCustPrice=63.25;
        $product->category()->associate($puros);
        $product->save();


        $product = new Product();
        $product->name = 'Diplomaticos No. 2 Cigar';
        $product->image= 'https://www.lacasadelhabano-tenerife.com/images/thumbs/500x500_dip2.jpg';
        $product->stock=1500;
        $product->description = 'The Diplomáticos Diplomáticos Nº 2 cigars from the Diplomáticos brand are an exceptional option for lovers of quality cigars. These cigars are known for their distinctive flavor and excellent construction, making them a popular choice among discerning smokers. <br><br>The Diplomáticos Nº 2 has a length of 15.2 cm and a caliber of 38, which gives it an elegant and stylized appearance. Its dark, oily wrapper adds a touch of visual sophistication to this cigar. When you light it, you can appreciate its rich and complex aroma, with notes of wood, spices and a touch of sweetness.';
        $product->tobbaconistsPrice=13.5;
        $product->privateCustPrice=15.75;
        $product->category()->associate($puros);
        $product->save();
    }



    private function seedCigarrettes(){
        $cigarrillos=Category::where('name','Cigarettes')->first();



        //Cigarrillos
        $product = new Product();
        $product->name = 'West 21 (Limited Edition)';
        $product->image= 'imgs/Products/West21.jpg';
        $product->stock=1500;
        $product->description = 'West 21 (Limited Edition) cigarettes from the West brand are a perfect option for smokers looking for a unique and exclusive experience. This limited edition cigarette offers an exceptional taste and aroma that will satisfy even the most demanding palates. Containing 20 cigarettes per pack, West 21s are perfect for those who enjoy a quality cigarette without compromising quantity.';
        $product->tobbaconistsPrice=4.9;
        $product->privateCustPrice=5.1;
        $product->category()->associate($cigarrillos);
        $product->save();


        $product = new Product();
        $product->name = 'West Blue 100';
        $product->image= 'imgs/Products/WestBlue.png';
        $product->stock=1500;
        $product->description = 'West Blue 100 (20) cigarettes from the West brand are an ideal choice for smokers looking for a smooth and satisfying experience. These cigarettes are characterized by their smooth and light flavor, which allows you to enjoy each puff without it being overwhelming for the palate. Additionally, their 100mm long format makes them a long-lasting option, perfect for those who enjoy a longer cigarette.';
        $product->tobbaconistsPrice=4.5;
        $product->privateCustPrice=4.75;
        $product->category()->associate($cigarrillos);
        $product->save();




        $product = new Product();
        $product->name = 'Camel Compact';
        $product->image= 'https://merlin.ro/wp-content/uploads/2022/03/unnamed-file-20.webp';
        $product->stock=1500;
        $product->description = 'The tobacco version of Camel Compact cigarettes from the Camel brand offers a unique experience for demanding smokers. These cigarettes are characterized by their intense and smooth flavor at the same time, which makes them a popular choice among tobacco lovers. The tobacco used in its manufacture is of high quality, carefully selected to guarantee a consistent and satisfying flavor in each puff.';
        $product->tobbaconistsPrice=4.65;
        $product->privateCustPrice=4.9;
        $product->category()->associate($cigarrillos);
        $product->save();

        $product = new Product();
        $product->name = 'Camel Yellow';
        $product->image= 'https://merlin.ro/wp-content/uploads/2022/03/unnamed-file-22.webp';
        $product->stock=1500;
        $product->description = 'The tobacco version in Camel Yellow 100s (20) cigarettes from the Camel brand is a popular choice among smokers looking for a smooth taste and distinctive aroma. These cigarettes are made with a high-quality tobacco blend that has been carefully selected and processed to offer a unique smoking experience.';
        $product->tobbaconistsPrice=5.25;
        $product->privateCustPrice=5.4;
        $product->category()->associate($cigarrillos);
        $product->save();

        $product = new Product();
        $product->name = 'Marlboro Red 100’S';
        $product->image= 'https://merlin.ro/wp-content/uploads/2022/10/res_d02c92ee56b845ec15f5589d5b1aaf7e.webp';
        $product->stock=1500;
        $product->description = 'Marlboro Red 100’S cigarettes from the Marlboro brand are a popular choice among smokers looking for an intense and satisfying experience. These cigarettes are characterized by their strong and distinctive flavor, which combines notes of high-quality tobacco with a smoky and slightly sweet touch. Their 100 millimeter format makes them longer than standard cigarettes, allowing for a longer and more pleasant smoke.';
        $product->tobbaconistsPrice=5.55;
        $product->privateCustPrice=5.8;
        $product->category()->associate($cigarrillos);
        $product->save();

        $product = new Product();
        $product->name = 'Marlboro Red KS';
        $product->image= 'https://merlin.ro/wp-content/uploads/2022/10/res_d02c92ee56b845ec15f5589d5b1aaf7e.webp';
        $product->stock=1500;
        $product->description = 'Marlboro Red KS BOB (23) cigarettes from the Marlboro brand are a popular choice for smokers looking for an intense and satisfying experience. These cigarettes are characterized by their strong and distinctive flavor, which combines notes of high-quality tobacco with a touch of sweetness. Its King Size (KS) format guarantees a longer smoke, allowing you to enjoy each puff to the fullest.';
        $product->tobbaconistsPrice=5.9;
        $product->privateCustPrice=6.05;
        $product->category()->associate($cigarrillos);
        $product->save();

        $product = new Product();
        $product->name = 'Winston Red 35s';
        $product->image= 'https://merlin.ro/wp-content/uploads/2021/05/unnamed-file.webp';
        $product->stock=1500;
        $product->description = 'Winston brand Winston Classic cigarettes are a popular choice among smokers looking for a classic flavor and a satisfying smoking experience. These cigarettes are characterized by their elegant design and compact box format, making them convenient to carry anywhere.';
        $product->tobbaconistsPrice=5.35;
        $product->privateCustPrice=5.6;
        $product->category()->associate($cigarrillos);
        $product->save();

        $product = new Product();
        $product->name = 'Lucky Strike Red';
        $product->image= 'https://merlin.ro/wp-content/uploads/2023/06/lucky-strike.png.webp';
        $product->stock=1500;
        $product->description = 'Lucky Strike brand Lucky Strike Red cigarettes are a popular choice among smokers looking for an intense flavor and distinctive aroma. These cigarettes are characterized by their unique blend of high-quality tobacco, which gives them a robust and satisfying flavor.';
        $product->tobbaconistsPrice=5.2;
        $product->privateCustPrice=5.5;
        $product->category()->associate($cigarrillos);
        $product->save();


        $product = new Product();
        $product->name = 'Marlboro Fine Touch XL';
        $product->image= 'https://merlin.ro/wp-content/uploads/2020/08/Marlboro-Touch-6mg.png.webp';
        $product->stock=1500;
        $product->description = 'Marlboro Touch Azul cigarettes are available at a lower cost in state stores, where you can buy them for 5.35 euros per pack; while at points of sale with a surcharge you can buy it for 5.5 euros per container. <br><br>Regarding the cost of Marlboro Touch Blue cardboard, it is relevant to mention that these are only sold in authorized points of sale. The stipulated price is 53.50 euros and includes 10 packages.';
        $product->tobbaconistsPrice=5.35;
        $product->privateCustPrice=5.5;
        $product->category()->associate($cigarrillos);
        $product->save();


        $product = new Product();
        $product->name = 'Winston Xstyle Blue';
        $product->image= 'https://merlin.ro/wp-content/uploads/2022/04/unnamed-file-25.jpg.webp';
        $product->stock=1500;
        $product->description = 'Winston Xstyle Blue cigarettes from the Winston brand are an ideal option for smokers looking for an intense and flavorful experience. These cigarettes are characterized by their unique blend of high-quality tobacco, which provides a distinctive and satisfying flavor. With a robust aroma and full body, Winston Xstyle Red offer an unmatched smoking experience. <br><br>The Winston brand is recognized for its commitment to excellence and quality in each of its products. Winston Xstyle Blue cigarettes are no exception, as they are made with the best ingredients and using advanced manufacturing techniques. This ensures that each puff is consistent and pleasurable, allowing smokers to enjoy a moment of relaxation and satisfaction.';
        $product->tobbaconistsPrice=4.4;
        $product->privateCustPrice=4.8;
        $product->category()->associate($cigarrillos);
        $product->save();
    }
}
