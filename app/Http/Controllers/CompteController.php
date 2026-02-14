<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compte;
use App\Models\Client;
use App\Traits\JsonResponseTrait;
use DB;

class CompteController extends Controller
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
        $compte = Compte::orderBy('id','desc')->paginate(10); //
        $client = Client::latest()->get(); //
        return view('back.compte', compact('compte','client'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function search(Request $request)
    {
        $client = Client::latest()->get(); //

        $search = $request->input('search'); //

        $compte = Compte::where(function($query) use ($search){
        $query->where('numcompte','like',"%{$search}%")
              ->orWhere('type_compte','like',"%{$search}%");
        })
        ->orWhereHas('client', function($query) use ($search) {
            $query->where('name','like',"%$search%");
        })
        ->paginate(10);

        return view('back.compte', compact('compte','client','search'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'numcompte' => 'required',
            'type_compte' => 'required',
            'solde' => 'required',
            'status' => 'required',
        ]); //

        $compte = new Compte;

        $compte->client_id = $request->input('client_id');
        $compte->numcompte = $request->input('numcompte');
        $compte->type_compte = $request->input('type_compte');
        $compte->solde = $request->input('solde');
        $compte->status = $request->input('status');
        $compte->save();

        return redirect(route('compte.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $compte = Compte::findOrFail($id); //
        return view('back.compte', compact('compte'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $compte = Compte::findOrFail($id); //
        return view('back.compte', compact('compte'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'client_id' => 'sometimes|integer',
            'numcompte' => 'sometimes|string',
            'type_compte' => 'sometimes|string',
            'solde' => 'sometimes|integer',
            'status' => 'sometimes|string',
        ]); //

        DB::update("UPDATE comptes set client_id = ?, numcompte = ?, type_compte = ?, solde = ?, status = ? WHERE id= ? ",
        [$request->client_id,$request->numcompte,$request->type_compte,$request->solde,$request->status,$request->id]);

        return redirect(route('compte.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Compte::find($id)->delete();
        return redirect(route('compte.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
