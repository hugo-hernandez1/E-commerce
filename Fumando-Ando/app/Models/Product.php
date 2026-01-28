<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';


    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function users() {
        return $this->belongsToMany(User::class)->withPivot('quantity');;
    }

    public function orderLines() {
        return $this->hasMany(OrderLine::class);
    }

    public function cigarette_machines() {
        return $this->belongsToMany(CigaretteMachine::class);
    }

    public static function scopeFilterByCategories($query, $categories) {
        return $query->whereIn('category_id', $categories);
    }

    public static function scopeFilterByMaxPrice($query, $maxPrice) {
        $column = self::decidePrice();
        return $query->where($column, '<=', $maxPrice);
    }
    public static function orderBy($productos,$order) {
        $column = self::decidePrice();
        if($order=='price_asc'){
            $productos = $productos->orderBy($column, 'asc');
        }
        if($order=='price_desc'){
            $productos = $productos->orderBy($column, 'desc');
        }if($order=='name_asc'){
            $productos = $productos->orderBy('name', 'asc');
        }if($order=='name_desc'){
            $productos = $productos->orderBy('name', 'desc');
        }
        return $productos;
    }

    public static function getProductsByName($query,$name){
        return $query->where('name', 'like', '%'.$name.'%');
    }


    private static function decidePrice() {
        if (Auth::check() && Auth::user()->type == 'PrivateCustomer'){
            return 'privateCustPrice';
            
        } else {
            return 'tobbaconistsPrice';
        }
    }
}
