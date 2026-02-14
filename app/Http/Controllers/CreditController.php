<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credit;
use App\Models\Client;
use App\Models\Compte;
use App\Traits\JsonResponseTrait;
use DB;

class CreditController extends Controller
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
        $credit = Credit::orderBy('id','desc')->paginate(10); //
        $client = Client::latest()->get(); //
        $compte = Compte::latest()->get();
        return view('back.credit', compact('credit','client','compte'));
    }

    public function search(Request $request)
    {
        $client = Client::latest()->get(); //
        $compte = Compte::latest()->get();

        $search = $request->input('search'); //

        $credit = Credit::where(function($query) use ($search){
        $query->where('montant_accorde','like',"%{$search}%")
              ->orWhere('taux_interet','like',"%{$search}%")
              ->orWhere('duree_mois','like',"%{$search}%")
              ->orWhere('date_debut','like',"%{$search}%")
              ->orWhere('date_fin','like',"%{$search}%")
              ->orWhere('status','like',"%{$search}%");
        })
        ->orWhereHas('client', function($query) use ($search) {
            $query->where('name','like',"%$search%");
        })
        ->orWhereHas('compte', function($query) use ($search) {
            $query->where('numcompte','like',"%$search%");
        })
        ->paginate(10);

        return view('back.credit', compact('credit','compte','client','search'));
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
            'client_id' => 'required',
            'compte_id' => 'required',
            'montant_accorde' => 'required',
            'taux_interet' => 'required',
            'duree_mois' => 'required',
            'date_debut' => 'required',
            'date_fin' => 'required',
            'status' => 'required',
        ]); //

        $credit = new Credit;

        $credit->client_id = $request->input('client_id');
        $credit->compte_id = $request->input('compte_id');
        $credit->montant_accorde = $request->input('montant_accorde');
        $credit->taux_interet = $request->input('taux_interet');
        $credit->duree_mois = $request->input('duree_mois');
        $credit->date_debut = $request->input('date_debut');
        $credit->date_fin = $request->input('date_fin');
        $credit->status = $request->input('status');
        $credit->save();

        return redirect(route('credit.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $credit = Credit::findOrFail($id); //
        return view('back.credit', compact('credit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $credit = Credit::findOrFail($id); //
        return view('back.credit', compact('credit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'client_id' => 'sometimes|integer',
            'compte_id' => 'sometimes|integer',
            'montant_accorde' => 'sometimes|integer',
            'taux_interet' => 'sometimes|integer',
            'duree_mois' => 'sometimes|integer',
            'date_debut' => 'sometimes|string',
            'date_fin' => 'sometimes|string',
            'status' => 'sometimes|string',
        ]); //

        DB::update("UPDATE credits SET client_id= ?, compte_id = ?, montant_accorde = ?, taux_interet = ?, duree_mois = ?, date_debut = ?, date_fin = ?, status= ? WHERE id= ? ",
        [$request->client_id,$request->compte_id,$request->montant_accorde,$request->taux_interet,$request->duree_mois,$request->date_debut,$request->date_fin,$request->status,$request->id]);

        return redirect(route('credit.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Credit::find($id)->delete();
        return redirect(route('credit.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
