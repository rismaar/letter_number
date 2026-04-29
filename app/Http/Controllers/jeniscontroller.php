<?php

namespace App\Http\Controllers;

use App\Models\jenis;
use Illuminate\Http\Request;

class jeniscontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    

    /**
     * Show the form for creating a new resource.
     */
    

    /**
     * Store a newly created resource in storage.
     */
    public function store_ttdgn(Request $request)
    {
        $ttdgn = $request->validate([
            'jenis_id' => ['required'],
            'jenis' => ['required']
        ]);
        jenis::create($ttdgn);
        return redirect('/jenis/ttdganis')->with('success','data jenis surat berhasil ditambah');
    }

    public function ttdganis(){
        $ttdgns = jenis::get();
        return view('jenis.ttdganis', ['ttdgns'=>$ttdgns]);
    }

    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $valid = $request->validate([
            'jenis_id'=> 'required',
            'jenis' => 'required'
        ]);
        $ttdgns = jenis::find($id);
        if(!$ttdgns){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $ttdgns->update([
            'jenis_id' => $request->input('jenis_id'),
            'jenis' => $request->input('jenis')
        ]);
        return redirect('/jenis/ttdganis')->with(['message'=>'data updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $data = jenis::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/jenis/ttdganis')->with('delete success');
    }
}
