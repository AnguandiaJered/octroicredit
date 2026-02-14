<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Traits\JsonResponseTrait;

class LoginController extends Controller
{
    use JsonResponseTrait;

    /**
     * Display a listing of the resource.
     */

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'sometimes|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'nullable|string'
        ]);

            $user = new User;
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = bcrypt($request->input('password'));
            $user->role = $request->input('role');
            $user->save();

        return view('back.login');
    }

    public function login(Request $request)
    {
        if(Auth::attempt(['email'=>$request->email,'password'=>$request->password]))
        {
            return redirect(route('home'))->with([
                'message' => 'Vous etes bien connecté sur notre app.!',
                'alert-type' => 'success',
            ]);
        }
        return view('back.login');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flush();

        return view('back.logout');
    }

    public function signup()
    {
        return view('back.register');
    }

    public function signin()
    {
        return view('back.login');
    }
}
