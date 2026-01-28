<?php

namespace App\Http\Requests;
use App\Models\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class ProductRequests extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $this->registerCategoryRule(); // Registra la regla de validación personalizada
        return [
            'nombre' => 'required|string',
            'descripcion' => 'required|string',
            'stock' => 'required|numeric|min:0',
            'pricePrivCust' => 'required|numeric|min:0',
            'priceTabacco' => 'required|numeric|min:0',
            'category' => 'required|string|valid_category', // Usar la regla de validación personalizada
            'photo' => 'image|mimes:jpeg,png|max:2048', // Validación para la imagen
        ];
    }

    public function registerCategoryRule(){
        Validator::extend('valid_category', function ($attribute, $value, $parameters, $validator) {
            // Aquí puedes implementar la lógica para validar que $value sea una categoría válida
            // Por ejemplo, podrías verificar si $value existe en una tabla de categorías en tu base de datos
            // Si $value es una categoría válida, devuelve true; de lo contrario, devuelve false

            // Ejemplo de validación: verifica si la categoría existe en una tabla de categorías
            return Category::where('id', $value)->exists();
        });
    }
}