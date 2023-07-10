@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="x_panel">
            <div class="x_title">
                <p class="h2">Generador de facturas</p>
            </div>
            {!! Form::open(['route'=>'bills.generate']) !!}

            <div class="col-6 offset-3">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Introduce los parámetros de generación</h4>
                    </div>
                    <div class="card-body d-flex">
                        <div class="form-group col-6">
                            <label for="">Año</label>
                            {{ Form::select('year', $years,now()->year,['class'=>'form-control']) }}
                            @error('year')
                            <small id="helpId" class="form-text text-danger">{{ $errors->first('year') }}</small>
                            @enderror
                        </div>
                        <div class="form-group col-6">
                            <label for="">Mes</label>
                            {{ Form::select('month', $months, now()->month,['class'=>'form-control']) }}
                            @error('month')
                            <small id="helpId" class="form-text text-danger">{{ $errors->first('month') }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="card-body text-right"><button type="submit" class="btn btn-primary">Submit</button></div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
