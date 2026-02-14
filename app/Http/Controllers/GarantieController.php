<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Garantie;
use App\Models\DemandeCredit;
use App\Traits\JsonResponseTrait;
use DB;

class GarantieController extends Controller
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
        $garantie = Garantie::orderBy('id','desc')->paginate(10); //
        $demande = DemandeCredit::latest()->get(); //
        return view('back.garantie', compact('garantie','demande'));
    }

    public function search(Request $request)
    {
        $demande = DemandeCredit::latest()->get(); //

        $search = $request->input('search'); //

        $garantie = Garantie::where(function($query) use ($search){
        $query->where('type_garantie','like',"%{$search}%")
              ->orWhere('valeur_estimee','like',"%{$search}%")
              ->orWhere('description','like',"%{$search}%");
        })
        ->orWhereHas('demande', function($query) use ($search) {
            $query->where('montant_demande','like',"%$search%");
        })
        ->paginate(10);

        return view('back.garantie', compact('garantie','demande','search'));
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
            'demande_id' => 'required',
            'type_garantie' => 'required',
            'valeur_estimee' => 'required',
            'description' => 'required',
        ]); //

        $garantie = new Garantie;

        $garantie->demande_id = $request->input('demande_id');
        $garantie->type_garantie = $request->input('type_garantie');
        $garantie->valeur_estimee = $request->input('valeur_estimee');
        $garantie->description = $request->input('description');
        $garantie->save();

        return redirect(route('garantie.index'))->with([
            'message' => 'Successfully saved.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $garantie = Garantie::findOrFail($id); //
        return view('back.garantie', compact('garantie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $garantie = Garantie::findOrFail($id); //
        return view('back.garantie', compact('garantie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'demande_id' => 'sometimes|integer',
            'type_garantie' => 'sometimes|string',
            'valeur_estimee' => 'sometimes|integer',
            'description' => 'sometimes|string',
        ]); //

        DB::update("UPDATE garanties SET demande_id = ?, type_garantie = ?, valeur_estimee = ?, description = ? WHERE id= ? ",
        [$request->demande_id,$request->type_garantie,$request->valeur_estimee,$request->description,$request->id]);

        return redirect(route('garantie.index'))->with([
            'message' => 'Successfully updated.!',
            'alert-type' => 'success',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Garantie::find($id)->delete();
        return redirect(route('garantie.index'))->with([
            'message' => 'Successfully deleted.!',
            'alert-type' => 'success',
        ]); //
    }
}
