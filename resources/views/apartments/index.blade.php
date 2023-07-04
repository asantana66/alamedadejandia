@extends('layouts.app')

@section('content')
<div class="container">
    <div class="x_panel">
        <div class="x_title">
            <p class="h2">Apartamentos</p>
        </div>
        <div class="table-responsive-">
            <table class="table table-striped jambo_table bulk_action align-middle">
                <caption>Listado de apartamentos</caption>
                <thead>
                    <tr class="headings">
                        <th>Número</th>
                        <th>Coeficiente</th>
                        <th>Propietarios</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody class="table-group-divider">
                    @foreach ($apartments as $apartment)
                    <tr>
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
</div>

@endsection
