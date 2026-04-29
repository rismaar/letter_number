<form action="{{route('papu.update', [$papu->id])}}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Klasifikasi</label>
        <select class="form-select" aria-label="Default select example" name="klasifikasi" >
            @foreach ($klasifikasi as $klasi)
                <option value="{{$klasi->klasifikasi_id}}" {{$klasi->klasifikasi_id == $papu->klasifikasi ? 'selected' : ''}}>
                    {{$klasi->klasifikasi}}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Pemohon</label>
        <input class="form-control" id="recipient-name" name="peminta" value="{{$papu->peminta}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tertanda</label>
            <select class="form-select" aria-label="Default select example" name="ttd" value="{{$papu->ttd}}">
            @foreach ($ttdpp as $tdp)
                <option value="{{$tdp->id}}" @if ($tdp->id == $papu->ttd) selected @endif>
                    {{$tdp->ttd_id}}
                </option>
            @endforeach
            </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tanggal</label>
        <input class="form-control" type="date" id="recipient-name" name="tanggal" value="{{$papu->tanggal}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Nomor Surat</label>
        <input class="form-control" id="recipient-name" name="nomor" value="{{$papu->nomor}}"></input>
    </div>
</form>

<script>
    function getLetterNumberUpdate() {
      var klasifikasi = $('#klasifikasi_edit').val();
      var ttd = $('#ttd_edit').val();
      var tanggal = $('#tanggal_edit').val();
      $("#nomor_edit").val('');
      $.ajax({
          url: '{{ route('papu.getDataUpdate') }}',
          method: 'POST',
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: 'json',
          data: {
              id : '{{ $papu->id }}',
              klasifikasi : klasifikasi,
              ttd : ttd,
              tanggal : tanggal,
          },
          success: (data) => {
            if (data.status) {
              $("#nomor_edit").val(data.nomor);
            } else {
              alert(data.message);
            }
          },
          error: (xhr) => {
              console.log(xhr);
          }
      });
    }

    $('#tanggal_edit').change(function() {
        getLetterNumberUpdate();
    });

    
    $('#klasifikasi_edit').change(function() {
        getLetterNumberUpdate();
    });

    
    $('#ttd_edit').change(function() {
        getLetterNumberUpdate();
    });
</script>