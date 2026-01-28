<?php

namespace App\Http\Utils;
use App\Models\Category;
use App\Http\Middleware\Admin;

class URLUtils
{
    public static function getParameters($request){
        $categorias = Category::all();
        $categoriaIds = [];
        
        $conts = $categorias->pluck('id')->toArray();
        $maxPrice = $request->input('max_price');
        $newUrl = false;
        foreach ($conts as $cont) {
            $categoriaId = $request->input('cat'.$cont);
            if ($categoriaId) {
                if (!is_numeric($categoriaId) || $categoriaId!=$cont) {

                    // Eliminar la consulta de la categoría si no es un número
                    $request->query->remove('cat'.$cont);
                    $newUrl = true;
                    continue;
                }else{
                    $categoriaIds[] = $categoriaId;
                }
                
            }
        }
        $order=$request->input('order_by');
        $name=$request->input('name');

        return ['categoriaIds'=>$categoriaIds,'maxPrice'=>$maxPrice,'order'=>$order,'name'=>$name,'newUrl'=>$newUrl];

    }


    public static function deletCat1($request,$categoriaIds){
        $newUrl =null;
        if (in_array(1, $categoriaIds)) {
            
            try{
                if (!Admin::isAdmin()) {
                    $categoriaIds = array_diff($categoriaIds, [1]);
                    $newUrl = $request->url();
                    $newUrl = $newUrl . '?' . http_build_query($request->query());
                }
            }catch(\Exception $e){
                $request->query->remove('cat1');
                
                $newUrl = $request->url();
                $newUrl = $newUrl . '?' . http_build_query($request->query());

                
            }finally{
                return $newUrl;
            }
        }
        return $newUrl;
    }


    public static function deletePage($request){
        $newUrl = $request->url();
        $request->query->remove('page');
        $newUrl = $newUrl . '?' . http_build_query($request->query());
        return $newUrl;
    }
    
    public static function getOrdersParameters($request){
        return 
        [
            'user'=>$request->input('user'), 
            'dateFrom'=>$request->input('dateFrom'),
            'dateTo'=>$request->input('dateTo'),
            'status'=>$request->input('status')
        ];
    }

}

