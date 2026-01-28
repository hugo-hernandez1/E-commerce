<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Services\CartServices;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{

    public function addProductToCartForUser($Productid, Request $request){

        

        $product = Product::findOrFail($Productid);
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|numeric|min:1|max:'.$product->stock,
        ]);
        
        // Si la validación falla, redirigir de nuevo al formulario con los errores
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $ok = CartServices::AddProdToCart($product,$user,$validator->validated()['quantity']);
        if ($ok) {
            $cartCount = count($user->products); // Obtener todos los productos del perfil
            session(['cart_count' => $cartCount]);
            session()->flash('success', 'Product added to cart successfully.');
            // Mensaje de depuración
            // Redireccionar de vuelta a la página anterior
            return redirect()->back(); 
        } else {
            return redirect()->route('Product.show', $product->id)->withErrors(['quantity' => 'There is no enough stock'])->withInput();
        }
    }



    public function deleteProductsFormCartForUser($user){
        $user->products()->detach();
        Session::forget('cart_count');
    }

    public function deleteProductFromCart(){
        $userId = Auth::user()->id; //Cambiar por Usuario Autenticado
        $user = User::findOrFail($userId);
        $cartCount = count($user->products); // Obtener todos los productos del perfil
        session(['cart_count' => $cartCount]);
    }

    public function getProductsInCart() {
        $userId = Auth::user()->id; //Cambiar por Usuario Autenticado

        $profile = User::find($userId);
        $offer = $profile->offers()->first();
        $type = $profile->type;

        $products = $profile->products; // Obtener todos los productos del perfil

        $totalPrice = 0;
        foreach ($products as $product) {
            $quantity = $product->pivot->quantity;
            if ($type === 'Tobaccionist') {
                if($offer){
                    $price = round($product->tobbaconistsPrice*(1-($offer->discount)/100),2);
                } else {
                    $price = $product->tobbaconistsPrice;
                }
            } else {
                if($offer){
                    $price = round($product->privateCustPrice*(1-($offer->discount)/100),2);
                } else {
                    $price = $product->privateCustPrice;
                }
            }

            $totalPrice += $quantity * $price;
            
        }


        return [$products, $totalPrice, $type, $offer];
    }


    public function showCart() {
        [$products, $totalPrice, $type, $offer] = $this->getProductsInCart();

        return view('Products.cart', compact('products', 'totalPrice', 'type','offer'));
    }


    public function reviewOrder() {
        [$products, $totalPrice, $type, $offer] = $this->getProductsInCart();

        return view('orders.checkout', compact('products', 'totalPrice', 'type','offer'));
    }

    public function deleteItem(Request $request, $id) {

        $profile = Auth::user();
        $product = Product::find($id);
        CartServices::deleteProductFromCart($product,$profile);

        $request->session()->put('cart_count', count($profile->products));

        return redirect()->route('cart');
    }
    
    public function updateQuantity(Request $request) {
        $productId = $request->input('id');
        $newQuantity = $request->input('quantity');

        $userId = Auth::user()->id; //Cambiar por Usuario Autenticado

        $profile = User::find($userId);
        $product = Product::find($productId);

        $profile->products()->updateExistingPivot($productId, ['quantity' => $newQuantity]);

        return redirect()->route('cart');
    }


}
