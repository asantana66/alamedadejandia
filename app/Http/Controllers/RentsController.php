<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Dotenv\Validator;
use App\Models\Apartment;
use Illuminate\Http\Request;
use App\Models\ApartmentsRent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Genera la renta mensual por apartamento automáticamente
     */
    public function generate(Request $request)
    {
        if($request->method() == 'POST') {

            $validation =$request->validate([
                'from' => 'required|date|before:to',
                'to' => 'required|date|after:from',
                'amount' => 'required|decimal:0,3|min:0'
            ],
            [
                'from' => [
                    'date' => 'No parece una fecha válida.',
                    'after' => 'La fecha debe ser anterior a la fecha de final.'
                ],
                'to' => [
                    'date' => 'No parece una fecha válida.',
                    'after' => 'La fecha debe ser posterior a la fecha de inicio.'
                ],
                'amount' => [
                    'min' => 'La cantidad debe ser mayor ó igual a 0.',
                    'decimal' => 'La cantidad admite entre :decimal decimales.'
                ]
            ]);
            $apartments = Apartment::all()->pluck('id');
            $matrix = new Collection([]);
            $from = Carbon::parse($request->from);
            $to = Carbon::parse($request->to);
            do {
                $data = $apartments->map( function($item) use($from, $request) {
                    $now = Carbon::now();
                    $columns = collect(['apartment_id','year','month','monthly','created_at','updated_at']);
                    return $columns->combine([$item, $from->year, $from->month, $request->amount, $now, $now])->all();
                });
                $matrix->push($data);
                $from->addMonth();
            } while($from <= $to);

            try
            {

                DB::transaction(function () use($matrix) {
                    ApartmentsRent::insert($matrix->flatten(1)->toArray());
                });
            } catch(\Illuminate\Database\QueryException $e) {
                \Barryvdh\Debugbar\Facades\Debugbar::info($e->errorInfo);
                // return redirect()->back()->with([
                    //     'status' => "No se ha podido generar la información en la BBDD.\nRevise las fechas introducidas.\nMensaje de la Aplicación: <code>{$e->getCode()} - {$e->getMessage()}</code>",
                    //     'status-code' => 'danger'
                    //     ]);
                session()->flash('status', "No se ha podido generar la información en la BBDD.\nRevise las fechas introducidas.\nMensaje de la Aplicación: <code>{$e->getCode()} - {$e->errorInfo[2]}</code>");
                session()->flash('status-code', 'danger');
            }
        }
        return view('rents.generate');
    }

    public function generateFactura()
    {
        $client = User::with('billinginfo')->find(2);
        $client->name = 'Alameda de Jandía';
        $user  = User::has('apartments')->with(['billinginfo','apartments','apartments.rent','billinginfo.withholding','billinginfo.vat'])->find('23');

        $date = Carbon::now();
        $year = $date->year;
        $month = $date->month;

        $bill = ['user'=>$user,'client'=>$client];
        $bill['detall'] = [];
        $bill['amount'] = 0;
        $bill['withholding'] = 0;
        foreach($user->apartments as $apartment)
        {
            $amount = round($apartment->rent->monthly * ($apartment->pivot->share /100),2);
            $withholding = $apartment->rent->monthly * ($user->billinginfo->withholding->coefficient);
            $bill['detall'][] =[
                "Concepto"=>"Renta del apartamento nº {$apartment->id}",
                "Importe" => $amount
            ];
            $bill['amount'] += round($amount,2);
        }
        $bill['withholding'] += round($bill['amount'] * $user->billinginfo->withholding->coefficient, 2);
        $bill['tax'] = round($bill['amount'] * $user->billinginfo->vat->coefficient, 2);
        $bill['neto'] = round($bill['amount'] - $bill['withholding'] + $bill['tax'],2);

        return response()->json($bill);
        
    }
}
