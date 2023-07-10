<!doctype html>
<html lang="en">

<head>
  <title>Factura</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">

    <style>
        table thead tr:first-child { background-color: black; color: white; font-weight: bold; margin-bottom: 2em; }
        table thead tr td { border: 1px solid white; border-top: 0; border-bottom: 0; }
        table#detall tbody { border: 1px solid silver; border-left: 0; border-right: 0; }
        table#detall tbody tr { background-color: white; padding: .5em 0; }
        table#detall tbody tr td { padding: .5em 0; }
        table#detall tbody tr:nth-child(even) { background-color: #f1f1f1  !important; }
        table#resumen tbody tr td { border: 1px solid silver ; }
        table#resumen tbody tr td:nt-child(even) { border: 1px solid silver ; }
        table#resumen tbody tr td:first-child { visibility: hidden; }
        table#detall tfoot tr { border: 0; }
        table#detall tbody tr td:first-child { padding-left: 0.5em; }
        table#detall tfoot tr td { border: 1px solid silver; border-left: 0; border-right: 0; }
        table#detall tfoot tr td:first { border-right-with: 0; }
        table#detall tfoot tr td:first-child { border: 0px solid silver; }
        table#detall tfoot tr .caption { position: relative; }
        .bg-light { background-color: #dadada;}

        #header,
        #footer {
        position: fixed;
        left: 0;
            right: 0;
            /* color: #aaa; */
            font-size: 0.9em;
        }

        #header {
            margin-bottom: 25rem;
            top: 0;
            border-bottom: 0.1pt solid #aaa;
        }

        #footer {
        bottom: 0;
        border-top: 0.1pt solid #aaa;
        bottom: 0
        }

        #header table,
        #footer table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        #header td,
        #footer td {
        padding: 0;
            width: 50%;
        }

        .page-number:before {
            content: "Página " counter(page);
        }
    </style>
</head>

<body>
  <header did="header">
    <!-- place navbar here -->
    {{-- <table class="table table-borderless">
        <tbody>
            <tr class="">
                <td scope="row" class="w-50 pr-2">
                    <p class="m-0">{{ $bill->emitter->fullname }}</p>
                    <p class="m-0">{{ $bill->emitter->billingInfo->tax_identification_code}}</p>
                    <p class="m-0">{{ nl2br($bill->emitter->billingInfo->address)}}</p>
                </td>
                <td>&nbsp;</td>
                <td class="w-50 pl-2">
                    <div class="mb-5">
                        <p class="m-0" style="text-align: right">Factura. núm.: {{ $bill->doc_num }}</p>
                        <p class="m-0" style="text-align: right">Fecha: {{ Carbon\Carbon::parse($bill->date)->locale('es_ES')->isoFormat('DD/MM/YYYY') }}</p>
                    </div>
                    <div class="border p-2 bg-light">
                        <p class="m-0">{{ $bill->client->fullname }}</p>
                        <p class="m-0">{{ $bill->client->billingInfo->tax_identification_code}}</p>
                        <p class="m-0">{{ nl2br($bill->client->billingInfo->address)}}</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table> --}}
  </header>
  <main>
    <table class="table table-borderless">
        <tbody>
            <tr class="">
                <td scope="row" class="w-50 pr-2">
                    <p class="m-0">{{ $bill->emitter->fullname }}</p>
                    <p class="m-0">{{ $bill->emitter->billingInfo->tax_identification_code}}</p>
                    <p class="m-0">{{ nl2br($bill->emitter->billingInfo->address)}}</p>
                    <p class="m-0">IBAN: {{ nl2br($bill->emitter->billingInfo->iban)}}</p>
                </td>
                <td>&nbsp;</td>
                <td class="w-50 pl-2">
                    <div class="mb-5">
                        {{-- <p class="m-0" style="text-align: right">Factura. núm.: {{ Carbon\Carbon::parse($bill->date)->locale('es_ES')->isoFormat('YYYY') }}-{{ Str::padLeft($bill->doc_num,3,'0') }}</p> --}}
                        <p class="m-0" style="text-align: right">Factura. núm.: {{ $bill->fullDocNum }}</p>
                        <p class="m-0" style="text-align: right">Fecha: {{ Carbon\Carbon::parse($bill->date)->locale('es_ES')->isoFormat('DD/MM/YYYY') }}</p>
                    </div>
                    <div class="border p-2 bg-light">
                        <p class="m-0">{{ $bill->client->fullname }}</p>
                        <p class="m-0">{{ $bill->client->billingInfo->tax_identification_code}}</p>
                        <p class="m-0">{{ nl2br($bill->client->billingInfo->address)}}</p>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="mt-5">
        <table id="detall" class="table table-striped align-middle">
            <thead class="table-dark">
                <tr class="text-center">
                    <th class="w-50">Concepto</th>
                    <th>Unidades</th>
                    <th>Precio</th>
                    <th>Importe</th>
                </tr>
                <tr>
                    <td scope="row" colspan="4"></td>
                </tr>
            </thead>
                <tbody>
                    @php
                        $line=0;
                    @endphp
                    @foreach ($bill->detalls as $detall)
                    @php
                        $line++;
                    @endphp

                    <tr>
                        <td class="p-1" scope="row">{{ $detall->caption }}</td>
                        <td align="right">{{ $detall->qty }}</td>
                        <td align="right">{{ $detall->price }}</td>
                        <td align="right">{{ $detall->amount }}</td>
                    </tr>

                    @if ($line % $linesPerRow === 0)
                    <tr style="page-break-after: always;">
                        <td colspan="4" class="text-center">Continúa en la página siguiente ...</td>
                    </tr>
                    @endif

                    @endforeach
                </tbody>
        </table>
        <table id="resumen" class="table table-striped align-middle table-bordered">
            <tbody>
                <tr class="" >
                    <td scope="row" class="w-50"></td>
                    <td class="p-1"><span class="caption">Base Imponible</span></td>
                    <td align="right">{{ $bill->taxable_base }}</td>
                </tr>
                <tr class=""" >
                    <td scope="row"></td>
                    <td class="p-1"><span class="caption">I.G.I.C. <small>({{ $bill->tax_coefficient }} %)</small></span></td>
                    <td align="right">{{ $bill->taxs }}</td>
                </tr>
                <tr class="table-primary" >
                    <td scope="row"></td>
                    <td class="p-1 caption"><div class="">Retención <small>({{ $bill->withholding_coefficient }} %)</small></div></td>
                    <td align="right">-{{ $bill->withholding }}</td>
                </tr>
                <tr class="table-primary" >
                    <td scope="row"></td>
                    <td class="p-1 caption"><div>Total</div></td>
                    <td align="right">{{ $bill->amount }}</td>
                </tr>
            </tbody>
        </table>
        <p class="text-center">IBAN: {{ nl2br($bill->emitter->billingInfo->iban)}}</p>
    </div>
    <footer id="footer">
        <table class="table">
            <tr>
                <td>
                    {{ $bill->emitter->fullname }} - Factura. núm.: {{ $bill->doc_num }} de {{ Carbon\Carbon::parse($bill->date)->locale('es_ES')->isoFormat('DD/MM/YYYY') }}
                </td>
                <td class="m-0 text-end"><div class="page-number"></div></td>
            </tr>
        </table>
    </footer>

  </main>

</html>
