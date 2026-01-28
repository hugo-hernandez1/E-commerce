<?php
namespace App\Services;

use App\Models\Offer;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use Carbon\Carbon;
use App\Models\User;

use function PHPUnit\Framework\isEmpty;

class OffersServices {
    public static function OfferForUser($order){
        $user=User::getUserByEmail($order->email);
        $Orders=User::getOrders($user);
        $cantidadTotal=0;
        foreach ($Orders as $Order) {
            $OrderLines=$Order->orderLines;
            foreach ($OrderLines as $OrderLine) {
                $cantidadTotal+=$OrderLine->quantity;
                
            }
        }

        
        $actualOffer=$user->offers()->get();
        if(!$actualOffer->isEmpty()){
        }

        if(!$actualOffer->isEmpty()){
            $user->offers()->detach($actualOffer);
        }else{
            $oferta = Offer::getBiggestOffer($cantidadTotal);
            $user->offers()->attach($oferta);
        }

    }
}