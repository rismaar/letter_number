<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sekret;
use App\Models\klasifikasi;
use App\Models\tdsekret;

class sekretcontroller extends Controller
{
    public function display(){
        return view ('sekret.display', [
            'sekret' => sekret::all(),
            'klasifikasi' => klasifikasi::all(),
            'tdsekr' => tdsekret::all()
        ]);
    }

    public function store(Request $request){
        sekret::create([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        return redirect('/sekret/display')->with('success');
    }

    public function update(Request $request, $id){
        $valid = $request->validate([
            'klasifikasi'=> 'required',
            'tanggal' => 'required',
            'peminta' => 'required',
            'ttd' => 'required',
            'nomor' => 'required'
        ]);
        $sekret = sekret::find($id);
        if(!$sekret){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $sekret->update([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        //return redirect('/sekret/display')->with(['message'=>'data updated successfully']);
    }

    public function destroy(Request $request, $id){
        $data = sekret::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/sekret/display')->with('delete success');
    }

    public function edit($id){
        $model = sekret::find($id);
        return view('sekret.edit', ['sekret' => $model,
            'klasifikasi' => klasifikasi::all(),
            'tdsekr' => tdsekret::all()
        ]);
    }

    public function getData(Request $request)
    {
        $tanggal = $request->tanggal;
        $exp_tanggal = explode('-', $tanggal);
        $tahun_current = date('Y');
        $hari = $exp_tanggal[2];
        $bulan = $exp_tanggal[1];
        $tahun = $exp_tanggal[0];
        if ($tanggal == "" || $request->klasifikasi == "" || $request->ttd == "") {
            return response()->json(['status' => false, 'message' => 'Harap pilih kode tertanda, klasifikasi dan tanggal surat terlebih dahulu']);
        }
        $klasi = klasifikasi::where('klasifikasi_id', $request->klasifikasi)->first();
        $tanda = tdsekret::find($request->ttd);
        $sekret = sekret::whereYear('created_at', $tahun)->orderByDesc('created_at')->first();
        $format_number = $tanda->ttd_id.'/'.$klasi->klasifikasi.'/'.$bulan.'/'.$tahun;
        if ($sekret) {
            $sekret_created_exp = explode(' ', $sekret->created_at);
            $date_created_exp = explode('-', $sekret_created_exp[0]);
            $tahun_created = $date_created_exp[0];
            $nomor = explode('/', $sekret->nomor);
            if ($tahun_current > $tahun_created){
                $nomor[0] = 0;
            }
            $nomor_surat = sprintf('%03d',$nomor[0]+1).'/'.$format_number;
        } else {
            $nomor_surat = '001'.'/'.$format_number;
        }
        return response()->json(['status' => true, 'nomor' => $nomor_surat]);
    }
}
