<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tdsekret;

class ttdskrcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function ttdsekr(){
        $ttdskr = tdsekret::get();
        return view('tdsekret.ttdsekr', ['ttdskr'=>$ttdskr]);
    }

    public function store_ttdsekr(Request $request){
        $ttdskr = $request->validate([
            'ttd_id' => ['required'],
            'ttd' => ['required']
        ]);
        tdsekret::create($ttdskr);
        return redirect('/tdsekret/ttdsekr')->with('success', 'data tertanda berhasil ditambah');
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
        //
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
            'ttd_id'=> 'required',
            'ttd' => 'required'
        ]);
        $ttdskr = tdsekret::find($id);
        if(!$ttdskr){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $ttdskr->update([
            'ttd_id' => $request->input('ttd_id'),
            'ttd' => $request->input('ttd')
        ]);
        return redirect('/tdsekret/ttdsekr')->with(['message'=>'data updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $data = tdsekret::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/tdsekret/ttdsekr')->with('delete success');
    }
}
