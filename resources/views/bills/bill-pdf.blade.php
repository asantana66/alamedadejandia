<!doctype html>
<html lang="en">

<head>
  <title>Title</title>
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
        table#detall tbody tr { background-color: white; }
        table#detall tbody tr:nth-child(even) { background-color: #f1f1f1  !important; }
        table#detall tfoot tr { border: 0; }
        table#detall tbody tr td:first-child { padding-left: 0.5em; }
        table#detall tfoot tr td { border: 1px solid silver; border-left: 0; border-right: 0; }
        table#detall tfoot tr td:first { border-right-with: 0; }
        table#detall tfoot tr td:first-child { border: 0px solid silver; }
        table#detall tfoot tr .caption { position: relative; }
        .bg-light { background-color: #dadada;}
    </style>
</head>

<body>
  <header>
    <!-- place navbar here -->
  </header>
  <main>
    <table class="table table-borderless">
        <tbody>
            <tr class="">
                <td scope="row" class="w-50 pr-2">
                    <p class="m-0">{{ $bill->emitter->fullname }}</p>
                    <p class="m-0">{{ $bill->emitter->billingInfo->tax_identification_code}}</p>
                    <p class="m-0">{{ nl2br($bill->emitter->billingInfo->address)}}</p>
                    <p class="m-0">{{ nl2br($bill->emitter->billingInfo->iban)}}</p>
                </td>
                <td>&nbsp;</td>
                <td class="w-50 pl-2">
                    <div class="mb-5">
                        <p class="m-0" style="text-align: right">Factura. núm.: {{ $bill->doc_num }}</p>
                        <p class="m-0" style="text-align: right">{{ Carbon\Carbon::parse($bill->date)->locale('es_ES')->isoFormat('LLLL') }}</p>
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
                    @for ($i=0;$i<6;$i++)

                    <tr>
                        <td class="p-1" scope="row">Item</td>
                        <td align="right">Item</td>
                        <td align="right">Item</td>
                        <td align="right">Item</td>
                    </tr>
                    <tr>
                        <td class="p-1" scope="row">Item</td>
                        <td align="right">Item</td>
                        <td align="right">Item</td>
                        <td align="right">Item</td>
                    </tr>
                    @endfor
                </tbody>
                <tfoot>
                    <tr>
                        <td class="p-1" scope="row" colspan="4"></td>
                    </tr>
                    <tr class="table-primary" >
                        <td scope="row" colspan="2"></td>
                        <td class="p-1"><span class="caption">Item</span></td>
                        <td align="right">Item</td>
                    </tr>
                    <tr class="table-primary" >
                        <td scope="row" colspan="2"></td>
                        <td class="p-1"><span class="caption">Item</span></td>
                        <td align="right">Item</td>
                    </tr>
                    <tr class="table-primary" >
                        <td scope="row" colspan="2"></td>
                        <td class="p-1 caption"><div class="">ItemItemItemItem</div></td>
                        <td align="right">Item</td>
                    </tr>
                    <tr class="table-primary" >
                        <td scope="row" colspan="2"></td>
                        <td class="p-1 caption"><div>ItemItem</div></td>
                        <td align="right">Item</td>
                    </tr>
                </tfoot>
        </table>
    </div>

  </main>

</html>
