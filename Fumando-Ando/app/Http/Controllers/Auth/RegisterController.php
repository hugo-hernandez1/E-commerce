<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'country_code' => ['required', 'string', 'max:5'], 
            'phone_number' => ['required', 'string', 'regex:/^\d{9}$/'],
            'address' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'], 
        ]);
        
    }

    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone' => $data['country_code'] . '-' . $data['phone_number'],
            'address' => $data['address'],
            'type' => $data['type'],
        ]);

        if (isset($data['image'])) {
            if($data['image']->isValid()){
                $path = 'user_imgs'; 
                $name = $data['image']->getClientOriginalName();
                $extension = $data['image']->extension();
                $filename = $name . '.' . $extension;
                $path = $data['image']->storeAs($path, $filename);
            
                
                $newPath = 'imgs/profile_images/';
                $data['image']->move($newPath, $path);
                $newPath = str_replace('user_imgs', $newPath, $path);
            
                
                Storage::delete($path);
            
            
                $user->image = $newPath;
                $user->save();
            }else{
                return redirect()->back()->with('error', 'Error when uploading the image. Please try again.');
            }
            
        } 
        
        Auth::login($user);
        return $user;
    }
}
