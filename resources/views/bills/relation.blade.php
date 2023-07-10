@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="x_panel col">
            <div class="x_title">
                <p class="h2">Relación de facturas: <small>{{ ucfirst(Carbon\Carbon::parse("$year-$month-1")->locale('es')->monthName) }} de {{ $year }}</small></p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 col-sm-4  ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><i class="fa fa-ellipsis-v"></i> Filtrar por ...</h2>
                        <ul class="nav navbar-right panel_toolbox justify-content-end">
                            <li><a class="collapse-link collapse-link-filters"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        {!! Form::open(['method' => 'GET', 'class' => 'form-inline']) !!}
                            <label for="year" class="my-1 mr-2">Año</label>
                            {!! Form::select('year', $years, $year, ['class' => 'form-control custom-select my-1 mr-sm-2', 'id' => 'year']) !!}
                            <label for="year" class="my-1 mr-2">Mes</label>
                            {!! Form::select('month', $months, $month, ['class' => 'form-control custom-select my-1 mr-sm-2', 'id' => 'month']) !!}
                            <button type="submit" class="btn btn-primary align-self-end my-1 ml-auto">Filtrar</button>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-4  ">
                <div class="x_panel">
                    <div class="x_title">
                        <h2><i class="fa fa-ellipsis-v"></i> Realizar prueba ...</h2>
                        <ul class="nav navbar-right panel_toolbox justify-content-end">
                            <li><a class="collapse-link collapse-link-filters"><i class="fa fa-chevron-up"></i></a>
                            </li>
                        </ul>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        {!! Form::open(['route' => 'bills.send', 'method' => 'POST', 'class' => 'form-inline', 'id' => 'test-send']) !!}
                        {!! Form::hidden('bills_to_send') !!}
                            <label for="year" class="my-1 mr-2">Correo destino</label>
                            {!! Form::text('mail_test', null, ['class' => 'form-control']) !!}
                            <button type="submit" class="btn btn-primary align-self-end my-1 ml-auto">Enviar</button>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="x_panel">
            <div class="table-responsive">
                <table class="table table-striped jambo_table bulk_action align-middle">
                    <caption>Listado de facturas</caption>
                    <thead>
                        <tr>
                            <th>
                                <input type="checkbox" id="check-all" class="flat">
                            </th>
                            <th class="column-title">Núm.</th>
                            <th class="column-title">Emisor</th>
                            <th class="column-title">Fecha</th>
                            <th class="column-title">Importe</th>
                            <th class="column-title no-link last"></th>
                            <th class="bulk-actions" colspan="5">
                                <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span
                                        class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $counter = 0;
                        @endphp
                        {{ Form::open(['route' => 'bills.send', 'id' => 'bills-to-send']) }}
                        <input type="submit" value="enviar">
                        <input type="hidden" id="bills" name="bills_to_send" value="">

                        @forelse ($bills as $bill)
                            <tr class="{{ $counter++ % 2 == 0 ? 'even' : 'odd' }} pointer">
                                <td class="a-center ">
                                    <input type="checkbox" class="flat" name="table_records" value="{{ $bill->id }}">
                                </td>
                                <td scope="row">{{ $bill->fullDocNum }}</td>
                                <td>{{ $bill->emitter->fullname }}</td>
                                <td>{{ Carbon\Carbon::parse($bill->date)->locale('es')->toDateString() }}</td>
                                <td class="text-right">{{ number_format($bill->amount, 2) }} €</td>
                                <td class="text-center">{!! Str::replace(
                                    '#VER#',
                                    '<i class="fa fa-file-pdf-o"></i>',
                                    Html::link(route('bills.view', ['id' => $bill->id]), '#VER#', ['target' => '_blank']),
                                ) !!}</td>
                            </tr>
                        @empty
                            <tr>
                                <td scope="row">No existen facturas con los parámetros proporcionados</td>
                            </tr>
                        @endforelse
                        {{ Form::close() }}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('.collapse-link-filters').click();

            $('#bills-to-send, #test-send').on('submit', function(e) {
                e.preventDefault();
                let vals = [];
                $('input.flat[name="table_records"]:checked').each(function() {
                    vals.push($(this).val())
                });
                $('input[name="bills_to_send"]').val(vals);
                console.log('Bills', bills);
                this.submit();
            });
        });
    </script>
@endpush
