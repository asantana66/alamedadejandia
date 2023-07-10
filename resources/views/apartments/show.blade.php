@extends('layouts.app')

@section('content')
<div class="container">
    <div class="x_panel">
        <div class="x_title">
            <p class="h2">Apartamento {{$apartment->id}}</p>
            <p class="h3">Listado de propietarios</p>
        </div>
        <div class="table-responsive">
            <table class="table table-striped jambo_table bulk_action align-middle">
                <caption>Listado de propietarios del apartamento {{$apartment->id}}</caption>
                <thead>
                    <tr>
                        <th>Número</th>
                        <th>Nombre</th>
                        <th>Participación</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($apartment->users as $user)
                    <tr>
                        <td scope="row">{{ $user->id}}</td>
                        <td>{{ $user->fullname}}</td>
                        <td>{{ $user->apartments()->where('id', $apartment->id)->get()->first()->pivot->share}} %</td>
                        <td>
                            {!! Html::link(route('user.view', ['id'=> $user->id]), 'Ver') !!}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@endsection
