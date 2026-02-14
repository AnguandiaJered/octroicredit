<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemandeCredit;
use App\Traits\JsonResponseTrait;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\Auth;
use DB;

class DemandeController extends Controller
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
        $demande = DemandeCredit::orderBy('id','desc')->paginate(10); //
        $client = Client::latest()->get(); //
        $user = User::latest()->get();
        return view('back.demande', compact('demande','client','user'));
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
        $user = User::latest()->get();

        $search = $request->input('search'); //

        $demande = DemandeCredit::where(function($query) use ($search){
        $query->where('montant_demande','like',"%{$search}%")
              ->orWhere('duree_mois','like',"%{$search}%")
              ->orWhere('duree_mois','like',"%{$search}%")
              ->orWhere('taux_interet','like',"%{$search}%")
              ->orWhere('libelle','like',"%{$search}%")
              ->orWhere('status','like',"%{$search}%");
        })
        ->orWhereHas('client', function($query) use ($search) {
            $query->where('name','like',"%$search%");
        })
        ->orWhereHas('user', function($query) use ($search) {
            $query->where('name','like',"%$search%");
        })
        ->paginate(10);

        return view('back.credit', compact('credit','user','client','search'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required',
            'montant_demande' => 'required',
            'duree_mois' => 'required',
            'taux_interet' => 'required',
            'libelle' => 'required',
            'status' => 'required',
        ]); //

        $demande = new DemandeCredit;

        $demande->client_id = $request->input('client_id');
        $demande->montant_demande = $request->input('montant_demande');
        $demande->duree_mois = $request->input('duree_mois');
        $demande->taux_interet = $request->input('taux_interet');
        $demande->libelle = $request->input('libelle');
        $demande->status = $request->input('status');
        $demande->author_id = Auth::user()->id;
        $demande->save();

        return redirect(route('demande.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $demande = DemandeCredit::findOrFail($id); //
        return view('back.demande', compact('demande'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $demande = DemandeCredit::findOrFail($id); //
        return view('back.demande', compact('demande'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'client_id' => 'sometimes|integer',
            'montant_demande' => 'sometimes|integer',
            'duree_mois' => 'sometimes|integer',
            'taux_interet' => 'sometimes|integer',
            'libelle' => 'sometimes|string',
            'status' => 'sometimes|string',
        ]); //

        DB::update("UPDATE demande_credits SET client_id = ?, montant_demande = ?, duree_mois = ?, taux_interet = ?, libelle = ?, status = ?, author_id = ? WHERE id= ? ",
        [$request->client_id,$request->montant_demande,$request->duree_mois,$request->taux_interet,$request->libelle,$request->status,Auth::user()->id,$request->id]);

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
        DemandeCredit::find($id)->delete();
        return redirect(route('demande.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
