@extends('layouts.app')

@section('content')
<div class="x_content">

  <div class="row justify-content-center">
    <div class="col-md-2   widget widget_tally_box">
        <div class="x_panel">
          <div class="x_title">
            <h2></h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <h1 class="text-center"><span class="fa fa-building fa-2x"></span></h1>
            <hr>
            <a href="{{ route('apartments') }}" class="btn btn-dark btn-block">Apartamentos</a>
          </div>
        </div>
      </div>
    <div class="col-md-2   widget widget_tally_box">
        <div class="x_panel">
          <div class="x_title">
            <h2></h2>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <h1 class="text-center"><span class="fa fa-users fa-2x"></span></h1>
            <hr>
            <a href="{{ route('users') }}" class="btn btn-dark btn-block">Propietarios</a>
          </div>
        </div>
      </div>
</div>
@endsection
