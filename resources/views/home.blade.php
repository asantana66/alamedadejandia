@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-3">
            <a href="#" class="hide-menu"><<</a>
            <ul>
                <li>
                    <a href="{{route('apartments')}}">Apartamentos</a>
                </li>
                <li>
                    <a href="{{route('rents.generate')}}">Generar rentas según contrato</a>
                </li>
                <li>
                    <a href="{{route('bills.generate')}}">Generar facturas</a>
                </li>
            </ul>
        </div>
        <div class="col">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ __('You are logged in!') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        console.log('Opps!');
        document.querySelector('.hide-menu').addEventListener('click', function(e){
            e.preventDefault();
            console.log('Oppa!',this);
        });
    });
</script>

@endpush
