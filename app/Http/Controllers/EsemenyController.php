<?php

namespace App\Http\Controllers;

use App\Models\Esemeny;
use App\Http\Requests\StoreEsemenyRequest;
use App\Http\Requests\UpdateEsemenyRequest;
use Illuminate\Http\Request;

class EsemenyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Esemeny::with('kategoria')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEsemenyRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Esemeny $esemeny)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $esemeny = Esemeny::findOrFail($id);
        $esemeny ->update($request->all());
        return response()->json($esemeny);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Esemeny::findOrFail($id)->delete();
        return response()->json(['message'=>'Esemény törölve!']);
    }
}
