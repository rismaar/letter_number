<form action="{{route('sekret.update', [$sekret->id])}}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Klasifikasi</label>
        <select class="form-select" aria-label="Default select example" name="klasifikasi" >
            @foreach ($klasifikasi as $klasi)
                <option value="{{$klasi->klasifikasi_id}}" {{$klasi->klasifikasi_id == $sekret->klasifikasi ? 'selected' : ''}}>
                    {{$klasi->klasifikasi}}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Pemohon</label>
        <input class="form-control" id="recipient-name" name="peminta" value="{{$sekret->peminta}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tertanda</label>
            <select class="form-select" aria-label="Default select example" name="ttd" value="{{$sekret->ttd}}">
            @foreach ($tdsekr as $tds)
                <option value="{{$tds->id}}" @if ($tds->id == $sekret->ttd) selected @endif>
                    {{$tds->ttd_id}}
                </option>
            @endforeach
            </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tanggal</label>
        <input class="form-control" type="date" id="recipient-name" name="tanggal" value="{{$sekret->tanggal}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Nomor Surat</label>
        <input class="form-control" id="recipient-name" name="nomor" value="{{$sekret->nomor}}"></input>
    </div>
</form>