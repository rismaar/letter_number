<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\dirjen;

class dirjenController extends Controller
{
    public function display(){
        return view('dirjen.display',[
            'dirjen' => dirjen::all()
        ]);
    }

    public function create(){
        return view('dirjen.create');
    }

    public function store(Request $request){
        $dirjen = new dirjen;
        $dirjen->klasifikasi = $request->input('klasifikasi');
        $dirjen->pemohon = $request->input('pemohon');
        $dirjen->tertanda = $request->input('tertanda');
        $dirjen->nomor = $request->input('nomor');

        return redirect('/dirjen/display')->with('penomoran success!');
    }
}
