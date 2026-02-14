<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penalite;
use App\Models\Credit;
use App\Traits\JsonResponseTrait;
use DB;

class PenaliteController extends Controller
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
        $penalite = Penalite::orderBy('id','desc')->paginate(10); //
        $credit = Credit::latest()->get(); //
        return view('back.penalite', compact('penalite','credit'));
    }

    public function search(Request $request)
    {
        $credit = Credit::latest()->get(); //

        $search = $request->input('search'); //

        $penalite = Penalite::where(function($query) use ($search){
        $query->where('montant','like',"%{$search}%")
              ->orWhere('motif','like',"%{$search}%");
        })
        ->orWhereHas('credit', function($query) use ($search) {
            $query->where('montant_accorde','like',"%$search%");
        })
        ->paginate(10);

        return view('back.penalite', compact('penalite','credit','search'));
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
            'montant' => 'required',
            'motif' => 'required',
            'credit_id' => 'required',
        ]); //

        $penalite = new Penalite;

        $penalite->montant = $request->input('montant');
        $penalite->motif = $request->input('motif');
        $penalite->credit_id = $request->input('credit_id');
        $penalite->save();

        return redirect(route('penalite.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $penalite = Penalite::findOrFail($id); //
        return view('back.penalite', compact('penalite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $penalite = Penalite::findOrFail($id); //
        return view('back.penalite', compact('penalite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'montant' => 'sometimes|integer',
            'motif' => 'sometimes|string',
            'credit_id' => 'sometimes|integer',
        ]); //

        DB::update("UPDATE penalites SET montant = ?, motif = ?, credit_id = ? WHERE id= ? ",
        [$request->montant,$request->motif,$request->credit_id,$request->id]);

        return redirect(route('penalite.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Penalite::find($id)->delete();
        return redirect(route('penalite.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
