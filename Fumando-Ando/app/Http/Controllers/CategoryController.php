<?php

namespace App\Http\Controllers;
use App\Models\MachinesModels;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Profile;
use App\Models\CigaretteMachine;
use App\Models\Product;
use App\Models\Category;
use App\Services\CategoriesServices;
use Mockery\Undefined;

class CategoryController extends Controller
{

    public function showCategories(){
        $categories = Category::where('name', '!=', 'Unclassified')->get();
        return view('Categories.ShowCategories', ['categories' => $categories]);
    }

    public function nameExists($name){
        $category = Category::where('name', $name)->first();
        if ($category) {
            return true;
        }
        return false;
    }


    public function addCategory(Request $request){
        $nombre= $request->input('nombre');
        if($this->nameExists($nombre)){
            session()->flash('error', 'The category already exists.');
            return redirect()->route('categories');
        }
        $category = new Category();
        $category->name = $nombre;
        $category->save();
        session()->flash('success', 'Category added successfully.');
        return redirect()->route('categories');
    }

    public function deleteCategory(Request $request,$id){
        // Buscar la categoría por su ID
        // $id= $request->input('id');
        $category = Category::find($id);
        $ok=CategoriesServices::deleteCategory($category);
        // Verificar si la categoría existe
        if (!$ok) {
            return redirect()->back()->with('error', 'Category not found');
        }
        // Redirigir al usuario a la página anterior con un mensaje de éxito
        return redirect()->back()->with('success', 'Category deleted successfully');

    }

    public function editCategory(Request $request,$id){
        $name='nuevoNombre'.$id;
        $newName=$request->input($name);

        if($this->nameExists($newName)){
            session()->flash('error', 'The category already exists.');
            return redirect()->route('categories');
        }

        $category = Category::find($id);
        // Verificar si la categoría existe
        if (!$category) {
            return redirect()->back()->with('error', 'Category not found');
        }
        

        // Actualizar el nombre de la categoría
        $category->name = $newName;
        $category->save();

        // Redirigir al usuario a la página anterior con un mensaje de éxito
        return redirect()->back()->with('success', 'Category updated successfully');
    }

}
