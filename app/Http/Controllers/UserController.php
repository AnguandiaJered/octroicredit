<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Traits\JsonResponseTrait;
use DB;

class UserController extends Controller
{
    use JsonResponseTrait;

    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = User::latest()->paginate(5);
        return view('back.users', compact('user'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search'); //

        $user = User::where(function($query) use ($search){
        $query->where('name','like',"%{$search}%")
              ->orWhere('email','like',"%{$search}%")
              ->orWhere('role','like',"%{$search}%");
        })->paginate(10);

        return view('back.users', compact('user','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
      public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'sometimes|email|unique:users',
            'password' => 'required|min:6',
            'role'=>'nullable|string',
        ]);

            $user = new User;
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = bcrypt($request->input('password'));
            $user->role = $request->input('role');
            $user->save();

            return redirect(route('users.index'))->with([
                'message' => 'Création compte réussi.!',
                'alert-type' => 'success',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return view('back.users', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('back.users', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {

        $request->validate([
            'name' => 'sometimes|string',
            'email' => 'sometimes|email',
            'password' => 'sometimes|string',
            'role'=>'nullable|string',
        ]);

        DB::update("UPDATE users set name = ?, email = ?, password = ?, role = ? WHERE id= ? ", [$request->name,$request->email,\bcrypt($request->password),$request->role,$request->id]);

        return redirect(route('users.index'))->with([
            'message' => 'Modification compte réussi.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        return redirect(route('users.index'))->with([
            'message' => 'Suppression compte réussi.!',
            'alert-type' => 'success',
        ]);
    }
}
