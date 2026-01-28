<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'categories';


    public function products() {
        return $this->hasMany(Product::class);
    }

    public static function getAdminCategories()
    {
        return Category::all();
    }
    public static function getUserCategories()
    {
        return Category::where('id', '!=', 1)->get();
    }
}
