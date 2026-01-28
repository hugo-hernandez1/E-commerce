<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MachinesModels extends Model
{
    use HasFactory;
    protected $table = 'machines_models';
    protected $fillable = [
        'name',
        'description',
        'rent_price',
        'max_capacity_prods',
        'image',
    ];

    public function cigarette_machines()
    {
        return $this->hasMany(CigaretteMachine::class);
    }
}
