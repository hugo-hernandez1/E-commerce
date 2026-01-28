<?php
namespace App\Services;
use App\Exceptions\NoProductsOrderedException;
use App\Exceptions\NoStockException;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Product;

class MachineServices {
    public static function cancelaSuscripcion($machine) {
        DB::beginTransaction();
        try{
            $machine->products()->detach();
            $machine->user()->dissociate();
            $machine->delete();
            DB::commit();
            return true;
        }catch (\Exception $e) {
            DB::rollBack();
            return null;
        }
    }


    public static function getProductsToOrder($machineProducts, $OrderedProducts){
        $errors=[];
        $productsToOrder = null;
        foreach ($machineProducts as $id) {
            if (array_key_exists($id, $OrderedProducts)) {
                $quantity = intval($OrderedProducts[$id]);
                $product = Product::findOrFail($id);

                if($quantity > 0){
                    if ($quantity > $product->stock) {
                        $errors [] = $product->id;
                        
                    } else {
                        $product->quantity = $quantity;
                        $productsToOrder[] = $product;
                    }
                }
            }
        }
        if(count($errors)>0){
            $productos=[];
            foreach ($errors as $id) {
                $producto=Product::findOrFail($id);
                $productos[]=$producto->name;
            }
            throw new NoStockException('No se pudo añadir los productos al carrito, la cantidad solicitada supera el stock de los siguientes productos: '.implode(', ', $productos));

        }
        if($productsToOrder){
            return $productsToOrder;
        }
        throw new NoProductsOrderedException("Debes seleccionar al menos un producto con una cantidad mayor que 0.");
        

    }

}