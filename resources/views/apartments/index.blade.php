@extends('layouts.app')

@section('content')
<div class="container">
    <p class="h1">Apartamentos</p>
    <div class="table-responsive-">
        <table class="table table-striped
        table-hover

        table-primary
        align-middle">
            <caption>Listado de apartamentos</caption>
            <thead class="table-dark">
                <tr>
                    <th>Número</th>
                    <th>Coeficiente</th>
                    <th>Propietarios</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="table-group-divider">
                @foreach ($apartments as $apartment)

                <tr class="table-primary" >
                    <td scope="row">{{ $apartment->id}}</td>
                    <td>{{ $apartment->coefficient}}</td>
                    <td>
                        <code><strong>{{ $apartment->users->count() }}</strong></code>
                        (
                        {{ Str::limit($apartment->users->pluck('fullname')->join('; '), 50, ' ...') }}
                        )
                    </td>
                    <td>
                        {!! Html::link(route('apartment.view', ['id'=> $apartment->id]), 'Ver') !!}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>

            </tfoot>
        </table>
        {{ $apartments->links() }}
    </div>
</div>

@endsection
