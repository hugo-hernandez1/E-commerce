<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Contracts\Auth\CanResetPassword;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'address', 
        'type', 
        'phone', 
        'image'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function machines()
    {
        return $this->hasMany(CigaretteMachine::class);
    }
    public function products() {
        return $this->belongsToMany(Product::class)->withPivot('quantity');
    }

    public function offers()
    {
        return $this->belongsToMany(Offer::class);
    }

    public function isAdmin()
    {
        return $this->type === 'admin';
    }


    public static function getOrders($user){
        return Order::where('email', $user->email)->get();

    }

    public static function getUserByEmail($email){
        return User::where('email', $email)->first();
    }
    
}
