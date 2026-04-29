<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tdpapu;

class ttdppcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function ttdpapu(){
        $ttdpp = tdpapu::get();
        return view('tdpapu.ttdpapu', ['ttdpp'=>$ttdpp]);
    }

    public function store_ttdpp(Request $request){
        $ttdpp = $request->validate([
            'ttd_id' => ['required'],
            'ttd' => ['required']
        ]);
        tdpapu::create($ttdpp);
        return redirect('/tdpapu/ttdpapu')->with('success', 'data tertanda berhasil ditambah');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function edit(Request $request,$id)
    {
        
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
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $valid = $request->validate([
            'ttd_id'=> 'required',
            'ttd' => 'required'
        ]);
        $ttdp = tdpapu::find($id);
        if(!$ttdp){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $ttdp->update([
            'ttd_id' => $request->input('ttd_id'),
            'ttd' => $request->input('ttd')
        ]);
        return redirect('/tdpapu/ttdpapu')->with(['message'=>'data updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request , $id)
    {
        $data = tdpapu::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/tdpapu/ttdpapu')->with('delete success');
    }
}
