<?php

namespace App\Http\Controllers;

use App\Exceptions\NoPhotoException;
use App\Exceptions\WrongFormatException;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

use App\Http\Requests\ProductRequests;
use App\Http\Controllers\CartController;
use App\Http\Middleware\Admin;
use App\Http\Utils\PhotoUtils;
use App\Http\Utils\URLUtils;

use App\Services\ProductServices;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Pagination\LengthAwarePaginator;


class ProductController extends BaseController
{
    public function muestraFomularioProducto()
    {
        $categorias = Category::all();
        return view('Products.AddProduct', ['categorias' => $categorias]);
    }

    public function muestraProducto($id)
    {
        // Obtener el producto desde la base de datos
        $product = Product::findOrFail($id);
        $offer=null;
        if(Auth::user()){
            $offer = Auth::user()->offers()->first();
        }
        

        // Retornar la vista de los detalles del producto, pasando el producto como dato
        return view('Products.Product', ['product' => $product, 'offer' => $offer]);    
    }

    public function muestraFormularioEditarProducto($id)
    {
        // Obtener el producto desde la base de datos
        $product = Product::findOrFail($id);
        $categorias = Category::all();
        // Retornar la vista del formulario de edición del producto, pasando el producto y las categorías como datos
        return view('Products.EditProduct', ['product' => $product, 'categorias' => $categorias]);
    }



    public function deleteProd($id){
        // Obtener el producto desde la base de datos
        $product = Product::findOrFail($id);
        $product->delete();
        // Mostrar mensaje de éxito
        session()->flash('success', 'Product deleted successfully.');
        return redirect()->route('home');
    }
    
    public function muestraProductos(Request $request)
    {

        
        $params = URLUtils::getParameters($request);
        $categoriaIds = $params['categoriaIds'];
        $maxPrice = $params['maxPrice'];
        $order = $params['order'];
        $name = $params['name'];
        $newUrl = $params['newUrl'];


        

        if ($newUrl) {
            $newUrl = $request->url();
            
            $newUrl = $newUrl . '?' . http_build_query($request->query());
            return redirect($newUrl);
        }
        
        if (!is_numeric($maxPrice)) {
            // Eliminar la consulta de max_price si no es un número
            $request->query->remove('max_price');
            $maxPrice=null;
        }

        
        $productos=Product::query();

        if($maxPrice){
            $productos = Product::scopeFilterByMaxPrice($productos, $maxPrice);
        }
        
        if (!empty($categoriaIds)) {
            
            $newUrl = URLUtils::deletCat1($request,$categoriaIds);
            if($newUrl){
                return redirect($newUrl);
            }
            
            $productos = Product::scopeFilterByCategories($productos, $categoriaIds);
        }
        if($order){
            Product::orderBy($productos,$order);
        }
        if($name){
            $productos = Product::getProductsByName($productos,$name);
        }
        $productos = $productos->paginate(12);

        if($request->query->get('page') && $request->query->get('page')> $productos->lastPage()){
            $newUrl = URLUtils::deletePage($request);
            if($newUrl){
                return redirect($newUrl);
            }
        }
        $productos->appends($request->query());
        if($productos->isEmpty()){
            session()->flash('error', 'No products found.');
        }
        try{
            if (!Admin::isAdmin()) {
                $categorias = Category::getUserCategories();
            }else{
                $categorias = Category::getAdminCategories();
            }
        }catch(\Exception $e){
            $categorias = Category::getUserCategories();
            
        }

        $offer=null;
        if(Auth::user()){
            $offer = Auth::user()->offers()->first();
        }
        return view('Products.Products',  compact('productos', 'categorias','offer'));
    }





