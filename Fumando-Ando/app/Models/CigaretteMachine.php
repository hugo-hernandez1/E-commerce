<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CigaretteMachine extends Model
{
    use HasFactory;
    protected $table = 'cigarette_machines';
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function machines_model(){
        return $this->belongsTo(MachinesModels::class);
    }
    public function products(){
        return $this->belongsToMany(Product::class);
    }

    public static function getMachinesByUser($query,$username){
        $userIds = User::where('name', 'like', '%' . $username . '%')
                   ->orWhere('email', 'like', '%' . $username . '%')
                   ->pluck('id');

        // Obtener las máquinas que tienen alguno de los IDs de usuario encontrados
        $machines = $query->whereIn('user_id', $userIds);
        return $machines;
    }


}
