<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequests;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class EditController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function mostrarFormularioEditar()
    {
        $user = Auth::user();
        return view('auth.edit', ['user' => $user]);
    }

    public function actualizarPerfil(UserRequests $request)
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId);



        $user->fill([
            'name' => $request->name,
            'phone' => $request->country_code . '-' . $request->phone_number,
            'address' => $request->address,
            'type' => $request->type,
        ]);

        if ($request->file('image') && $request->file('image')->isValid()) {
            $path = 'user_imgs';
            $image = $request->file('image');
            $name = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $image->extension();
            $filename = $name . '.' . $extension;
            $path = $image->storeAs($path, $filename);

            $newPath = 'imgs/profile_images/';
            $image->move(public_path($newPath), $filename);
            $fullNewPath = $newPath . $filename;

            Storage::delete($path);

            $user->image = $fullNewPath;
        }

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect('/')->with('success', 'Profile updated successfully');
    }

    public function eliminarPerfil()
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId);

        $user->delete();
        Auth::logout();
        return redirect('/')->with('success', 'Your profile has been deleted successfully.');
    }
}