    public function updateProduct(ProductRequests $request, $id){

        // Procesar los datos del formulario y guardar el producto en la base de datos
        $producto = Product::findOrFail($id);
        $producto->name = $request->input('nombre');
        $producto->description = $request->input('descripcion');
        $producto->stock = $request->input('stock');
        $producto->tobbaconistsPrice = $request->input('priceTabacco');
        $producto->privateCustPrice = $request->input('pricePrivCust');
        $producto->category_id = $request->input('category');

        try{
            PhotoUtils::PutProductPhoto($request,$producto);
        }catch(NoPhotoException $e){
             
        }catch(WrongFormatException $e){
            return redirect()->back()->withErrors(['image' => 'Please, select a valid format'])->withInput();
        }
        $producto->update();
        session()->flash('success', 'Product updated successfully.');
        return redirect()->route('EditProduct', ['id' => $id]); 
    }




    public function upload(ProductRequests $request){
        

        // Procesar los datos del formulario y guardar el producto en la base de datos
        $producto = new Product();
        $producto->name = $request->input('nombre');
        $producto->description = $request->input('descripcion');
        $producto->stock = $request->input('stock');
        $producto->tobbaconistsPrice = $request->input('priceTabacco');
        $producto->privateCustPrice = $request->input('pricePrivCust');
        $producto->category_id = $request->input('category');

        try{
            PhotoUtils::PutProductPhoto($request,$producto);
        }catch(NoPhotoException $e){
            return redirect()->back()->withErrors(['image' => 'Please, select an image'])->withInput();    
        }catch(WrongFormatException $e){
            return redirect()->back()->withErrors(['image' => 'Please, select a valid format'])->withInput();
        }

        // Guardar el producto
        $producto->save();

        // Mostrar mensaje de éxito
        // Después de guardar el producto exitosamente
        session()->flash('success', 'Product added successfully.');
        return redirect()->route('addproduct');

    }
    
    public function pagar(Request $request){
        // Validate form data (omitted for brevity)
    
        $deliveryOption = $request->input('delivery_option');
        $repetition = $request->input('repetition');
        if ($repetition == null) {
            $repetition = 'no';
        }
        $baseTotalPrice = $request->input('total_price'); // Assuming the base price is submitted as a hidden field
        $type = $request->input('type');

        // Significa que es un pedido gratis para rellenar las máquinas
        if ($type == 'machine') {
            $repetition = 'no';
        }

        // Validate base price (optional, but recommended)
        if (!is_numeric($baseTotalPrice)) {
            return redirect()->back()->withErrors(['error' => 'Invalid total price']);
        }

        $deliveryCost = 0;
        switch ($deliveryOption) {
            case 'ULTRAFAST':
                $deliveryCost = 4.99;
                break;
            case 'FAST':
                $deliveryCost = 2.99;
                break;
            default:
                $deliveryCost = 0; // Free for normal delivery
        }

        if ($type == 'machine') {
            $ctrl=new OrdersController();

            $products = Session::get('productsToOrder');

            $ctrl->createOrder($products, 0, $deliveryOption, $repetition, 'machine',Auth::user()->address);

            Session::forget('productsToOrder');
            $request->session()->put('success', 'Pedido realizado con éxito.');
            return redirect()->route('orders');
        }

        $totalPrice = $baseTotalPrice + $deliveryCost;

        $ctrl = new CartController();

        $products = $ctrl->getProductsInCart()[0];

        $request->session()->put('orderLines', $products);
        $request->session()->put('repetition', $repetition);
        $request->session()->put('deliveryOption', $deliveryOption);
        $request->session()->put('totalPrice', $totalPrice);
        $request->session()->put('product_id', 1);
        $request->session()->put('tipo_producto', 'pedido');
        $request->session()->put('url', 'checkout/');

        return redirect()->route('paypal.pay');   
    }

    public function showProductsSold(){
        $products=ProductServices::getSoldProds();
        if($products){
            $products = $this->paginateArray($products);

            return view('Products.productsSold', ['products' => $products]);
        }else{
            abort(500);
        }
       
        
    }


    private function paginateArray(array $items, int $perPage = 5, ?int $page = null, $options = []): LengthAwarePaginator
    {
        $page = $page ?: (LengthAwarePaginator::resolveCurrentPage() ?: 1);
        $items = collect($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

}
