<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategoriesServices {
    public static function deleteCategory($category) {
        DB::beginTransaction();
        try{
            $unclassifiedCategory = Category::where('name', 'Unclassified')->first();
            $category->products()->update(['category_id' => $unclassifiedCategory->id]);
            $category->delete();
            DB::commit();
            return true;
        }catch (\Exception $e) {
            DB::rollBack();
            return null;
        }


    }

}