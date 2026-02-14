<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Echeancier;
use App\Models\Credit;
use App\Traits\JsonResponseTrait;
use DB;

class EcheanceController extends Controller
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
        $echeancier = Echeancier::orderBy('id','desc')->paginate(10); //
        $credit = Credit::latest()->get(); //
        return view('back.echeancier', compact('echeancier','credit'));
    }

    public function search(Request $request)
    {
        $credit = Credit::latest()->get(); //

        $search = $request->input('search'); //

        $echeancier = Echeancier::where(function($query) use ($search){
        $query->where('montant_principal','like',"%{$search}%")
              ->orWhere('montant_interet','like',"%{$search}%")
              ->orWhere('montant_total','like',"%{$search}%")
              ->orWhere('status','like',"%{$search}%");
        })
        ->orWhereHas('credit', function($query) use ($search) {
            $query->where('montant_accorde','like',"%$search%");
        })
        ->paginate(10);

        return view('back.echeancier', compact('echeancier','credit','search'));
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
            'montant_principal' => 'required',
            'montant_interet' => 'required',
            'montant_total' => 'required',
            'status' => 'required',
        ]); //

        $echeancier = new Echeancier;

        $echeancier->credit_id = $request->input('credit_id');
        $echeancier->montant_principal = $request->input('montant_principal');
        $echeancier->montant_interet = $request->input('montant_interet');
        $echeancier->montant_total = $request->input('montant_total');
        $echeancier->status = $request->input('status');
        $echeancier->save();

        return redirect(route('echeancier.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $echeancier = Echeancier::findOrFail($id); //
        return view('back.echeancier', compact('echeancier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $echeancier = Echeancier::findOrFail($id); //
        return view('back.echeancier', compact('echeancier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'credit_id' => 'sometimes|integer',
            'montant_principal' => 'sometimes|integer',
            'montant_interet' => 'sometimes|integer',
            'montant_total' => 'sometimes|integer',
            'status' => 'sometimes|string',
        ]); //

        DB::update("UPDATE echeanciers SET credit_id = ?, montant_principal = ?, montant_interet = ?, montant_total = ?, status = ? WHERE id= ? ",
        [$request->credit_id,$request->montant_principal,$request->montant_interet,$request->montant_total,$request->status,$request->id]);

        return redirect(route('echeancier.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Echeancier::find($id)->delete();
        return redirect(route('echeancier.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
