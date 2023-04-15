@foreach($bills as $bill)
<div>{{$bill->date}} - {{$bill->amount}}</div>
@endforeach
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
                <td>{{ $bill->date }}</td>
                <td align="right">{{ $bill->taxable_base }} €</td>
                <td align="right">{{ $bill->taxs }} €</td>
                <td align="right">{{ $bill->withholding }} €</td>
                <td align="right">{{ $bill->amount }} €</td>
                <td>{{ Html::link(route('bills.view', ['id'=>$bill->id]),'veras') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
