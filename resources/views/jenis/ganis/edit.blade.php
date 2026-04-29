
<form action="{{ route('ganis.update', [$ganis->id]) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Klasifikasi</label>
        <select class="form-select" aria-label="Default select example" id="klasifikasi_edit" name="klasifikasi" >
            @foreach ($klasifikasi as $klasi)
                <option value="{{$klasi->klasifikasi_id}}" {{$klasi->klasifikasi_id == $ganis->klasifikasi ? 'selected' : ''}}>
                    {{$klasi->klasifikasi}}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Pemohon</label>
        <input class="form-control" id="recipient-name" name="peminta" id="peminta_edit" value="{{$ganis->peminta}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tertanda</label>
            <select class="form-select" aria-label="Default select example" id="ttd_edit" name="ttd" value="{{$ganis->ttd}}">
            @foreach ($jenis as $j)
                <option value="{{$j->id}}" @if ($j->id == $ganis->ttd) selected @endif>
                    {{$j->jenis_id}}
                </option>
            @endforeach
            </select>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Tanggal</label>
        <input class="form-control" type="date" id="tanggal_edit" name="tanggal" value="{{$ganis->tanggal}}"></input>
    </div>
    <div class="mb-3">
        <label for="recipient-name" class="col-form-label">Nomor Surat</label>
        <input class="form-control" id="nomor_edit" name="nomor" value="{{$ganis->nomor}}"></input>
    </div>
</form>


<script>
    function getLetterNumberUpdate() {
      var klasifikasi = $('#klasifikasi_edit').val();
      var ttd = $('#ttd_edit').val();
      var tanggal = $('#tanggal_edit').val();
      $("#nomor_edit").val('');
      $.ajax({
          url: '{{ route('ganis.getDataUpdate') }}',
          method: 'POST',
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: 'json',
          data: {
              id : '{{ $ganis->id }}',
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