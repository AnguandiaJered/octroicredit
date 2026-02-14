<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Traits\JsonResponseTrait;
use DB;

class ClientController extends Controller
{
    use JsonResponseTrait;

    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $client = Client::orderBy('id','desc')->paginate(10); //
        return view('back.client', compact('client'));
    }

    public function search(Request $request)
    {
        $search = $request->input('search'); //

        $client = Client::where(function($query) use ($search){
        $query->where('name','like',"%{$search}%")
              ->orWhere('sexe','like',"%{$search}%")
              ->orWhere('datenaiss','like',"%{$search}%")
              ->orWhere('adresse','like',"%{$search}%")
              ->orWhere('phone','like',"%{$search}%")
              ->orWhere('profession','like',"%{$search}%");
        })->paginate(10);

        return view('back.client', compact('client','search'));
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
            'name' => 'required|unique:clients,name',
            'sexe' => 'nullable|string',
            'datenaiss' => 'nullable|string',
            'adresse' => 'nullable|string',
            'phone' => 'nullable|string',
            'profession' => 'nullable|string',
        ]); //

        $client = new Client;

        $client->name = $request->input('name');
        $client->sexe = $request->input('sexe');
        $client->datenaiss = $request->input('datenaiss');
        $client->adresse = $request->input('adresse');
        $client->phone = $request->input('phone');
        $client->profession = $request->input('profession');
        $client->save();

        return redirect(route('client.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $client = Client::findOrFail($id); //
        return view('back.client', compact('client'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $client = Client::findOrFail($id); //
        return view('back.client', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name'=>'sometimes|string',
            'sexe' => 'sometimes|string',
            'datenaiss' => 'sometimes|string',
            'adresse' => 'sometimes|string',
            'phone' => 'sometimes|string',
            'profession' => 'sometimes|string',
        ]); //

        DB::update("UPDATE clients set name = ?, sexe = ?, datenaiss = ?, adresse = ?, phone = ?, profession = ? WHERE id= ? ",
        [$request->name,$request->sexe,$request->datenaiss,$request->adresse,$request->phone,$request->profession,$request->id]);

        return redirect(route('client.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Client::find($id)->delete();
        return redirect(route('client.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
