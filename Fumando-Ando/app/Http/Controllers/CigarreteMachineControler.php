<?php

namespace App\Http\Controllers;
use App\Models\MachinesModels;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

use App\Models\CigaretteMachine;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\Admin;
use App\Http\Utils\URLUtils;
use App\Services\MachineServices;
use Exception;


class CigarreteMachineControler extends Controller
{
    

    public function showRelatedProducts(Request $request,$id){
        $machine = CigaretteMachine::findOrFail($id);

        $params = URLUtils::getParameters($request);
        $categoriaIds = $params['categoriaIds'];
        $order = $params['order'];
        $name = $params['name'];
        $newUrl = $params['newUrl'];


        if ($newUrl) {
            $newUrl = $request->url();
            
            $newUrl = $newUrl . '?' . http_build_query($request->query());
            return redirect($newUrl);
        }
        

        $productos=$machine->products();
        $cantidadProductosSeleccionados=$productos->count();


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
                $categorias = Category::getUserCategories();
            }
        }catch(Exception $e){
            $categorias = Category::getUserCategories();
            
        }


        
        $productos->appends($request->query());
        $availableProductIds = $productos->pluck('id')->toArray();

        
        

        // Obtener los productos asociados a la máquina de cigarrillos que también están disponibles en la lista general de productos
        $machineProducts = $machine->products()->whereIn('product_id', $availableProductIds);
        $machineProducts = $machineProducts->paginate(12);


        return view('Cigarrete Machines.ShowRelatedProducts', ['machine' => $machine, 'productosSeleccionados' => $cantidadProductosSeleccionados, 'categorias' => $categorias, 'machineProducts' =>$productos]);
    }

    public function showEditProducts(Request $request,$id){
        $machine = CigaretteMachine::findOrFail($id);

        $params = URLUtils::getParameters($request);
        $categoriaIds = $params['categoriaIds'];
        $order = $params['order'];
        $name = $params['name'];
        $newUrl = $params['newUrl'];


        if ($newUrl) {
            $newUrl = $request->url();
            
            $newUrl = $newUrl . '?' . http_build_query($request->query());
            return redirect($newUrl);
        }
        

        $productos=Product::query();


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
                $categorias = Category::getUserCategories();
            }
        }catch(\Exception $e){
            $categorias = Category::getUserCategories();
            
        }


        $productos->appends($request->query());


    


        $machineProducts = json_encode($machine->products()->pluck('products.id'));

        return view('Cigarrete Machines.EditProducts', ['machine' => $machine, 'productos' => $productos, 'categorias' => $categorias, 'machineProducts' =>$machineProducts]);
    }
    
    public function userHasMachines($id){
        $id=Auth::user()->id;
        $user = User::findOrFail($id);
        $machines = $user->machines();
        if (!$machines) {
            return false;
        }
        return true;
    }


    public function ShowAllProducts($id){
        $machine = CigaretteMachine::findOrFail($id);
        $productos = $machine->products()->paginate(4);
        return view('Cigarrete Machines.OrderProducts', ['MachineProducts' => $productos, 'machine' => $machine]);
    }
    
    public function createMachine($id){
        $model = MachinesModels::findOrFail($id);
        $userId = Auth::user()->id; // TODO: Cambiar por el ID del usuario logueado
        $user = User::findOrFail($userId);  
        $machine= new CigaretteMachine();
        $machine->user()->associate($user->id);
        $machine->machines_model()->associate($model->id);
        $machine->save();
        return $machine->id;


    }


    public function convertir_a_entero($valor) {
        return is_numeric($valor) ? intval($valor) : $valor;
    }

    public function OrderProducts($id, Request $request){
        $machine = CigaretteMachine::findOrFail($id);
        $products = $request->input('products');

        
        $products = json_decode($products, true); // El segundo parámetro true convierte el JSON en un array asociativoz
        
        $machineProducts = $machine->products->pluck('id')->toArray();

        try{
            $productsToOrder=MachineServices::getProductsToOrder($machineProducts,$products);
            Session::put('productsToOrder', $productsToOrder);
            return view('orders.checkout', ['products' => $productsToOrder, 'totalPrice' => 0, 'type' => 'machine']);
        }catch(Exception $e){
            session()->flash('error',$e->getMessage());
            return redirect()->route('CigarreteMachine.OrderProducts', ['id' => $machine->id])->withErrors(['product_ids' => $machineProducts]);
        }
        

        
    }


    public function EditProducts($id, Request $request){
        $machine = CigaretteMachine::findOrFail($id);
        $products = $request->input('products');
        $products = json_decode($products);
        if ($products){
            $products_id = array_map([$this, 'convertir_a_entero'], $products);
            if(count($products_id) > $machine->machines_model->max_capacity_prods){
                session()->flash('error', 'You have selected '.$machine->machines_model->max_capacity_prods.' products. Please, select'.$machine->machines_model->max_products.' products.');
                return redirect()->route('CigarreteMachines', ['id' => $machine->id]);
            }
        }else{
            return redirect()->route('CigarreteMachines', ['id' => $machine->id]);
        }
        
        
        // Eliminar productos que no están en la lista proporcionada
        $machine->products()->detach($machine->products->whereNotIn('id', $products_id)->pluck('id')->toArray());
        
        foreach ($products_id as $product_id) {
            if (!$machine->products->contains($product_id)) {
                $machine->products()->attach($product_id);
            }
        }
        
        $machine->update();
        session()->flash('success', 'Products added successfully.');
        return redirect()->route('CigarreteMachines', ['id' => $machine->id]);
    }

    public function cancelaSuscripcion($id){
        $machine = CigaretteMachine::findOrFail($id);
        $res=MachineServices::cancelaSuscripcion($machine);
        if($res){
            session()->flash('success', 'Subscription cancelled successfully.');
            return redirect()->route('CigarreteMachines');
        }else{
            session()->flash('error', 'An error occurred while cancelling the subscription.');
            return redirect()->route('CigarreteMachines');
        }
    }


    public function muestraMaquinas(Request $request){


        $machines = CigaretteMachine::query();
        if (!Admin::isAdmin()) {
            $machines = $machines->where('user_id', Auth::user()->id);
        }else{
            $params = URLUtils::getParameters($request);
            $name = $params['name'];
            if($name){
                $machines = CigaretteMachine::getMachinesByUser($machines,$name);
            }
        }
        
        $machines=$machines->paginate(6);
        $models =[];
        $models=MachinesModels::all();
        foreach ($machines as $machine) {
            $machine->model = $models->where('id', $machine->machines_model_id)->first();     
        }
        if ($machines->isEmpty()) {
            session()->flash('error', 'No machines found.');
        }
        return view('Cigarrete Machines.ShowAllMachines', compact('machines'));
    }




}
