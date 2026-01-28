<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    protected $table = "orders";

    public function orderLines() {
        return $this->hasMany(OrderLine::class);
    }

    public static function getOrdersByUser($value) {
        return Order::where('name', 'like', '%' . $value . '%')->orWhere('email', 'like', '%' . $value . '%')->get();
    }
}