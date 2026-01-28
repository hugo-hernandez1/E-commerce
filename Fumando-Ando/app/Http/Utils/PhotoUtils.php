<?php

namespace App\Http\Utils;
use App\Http\Requests\ProductRequests;
use Illuminate\Support\Facades\Storage;
use App\Exceptions\NoPhotoException;
use App\Exceptions\WrongFormatException;

class PhotoUtils
{
    public static function PutProductPhoto(ProductRequests $request, $producto){
        if ($request->hasFile('photo')) {
            // Guardar la imagen si se ha enviado
            if( $request->file('photo')->isValid() ) {
                $path='/product_imgs';
                $name = $request->file('photo')->getFilename();
                $extension = $request->file('photo')->extension();
                $name = $name . '.' . $extension;
                $path = $request->file('photo')->storeAs($path, $name);

                $newpath='imgs/Products';
                $request->file('photo')->move($newpath, $path);
                $newpath=str_replace('product_imgs',$newpath,$path);
                

                $producto->image = $newpath;
                Storage::delete($path);

            }else{
                throw new WrongFormatException('Por favor selecciona un formato válido.');
            }
        }else{
            throw new NoPhotoException('Por favor selecciona una imagen.');     
        }
    }
    
}

