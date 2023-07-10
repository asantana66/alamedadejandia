<div class="">
    <div class="table-responsive">
        <table class="table table-striped jambo_table bulk_action align-middle">
            <thead class="table-dark">
                <tr class="text-center">
                    <th scope="col">Doc. núm.</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Base Imp.</th>
                    <th scope="col">I.G.I.C.</th>
                    <th scope="col">Retención</th>
                    <th scope="col">Neto</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($bills as $bill)
                <tr class="">
                    <td scope="row">{{ $bill->fullDocNum }}</td>
                    <td>{{ Carbon\Carbon::parse($bill->date)->locale('es')->isoFormat('ll') }}</td>
                    <td class="text-end">{{ $bill->taxable_base }} €</td>
                    <td class="text-end">{{ $bill->taxs }} €</td>
                    <td class="text-end">-{{ $bill->withholding }} €</td>
                    <td class="text-end">{{ $bill->amount }} €</td>
                    <td class="text-center">{!! Str::replace('#VER#', '<i class="fa fa-file-pdf-o"></i>', Html::link(route('bills.view', ['id'=>$bill->id]), '#VER#', ['target'=>'_blank'])) !!}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
