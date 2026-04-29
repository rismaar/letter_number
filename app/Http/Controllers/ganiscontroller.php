<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ganis;
use App\Models\klasifikasi;
use App\Models\jenis;

class ganiscontroller extends Controller
{
    public function display(){
        return view('ganis.display',[
            'ganis' => ganis::all(),
            'klasifikasi' => klasifikasi::all(),
            'jenis' => jenis::all()
        ]);
    }


    public function store(Request $request){
        ganis::create([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        return redirect('/ganis/display')->with('success');
    }


    public function edit($id)
    {
        $model = ganis::find($id);
        return view('ganis.edit', ['ganis' => $model,
        'klasifikasi' => klasifikasi::all(),
        'jenis' => jenis::all()]);
    }

    public function update(Request $request, $id){
        $valid = $request->validate([
            'klasifikasi'=> 'required',
            'tanggal' => 'required',
            'peminta' => 'required',
            'ttd' => 'required',
            'nomor' => 'required'
        ]);
        $ganis = ganis::find($id);
        if(!$ganis){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $ganis->update([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        // return redirect('/ganis/display')->with(['message'=>'data updated successfully']);
    }

    public function destroy($id){
        $data = ganis::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/ganis/display')->with('delete success');
    }

    public function print($tglawal, $tglakhir)
    {
        //dd(["tanggal awal : ".$tglawal, "tanggal akhir : ".$tglakhir]);
        $print = ganis::with('jenis')->whereBetween('tanggal', [$tglawal, $tglakhir]);
        return view('ganis.print');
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
        $tanda = jenis::find($request->ttd);
        $ganis = ganis::whereYear('created_at', $tahun)->orderByDesc('created_at')->first();
        $format_number = $tanda->jenis_id.'/'.$klasi->klasifikasi.'/'.$bulan.'/'.$tahun;
        if ($ganis) {
            $ganis_created_exp = explode(' ', $ganis->created_at);
            $date_created_exp = explode('-', $ganis_created_exp[0]);
            $tahun_created = $date_created_exp[0];
            $nomor = explode('/', $ganis->nomor);
            if ($tahun_current > $tahun_created){
                $nomor[0] = 0;
            }
            $nomor_surat = sprintf('%03d',$nomor[0]+1).'/'.$format_number;
        } else {
            $nomor_surat = '001'.'/'.$format_number;
        }
        return response()->json(['status' => true, 'nomor' => $nomor_surat]);
    }

    public function getDataUpdate(Request $request)
    {
        $tanggal = $request->tanggal;
        $exp_tanggal = explode('-', $tanggal);
        $tahun_current = date('Y');
        $hari = $exp_tanggal[2];
        $bulan = $exp_tanggal[1];
        $tahun = $exp_tanggal[0];
        if ($tanggal == "" || $request->klasifikasi == "" || $request->ttd == "") {
            return response()->json(['status' => false, 'message' => 'Harap pilih jenis, klasifikasi dan tanggal surat terlebih dahulu']);
        }
        $klasi = klasifikasi::where('klasifikasi_id', $request->klasifikasi)->first();
        $tanda = jenis::find($request->ttd);
        $ganis = ganis::where('id', $request->id)->first();
        $format_number = $tanda->jenis_id.'/'.$klasi->klasifikasi.'/'.$bulan.'/'.$tahun;
        if ($ganis) {
            $nomor = explode('/', $ganis->nomor);
            $nomor_surat = $nomor[0].'/'.$format_number;
        } else {
            $nomor_surat = '0001'.'/'.$format_number;
        }
        return response()->json(['status' => true, 'nomor' => $nomor_surat]);
    }
}

