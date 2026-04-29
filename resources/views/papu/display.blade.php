@extends('layout.app')
@section('content')
    @if ((Auth::user()->level == 'user'))
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"><i class="fa-solid fa-plus p-1" style="color: #ffffff;"></i>Add</button>
    @endif
    <button type="button" class="btn btn-success mb-3"><i class="fa-solid fa-print p-1" style="color: #ffffff;"></i>Print Report</button>
    <div class="container rounded p-4" style="background-color: white; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered ">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Surat PaPu</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <form action="/papu/store" method="POST">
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
                            @foreach ($ttdpp as $tdp)
                                <option value="{{$tdp->id}}">{{$tdp->ttd_id}}</option>
                            @endforeach
                        </select>
                      </div>
                      <div class="mb-3">
                        <label for="tanggal" class="col-form-label">Tanggal</label>
                        <input class="form-control" type="date" id="tanggal" name="tanggal"></input>
                      </div>
                      <div class="mb-3">
                        <label for="nomor" class="col-form-label">Nomor Surat</label>
                        <input class="form-control" id="nomor" name="nomor"></input>
                      </div>
                      <div class="modal-footer">
                        <button type="button" onclick="getLetterNumber()" class="btn btn-success">Ok</button>
                        <input type="submit" class="btn btn-primary"></input>
                      </div>
                  </form>
                </div>
                
              </div>
            </div>
          </div>
    
      <table id="datatables" class="table table-striped table-bordered">
        <thead>
            <tr>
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
            @foreach ( $papu as $p )
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->tanggal }}</td>
                    <td>{{ $p->peminta }}</td>
                    <td><b>{{ $p->nomor }}</b></td>
                    @if ((Auth::user()->level == 'user'))
                      <td>
                        <a href="{{ route('papu.edit', [$p->id]) }}" class="btn btn-primary edit modal-show" title="Edit"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i></a>
                        <button type="button" href="" data-bs-toggle="modal" data-bs-target="#modalDel{{$p->id}}" class="btn btn-danger" title="Delete"><i class="fa-solid fa-delete-left" style="color: #ffffff;"></i></button>
                      </td>
                    @endif
                </tr>

                <div class="modal fade" id="updModal{{$p->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered ">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Update Surat Papu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <form action="{{ route('papu.update', [$p->id]) }}" method="POST">
                              @csrf
                              @method('PUT')
                              <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Klasifikasi</label>
                                  <select class="form-select" aria-label="Default select example" name="klasifikasi" >
                                      @foreach ($klasifikasi as $klasi)
                                          <option value="{{$klasi->klasifikasi_id == $klasi->id ? 'selcted' : ''}}" >
                                              {{$klasi->klasifikasi}}
                                          </option>
                                      @endforeach
                                  </select>
                              </div>
                              <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Pemohon</label>
                                  <input class="form-control" id="recipient-name" name="peminta" value="{{$p->peminta}}"></input>
                              </div>
                              <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Tertanda</label>
                                      <select class="form-select" aria-label="Default select example" name="ttd" value="{{$p->ttd}}">
                                      @foreach ($ttdpp as $tdp)
                                          <option value="{{$tdp->id}}" @if ($tdp->id == $p->ttd_id) selected @endif>
                                              {{$tdp->ttd_id}}
                                          </option>
                                      @endforeach
                                      </select>
                              </div>
                              <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Tanggal</label>
                                  <input class="form-control" type="date" id="recipient-name" name="tanggal" value="{{$p->tanggal}}"></input>
                              </div>
                              <div class="mb-3">
                                  <label for="recipient-name" class="col-form-label">Nomor Surat</label>
                                  <input class="form-control" id="recipient-name" name="nomor" value="{{$p->nomor}}"></input>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" onclick="" class="btn btn-success">Ok</button>
                                  <input type="submit" class="btn btn-primary mr-5"></input>
                              </div>
                          </form>
                      </div>
                    </div>
                  </div>
              </div>

              <div class="modal fade" id="modalDel{{$p->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Confirm</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      Do u want delete this data <b>{{$p->nomor}}</b>?
                    </div>
                    <div class="modal-footer">
                      <form action="{{ route('papu.destroy', [$p->id]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Yes, Enable</button>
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

    
    function getLetterNumber() 
    {
      var klasifikasi = $('#klasifikasi').val();
      var ttd = $('#ttd').val();
      var tanggal = $('#tanggal').val();
      $("#nomor").val('');
      $.ajax({
          url: '{{ route('papu.getData') }}',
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
</script>
@endpush