@extends('layout.app')

@section('content')
    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"><i class="fa-solid fa-plus p-1" style="color: #ffffff;"></i>Add</button>
    <div class="container rounded p-3" style="background-color: white; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
      <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered ">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Kode Tertanda</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="{{route('tdsekret.store_ttdsekr')}}" method="POST">
                @csrf
                <div class="mb-3">
                  <label for="recipient-name" class="col-form-label">Kode Tertanda</label>
                  <input class="form-control" id="recipient-name" name="ttd_id"></input>
                </div>
                <div class="mb-3">
                  <label for="recipient-name" class="col-form-label">Pejabat</label>
                  <input class="form-control" id="recipient-name" name="ttd"></input>
                </div>
                </div>
                    <button type="submit" class="btn btn-primary mx-5 mb-5">Submit</button>
                </div>
              </form>
            
          </div>
        </div>

    <div class="row">
      <div class="col-12">
        
      <table id="datatables" class="table table-striped table-bordered">
        <thead align="center">
            <tr>
                <th>No</th>
                <th>Kode Tertanda</th>
                <th>Pejabat</th>
                @if ((Auth::user()->level == 'admin'))
                  <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody align="center">
            @foreach ($ttdskr as $tsk)
            
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$tsk->ttd_id}}</td>
                <td>{{$tsk->ttd}}</td>
                @if ((Auth::user()->level == 'admin'))
                  <td>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updModal{{$tsk->id}}" data-bs-whatever="@mdo"><i class="fa-solid fa-pen-to-square" style="color: #ffffff;"></i></button>
                    <button type="button" href="" data-bs-toggle="modal" data-bs-target="#modalDel{{$tsk->id}}" class="btn btn-danger"><i class="fa-solid fa-delete-left" style="color: #ffffff;"></i></button>
                  </td>
                @endif
            </tr>
            <div class="modal fade" id="updModal{{$tsk->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered ">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Kode Tertanda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form action="{{route('tdsekret.update',[$tsk->id])}}" method="POST">
                      @csrf
                      @method('PUT')
                      <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Kode Tertanda</label>
                        <input class="form-control" id="recipient-name" name="ttd_id" value="{{$tsk->ttd_id}}"></input>
                      </div>
                      <div class="mb-3">
                        <label for="recipient-name" class="col-form-label">Pejabat</label>
                        <input class="form-control" id="recipient-name" name="ttd" value="{{$tsk->ttd}}"></input>
                      </div>
                      </div>
                          <button type="submit" class="btn btn-primary mx-5 mb-5">Submit</button>
                      </div>
                    </form>
                  
                </div>
              </div>

              <div class="modal fade" id="modalDel{{$tsk->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Confirm</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      Do u want delete this data <b>{{$tsk->ttd_id}}</b>?
                    </div>
                    <div class="modal-footer">
                      <form action="{{route('tdsekret.destroy',[$tsk->id])}}" method="POST">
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
    </div>
    </div>
    
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('#datatables').DataTable({
        });
    });
</script>
@endpush
