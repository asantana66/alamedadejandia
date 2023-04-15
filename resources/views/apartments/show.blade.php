@extends('layouts.app')

@section('content')
<div class="container">
    <p class="h1">Apartamento {{$apartment->id}}</p>
    <p class="h2">Listado de propietarios</p>
    <div class="table-responsive-">
        <table class="table table-striped
        table-hover

        table-primary
        align-middle">
            <caption>Listado de propietarios del apartamento {{$apartment->id}}</caption>
            <thead class="table-dark">
                <tr>
                    <th>Número</th>
                    <th>Nombre</th>
                    <th>Participación</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach ($apartment->users as $user)

                <tr class="table-primary" >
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

@endsection
