@extends('layout.app')

@section('content')
<div class="cont row p-5">
  <div class="col-sm-4 p-2">
    <div class="card" style="background-color: #EBE76C;">
      <div class="card-body">
        <h2 class="card-title"><i class="fa-solid fa-envelope-open-text fa-lg mx-1" style="color: #000000;"></i>Dit.Ganis</h2>
        <p class="card-text">Direktorat Pembinaan Tenaga Teknis Peradilan Umum</p>
        <a href="{{route('ganis.display')}}" class="btn" type="button">See Detail</a>
      </div>
    </div>
  </div>
  <div class="col-sm-4 p-2">
    <div class="card" style="background-color: #164B60; color: white;">
      <div class="card-body">
        <h2 class="card-title"><i class="fa-solid fa-envelope-open-text fa-lg mx-1" style="color: #ffffff;"></i>Dit.PaPu</h2>
        <p class="card-text">Direktorat Pembinaan Administrasi Peradilan Umum</p>
        <a href="{{route('papu.display')}}" class="btn" type="button">See Detail</a>
      </div>
    </div>
  </div>
  <div class="col-sm-4 p-2">
    <div class="card" style="background-color: #57375D; color: white;">
      <div class="card-body">
        <h2 class="card-title"><i class="fa-solid fa-envelope-open-text fa-lg mx-1" style="color: #ffffff;"></i>Sekretariat</h2>
        <p class="card-text">Sekretariat Direktorat Jenderal Badan Peradilan Umum</p>
        <a href="{{route('sekret.display')}}" class="btn" type="button">See Detail</a>
      </div>
    </div>
  </div>
</div>
@endsection