<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use Carbon\Carbon;
class ProductServices {
    public static function getSoldProds(){
        try{
            // Obtengo todas las OrderLines
            $orderLines = OrderLine::all();

            // Creo un array para guardar los productos vendidos
            $products = [];
            $names_avoided = [];

            // Recorro todas las OrderLines
            foreach ($orderLines as $orderLine) {
                // Obtengo el producto de la OrderLine
                $key = $orderLine->name . '_' . $orderLine->price;
                
                if(!in_array($key, $names_avoided)){
                    $names_avoided[] = $key;
                    
                    $product = $orderLine;
                    $products[] = [
                        'name' => $product->name,
                        'quantity' => $orderLine->quantity,
                        'price' => $orderLine->price,
                        'image' => $orderLine->image
                    ];
        
                    foreach ($orderLines as $orderLine) {
                        if ($product->name == $orderLine->name && $product->price==$orderLine->price && $product->order_id != $orderLine->order_id ) {
                            $products[count($products) - 1]['quantity'] += $orderLine->quantity;
                            $names_avoided[] = $orderLine->name;
                        }
                    }
                }

            }
            return $products;
            
            
        }catch (\Exception $e) {
            return null;
        }

    }
    

}