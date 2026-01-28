<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartServices {
    public static function AddProdToCart($product,$user,$quantity) {
        DB::beginTransaction();
        try{

            $rollback = false;
            $idUser = $user->id; //Cambiar por Usuario Autenticado
            $existingCartItem = $product->users()->where('user_id', $idUser)->first();
        
            if ($existingCartItem) {
                // Si el usuario ya está asociado al producto, incrementar la cantidad
                $newQuantity = $existingCartItem->pivot->quantity + $quantity;
                if ($newQuantity > $product->stock) {
                    $rollback = true;
                    
                }
                
                $existingCartItem->pivot->quantity = $newQuantity;
                $existingCartItem->pivot->save();
            } else {
                // Si el usuario no está asociado al producto, crear una nueva entrada
                $product->users()->attach($user->id, [
                    'quantity' => $quantity,
                ]);
            }
            

            if ($rollback) {
                DB::rollBack();
                return null;
            }else{
                DB::commit();
                return true;
            }
        }catch (\Exception $e) {
            DB::rollBack();
            return null;
        }


    }


    public static function deleteProductsFormCartForUser($user){
        DB::beginTransaction();
        try{
            $user->products()->detach();
            DB::commit();
            Session::forget('cart_count');
        }catch (\Exception $e) {
            DB::rollBack();
        }
    }

    public static function deleteProductFromCart($product,$user){
        DB::beginTransaction();
        try{
            $user->products()->detach($product->id);
            DB::commit();
        }catch (\Exception $e) {
            DB::rollBack();
        }
    }

}