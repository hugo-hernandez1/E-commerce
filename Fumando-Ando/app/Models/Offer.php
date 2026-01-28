<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;
    protected $fillable = ['discount', 'boughtProdNeeded'];


    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public static function getBiggestOffer($products_bought){
        $offer = Offer::where('boughtProdNeeded', '<=', $products_bought)
            ->orderBy('discount', 'desc')
            ->first();   
        return $offer;
    }

    public static function getUsersWithName($query,$username){
        $userIds = User::where('name', 'like', '%' . $username . '%')
                   ->orWhere('email', 'like', '%' . $username . '%')
                   ->pluck('id');

        
        $users= $query->users()->whereIn('user_id', $userIds);
        return $users;
    }
}
