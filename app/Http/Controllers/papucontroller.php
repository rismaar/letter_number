<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\papu;
use App\Models\klasifikasi;
use App\Models\tdpapu;
use GuzzleHttp\Psr7\Request as Psr7Request;

class papucontroller extends Controller
{
    public function display(){
        return view('papu.display', [
            'papu'=>papu::all(),
            'klasifikasi'=>klasifikasi::all(),
            'ttdpp'=>tdpapu::all()
        ]);
    }

    public function store(Request $request){
        papu::create([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        return redirect('/papu/display')->with('success');
    }

    public function update(Request $request, $id){
        $valid = $request->validate([
            'klasifikasi'=> 'required',
            'tanggal' => 'required',
            'peminta' => 'required',
            'ttd' => 'required',
            'nomor' => 'required'
        ]);
        $papu = papu::find($id);
        if(!$papu){
            return response()->json(['message'=> 'data not found'], 404);
        }
        $papu->update([
            'klasifikasi' => $request->input('klasifikasi'),
            'tanggal' => $request->input('tanggal'),
            'peminta' => $request->input('peminta'),
            'ttd' => $request->input('ttd'),
            'nomor' => $request->input('nomor')
        ]);
        // return redirect('/papu/display')->with(['message'=>'data updated successfully']);
    }

    public function destroy(Request $request, $id){
        $data = papu::find($id);
        if($data){
            $data->delete();
        }
        return redirect('/papu/display')->with('delete success');
    }

    public function edit($id)
    {
        $model = papu::find($id);
        return view('papu.edit', ['papu' => $model,
            'klasifikasi' => klasifikasi::all(),
            'ttdpp' => tdpapu::all()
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
        $tanda = tdpapu::find($request->ttd);
        $papu = papu::whereYear('created_at', $tahun)->orderByDesc('created_at')->first();
        $format_number = $tanda->ttd_id.'/'.$klasi->klasifikasi.'/'.$bulan.'/'.$tahun;
        if ($papu) {
            $papu_created_exp = explode(' ', $papu->created_at);
            $date_created_exp = explode('-', $papu_created_exp[0]);
            $tahun_created = $date_created_exp[0];
            $nomor = explode('/', $papu->nomor);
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
        $tanda = tdpapu::find($request->ttd);
        $papu = papu::where('id', $request->id)->first();
        $format_number = $tanda->ttd_id.'/'.$klasi->klasifikasi.'/'.$bulan.'/'.$tahun;
        if ($papu) {
            $nomor = explode('/', $papu->nomor);
            $nomor_surat = $nomor[0].'/'.$format_number;
        } else {
            $nomor_surat = '0001'.'/'.$format_number;
        }
        return response()->json(['status' => true, 'nomor' => $nomor_surat]);
    }
    
}

