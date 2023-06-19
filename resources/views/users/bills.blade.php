<div class="">
    <table class="table table-striped table-bordered">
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
                <td scope="row">{{ $bill->doc_num }}</td>
                <td>{{ Carbon\Carbon::parse($bill->date)->locale('es')->isoFormat('ll') }}</td>
                <td class="text-end">{{ $bill->taxable_base }} €</td>
                <td class="text-end">{{ $bill->taxs }} €</td>
                <td class="text-end">-{{ $bill->withholding }} €</td>
                <td class="text-end">{{ $bill->amount }} €</td>
                <td class="text-center">{{ Html::link(route('bills.view', ['id'=>$bill->id]),'veras') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
