@extends('layout.app')

@section('content')
@if ((Auth::user()->level == 'user'))
<button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"><i class="fa-solid fa-plus p-1" style="color: #ffffff;"></i>Add</button>
@endif
    <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#reportmod" data-bs-whatever="@mdo"><i class="fa-solid fa-print p-1" style="color: #ffffff;"></i>Print Report</button>
    <div class="container rounded p-3" style="background-color: white; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered ">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Surat Ganis</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/ganis/store" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Klasifikasi</label>
                            <select class="form-select" aria-label="Default select example" name="klasifikasi" id="klasifikasi">
                                @foreach ($klasifikasi as $klasi)
                                    <option value="{{$klasi->id}}">{{$klasi->klasifikasi}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Pemohon</label>
                            <input class="form-control" id="peminta" name="peminta"></input>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Tertanda</label>
                                <select class="form-select" aria-label="Default select example" name="ttd" id="ttd">
                                @foreach ($jenis as $j)
                                    <option value="{{$j->id}}">{{$j->jenis_id}}</option>
                                @endforeach
                                </select>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Tanggal</label>
                            <input class="form-control" type="date" id="tanggal" name="tanggal"></input>
                        </div>
                        <div class="mb-3">
                            <label for="recipient-name" class="col-form-label">Nomor Surat</label>
                            <input class="form-control" id="nomor" name="nomor"></input>
                        </div>
                        <div class="modal-footer">
                            <button type="button" onclick="getLetterNumber()" class="btn btn-success">Ok</button>
                            <input type="submit" class="btn btn-primary mr-5"></input>
                        </div>
                    </form>
                </div>
              </div>
            </div>
        </div>
    
         <table id="datatables" class="table table-striped table-bordered ">
            <thead>
                <tr align="center">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Pemohon</th>
                    <th>Nomor Surat</th>
                    @if ((Auth::user()->level == 'user'))
                    <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody align="center">
                @foreach ( $ganis as $gn )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $gn->tanggal }}</td>
                    <td>{{ $gn->peminta }}</td>
                    <td><b>{{ $gn->nomor }}</b></td>
                    @if ((Auth::user()->level == 'user'))
                      <td>
                        {{-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updModal{{$gn->id}}" data-bs-whatever="@mdo"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i></button> --}}
                        <a href="{{route('ganis.edit', [$gn->id])}}" class="btn btn-primary edit modal-show" title="Edit Ganis"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i></a>
                        <button type="button" href="" data-bs-toggle="modal" data-bs-target="#modalDel{{$gn->id}}" class="btn btn-danger" title="Delete"><i class="fa-solid fa-delete-left" style="color: #ffffff;"></i></button>
                      </td>
                    @endif
                </tr>

          
                <div class="modal fade" id="modalDel{{$gn->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Confirm</h1>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          Do u want delete this data <b>{{$gn->nomor}}</b>?
                        </div>
                        <div class="modal-footer">
                          <form action="{{ route('ganis.destroy', [$gn->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Yes, Enable</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>

                  <div class="modal fade" id="reportmod" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered ">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="exampleModalLabel">Range Tanggal</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <form action="" method="">
                            <div class="mb-3">
                              <label for="recipient-name" class="col-form-label">Dari tanggal...</label>
                              <input class="form-control" type="date" name="tglawal" id="tglawal"></input>
                            </div>
                            <div class="mb-3">
                              <label for="recipient-name" class="col-form-label">Sampai tanggal...</label>
                              <input class="form-control" type="date" name="tglakhir" id="tglakhir"></input>
                            </div>
                            </div class="mb-3">
                              <a href="" onclick="this.href='/print/'+ document.getElementById('tglawal').value + '/' + document.getElementById('tglakhir').value" target="blank" type="submit" class="btn btn-primary mx-5 mb-5">Print</a>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
                
            </tbody>
        </table>
    </div>
    
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('#datatables').DataTable({
        });
    });

    function getLetterNumber() {
      var klasifikasi = $('#klasifikasi').val();
      var ttd = $('#ttd').val();
      var tanggal = $('#tanggal').val();
      $("#nomor").val('');
      $.ajax({
          url: '{{ route('ganis.getData') }}',
          method: 'POST',
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          dataType: 'json',
          data: {
              klasifikasi : klasifikasi,
              ttd : ttd,
              tanggal : tanggal,
          },
          success: (data) => {
            if (data.status) {
              $("#nomor").val(data.nomor);
            } else {
              alert(data.message);
            }
          },
          error: (xhr) => {
              console.log(xhr);
          }
      });
    }

    // $('#tanggal').change(function() {
    //   getLetterNumber();
    // });
</script>
@endpush
