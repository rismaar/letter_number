<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\klasifikasi;

class klasicontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function display()
    {
        return view('klasifikasi.display', [
            'klasifikasi' => klasifikasi::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store_klasi(Request $request)
    {
        $klasi = $request->validate([
            'klasifikasi_id' => ['required'],
            'klasifikasi' => ['required']
        ]);
        klasifikasi::create($klasi);
        return redirect('/klasifikasi/display')->with('success','data jenis surat berhasil ditambah');
    }

    public function klasifikasi(){
        $klasi = klasifikasi::get();
        return view('klasifikasi.display', ['klasi'=>$klasi]);
    }

    public function reportkl(){
        $reportkl = klasifikasi::get();
        return view('klasifikasi.display',compact('reportkl'));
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
            'klasifikasi_id'=> 'required',
            'klasifikasi' => 'required'
        ]);
        $klasi = klasifikasi::find($id);
        if(!$klasi){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $klasi->update([
            'klasifikasi_id' => $request->input('klasifikasi_id'),
            'klasifikasi' => $request->input('klasifikasi')
        ]);
        return redirect('/klasifikasi/display')->with(['message'=>'data updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $data = klasifikasi::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/klasifikasi/display')->with('delete success');
    }
}
