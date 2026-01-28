<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use Carbon\Carbon;
class OrderServices {
    public static function processOrder($products, $totalPrice, $deliveryOption, $repetition, $type, $adress, $user) {
        DB::beginTransaction();
        try{

            $rollback = false;
            $order = new Order();
            $offer= $user->offers()->first();
            $order->name = $user->name;
            $order->email = $user->email;
            if ($adress != null) {
                $order->address = $adress;
            } else {
                $order->address = $user->address;
            }
            $order->phone = $user->phone;
            $order->status = 'PENDING';
            $order->price = $totalPrice;
            $order->delivery_option = $deliveryOption;
            $order->repeat = $repetition;
            if ($order->delivery_option == 'FAST') {
                $order->expected_delivery_date = Carbon::now()->addDays(2);
            } elseif ($order->delivery_option == 'ULTRAFAST') {
                $order->expected_delivery_date = Carbon::now();
            } else {
                $order->expected_delivery_date = Carbon::now()->addDays(5);
            }
                
            $order->save();
            foreach ($products as $product) {
                $orderLine = new OrderLine();
                $orderLine->order_id = $order->id;
                $orderLine->name = $product['name'];
                $orderLine->product_id=$product->id;
                $orderLine->quantity = ($type == 'machine') ? $product['quantity'] : $product->pivot->quantity;
                if ($user->type == 'tobacconist') {
                    if($offer){
                        $orderLine->price = round(($product->tobbaconistsPrice*(1-($offer->discount)/100)),2);
                    }else{
                        $orderLine->price = $product->tobbaconistsPrice;
                    }
                } else if ($type == 'machine') {
                    $orderLine->price = 0;
                } else {
                    if($offer){
                        $orderLine->price = round(($product->privateCustPrice*(1-($offer->discount)/100)),2);
                    }else{
                        $orderLine->price = $product->privateCustPrice;
                    }
                }
                $orderLine->image = $product->image;
                $prod = Product::find($product['id']);
    
                $prod->stock = $prod->stock- $orderLine->quantity;
                if ($prod->stock < 0) {
                    $rollback = true;
                }
                $orderLine->save();
                $prod->update();
                OffersServices::OfferForUser($order);
            }

            if ($rollback) {
                DB::rollBack();
                return null;
            }else{
                DB::commit();
                return $order;
            }
        }catch (\Exception $e) {
            DB::rollBack();
            return null;
        }
    }

}