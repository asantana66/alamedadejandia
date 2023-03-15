@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Generación de Rentas por Apartamento') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-{{ session('status-code') ?? 'success'}}" role="alert">
                            {!! nl2br(session('status')) !!}
                        </div>
                    @endif
                    
                    {{ Form::open() }}

                    <div class="mb-3 col-4">
                      <label for="" class="form-label">Desde</label>
                      {!! Form::month('from', old('from'), ['class'=>"form-control", 'placeholder'=>"", 'aria-describedby'=>"helpId-from"]) !!}
                      <small id="helpId-from" class="text-muted">@if($errors->has('from')) {{ $errors->first('from')}} @endif</small>
                    </div>
                    <div class="mb-3 col-4">
                        <label for="" class="form-label">Hasta</label>
                        {!! Form::month('to', old('to'), ['class'=>"form-control", 'placeholder'=>"", 'aria-describedby'=>"helpId-to"]) !!}
                        <small id="helpId-to" class="text-muted">@if($errors->has('to')) {{ $errors->first('to')}} @endif</small>
                    </div>
                    <div class="mb-3 col-4">
                        <label for="" class="form-label">Hasta</label>
                        {!! Form::text('amount', old('amount'), ['class'=>"form-control", 'placeholder'=>"", 'aria-describedby'=>"helpId-amount"]) !!}
                        <small id="helpId-amount" class="text-muted">@if($errors->has('amount')) {{ $errors->first('amount')}} @endif</small>
                    </div>
                    {!! Form::submit('Generar',['class'=>'btn btn-secondary']) !!}
                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
    <ul>
        <li>
            <a href="{{route('rents.generate')}}">Generar rentas según contrato</a>
        </li>
    </ul>
</div>
@endsection