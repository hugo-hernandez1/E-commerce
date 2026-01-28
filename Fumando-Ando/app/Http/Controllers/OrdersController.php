<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderLine;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Http\Utils\URLUtils;
use App\Services\OrderServices;

class OrdersController extends Controller {

    public function createOrder($products, $totalPrice, $deliveryOption, $repetition, $type, $adress) {
        $user=Auth::user();
        $order=OrderServices::processOrder($products, $totalPrice, $deliveryOption, $repetition, $type, $adress,$user);
        if ($order) {
            Session::forget('orderLines');
            Session::forget('totalPrice');
            Session::forget('product_id');
            Session::forget('tipo_producto');
            $cartControler = new CartController();
            $cartControler->deleteProductsFormCartForUser(Auth::user()); //Cambiar por Usuario Autenticado
        } else {
            session()->flash('error', 'Error at processing order. Please try again.');
            return redirect()->route('checkout');
        }
        
        
        
    }
    public function showOrders(Request $request) {
        $userId = Auth::user()->id; // Cambiar por Usuario Autenticado
        $email= Auth::user()->email;

        if (Auth::user()->type === 'Admin') {
            $orders = Order::all();
            $recommendedProduct = null;

            $params = URLUtils::getOrdersParameters($request);

            $user = $params['user'];
            if ($user) {
                $orders = Order::getOrdersByUser($user);
            }

            $dateFrom = $params['dateFrom'];
            if ($dateFrom) {
                $dateFrom = Carbon::parse($dateFrom);
                $orders = $orders->where('created_at', '>=', $dateFrom);
            }

            $dateTo = $params['dateTo'];
            if ($dateTo) {
                $dateTo = Carbon::parse($dateTo);
                $orders = $orders->where('created_at', '<=', $dateTo);
            }

            $status = $params['status'];
            if ($status) {
                $orders = $orders->where('status', $status);
            }

        } else {
            $orders = Order::where('email', $email)->get(); 
        }
        

        $orderLines = OrderLine::all();

        if (Auth::user()->type != 'Admin') {
            $recommendedProduct = $orderLines->random();
        }
        
        
        return view('orders.orders', compact('orders', 'orderLines', 'recommendedProduct'));
    }

    public function showOrder($id) {
        $order = Order::find($id); // Assuming ID exists

        if ($order) {
            $orderLines = $order->orderLines;
        }

        return view('orders.order', compact('order', 'orderLines'));
    }

    public function repeatOrder($id) {
        // Borrar todos los productos del carrito del usuario
        $userId = Auth::user()->id; //Cambiar por Usuario Autenticado
        $user = User::find($userId);
        
        // Borro todos los productos del carro del usuario 
        $user->products()->detach();

        // Ahora añado todos los productos del carro del usuario que he obtenido del pedido
        $order = Order::find($id); // Assuming ID exists

        if ($order) {
            $orderLines = $order->orderLines;

            foreach ($orderLines as $orderLine) {

                $product = Product::find($orderLine->product_id);
                $quantity = $orderLine->quantity;
                $user->products()->attach($product->id, ['quantity' => $quantity]);
                
            }
            $cartCount = count($user->products); // Obtener todos los productos del perfil
            session(['cart_count' => $cartCount]);
        }
        
        return redirect()->route('checkout');
    }
}
