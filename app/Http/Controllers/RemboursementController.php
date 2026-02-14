<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Remboursement;
use App\Models\Credit;
use App\Models\Echeancier;
use App\Traits\JsonResponseTrait;
use DB;

class RemboursementController extends Controller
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
        $remboursement = Remboursement::orderBy('id','desc')->paginate(10); //
        $credit = Credit::latest()->get(); //
        $echeancier = Echeancier::latest()->get();
        return view('back.remboursement', compact('remboursement','credit','echeancier'));
    }

    public function search(Request $request)
    {
        $credit = Credit::latest()->get(); //
        $echeancier = Echeancier::latest()->get();

        $search = $request->input('search'); //

        $remboursement = Remboursement::where(function($query) use ($search){
        $query->where('montant_paye','like',"%{$search}%")
              ->orWhere('mode_paiement','like',"%{$search}%");
        })
        ->orWhereHas('credit', function($query) use ($search) {
            $query->where('montant_accorde','like',"%$search%");
        })
        ->orWhereHas('echeancier', function($query) use ($search) {
            $query->where('montant_principal','like',"%$search%");
        })
        ->paginate(10);

        return view('back.remboursement', compact('remboursement','credit','echeancier','search'));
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
            'credit_id' => 'required',
            'echeance_id' => 'required',
            'montant_paye' => 'required',
            'mode_paiement' => 'required',
        ]); //

        $remboursement = new Remboursement;

        $remboursement->credit_id = $request->input('credit_id');
        $remboursement->echeance_id = $request->input('echeance_id');
        $remboursement->montant_paye = $request->input('montant_paye');
        $remboursement->mode_paiement = $request->input('mode_paiement');
        $remboursement->save();

        return redirect(route('remboursement.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $remboursement = Remboursement::findOrFail($id); //
        return view('back.remboursement', compact('remboursement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $remboursement = Remboursement::findOrFail($id); //
        return view('back.remboursement', compact('remboursement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'credit_id' => 'sometimes|integer',
            'echeance_id' => 'sometimes|integer',
            'montant_paye' => 'sometimes|integer',
            'mode_paiement' => 'sometimes|string',
        ]); //

        DB::update("UPDATE remboursements SET credit_id = ?, echeance_id = ?, montant_paye = ?, mode_paiement = ? WHERE id= ? ",
        [$request->credit_id,$request->echeance_id,$request->montant_paye,$request->mode_paiement,$request->id]);

        return redirect(route('remboursement.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Remboursement::find($id)->delete();
        return redirect(route('remboursement.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
