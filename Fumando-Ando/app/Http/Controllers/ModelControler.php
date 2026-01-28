<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MachinesModels;
use Illuminate\Support\Facades\Validator;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class ModelControler extends Controller
{
    public function muestraModelo($id)
    {
        $model = MachinesModels::findOrFail($id);
        return view('Cigarrete Machines.CigarreteMachinesModel', ['model' => $model]);
    }

    public function muestraModelos(){
        if(Auth::check() && Auth::user()->type=== 'Admin'){
            $maquinas = MachinesModels::paginate(12);
        }else{
            $maquinas = MachinesModels::where('is_active', true)->paginate(12);
        }
        

        return view('Cigarrete Machines.CigarreteMachinesModels', ['maquinas' => $maquinas]);
    }

    public function editaModelo($id){
        $model = MachinesModels::findOrFail($id);
        return view('Cigarrete Machines.editMachine', ['model' => $model]);
    }


    public function stop_showing($id){
        $model = MachinesModels::findOrFail($id);
        $model->is_active = false;
        $model->save();
        session()->flash('success', 'The machine has been deactivated successfully!');
        return redirect()->route('home');
    }

    public function start_showing($id){
        $model = MachinesModels::findOrFail($id);
        $model->is_active = true;
        $model->save();
        session()->flash('success', 'The machine has been activated successfully!');
        return redirect()->route('home');
    }

    public function ShowCreate(){
        return view('Cigarrete Machines.AddModel');
    }

    public function CreateModel(Request $request){
        
        $validator = Validator::make($request->all(),[
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'price' => 'required|numeric|min:0',
            'max_capacity_prods' => 'required|integer|min:1',
            'image' => 'required|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->route('CigarreteMachine.Create')
                ->withErrors($validator)
                ->withInput();
        }

        $model = new MachinesModels();
        $model->fill([
            'name' => $request->nombre,
            'description' => $request->descripcion,
            'rent_price' => $request->price,
            'max_capacity_prods' => $request->max_capacity_prods,
        ]);

        if ($request->file('image') && $request->file('image')->isValid()) {
            $path = 'machine_imgs'; 
            $image = $request->file('image');
            $nombre = $image->getClientOriginalName();
            $extension = $image->extension();
            $filename = $nombre . '.' . $extension;
            $path = $image->storeAs($path, $filename);
            
            $newPath = 'imgs/machine_images/';
            $image->move($newPath, $filename);
            $fullNewPath = $newPath . $filename;
            
            Storage::delete($path);
            
            $model->image = $fullNewPath;
        }
        $model->save();
        session()->flash('success', 'The machine has been created successfully!');

        return redirect()->route('home');
    }

    public function update(Request $request, $id)
{
    $model = MachinesModels::findOrFail($id);

    $validator = Validator::make($request->all(),[
        'nombre' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'price' => 'required|numeric|min:0',
        'max_capacity_prods' => 'required|integer|min:1',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($validator->fails()) {
        return redirect()->route('editMachine', ['id' => $id])
            ->withErrors($validator)
            ->withInput();
    }

    $model->fill([
        'name' => $request->nombre,
        'description' => $request->descripcion,
        'rent_price' => $request->price,
        'max_capacity_prods' => $request->max_capacity_prods,
        //'image' => $request->imagen,
    ]);

    if ($request->file('image') && $request->file('image')->isValid()) {
        $path = 'machine_imgs'; 
        $image = $request->file('image');
        $nombre = $image->getClientOriginalName();
        $extension = $image->extension();
        $filename = $nombre . '.' . $extension;
        $path = $image->storeAs($path, $filename);
        
        $newPath = 'imgs/machine_images/';
        $image->move($newPath, $filename);
        $fullNewPath = $newPath . $filename;
        
        Storage::delete($path);
        
        $model->image = $fullNewPath;
    }
    $model->save();

    return view('Cigarrete Machines.CigarreteMachinesModel', ['model' => $model])->with('success', '¡La máquina se ha actualizado correctamente!');
}

    public function pago($id, Request $request){
        $request->session()->put('product_id', $id);
        $request->session()->put('tipo_producto', 'maquina');
        $request->session()->put('url', 'CigarreteMachinesModel/'.$id);
        return redirect()->route('paypal.pay');    
    }
}
