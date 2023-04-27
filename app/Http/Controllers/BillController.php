<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\BillUser;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class BillController extends Controller
{

    public function view($id)
    {
        $bill = BillUser::find($id);
        if($bill)
        {
            \Debugbar::disable();

            // $pdf = view("bills.bill", compact('bill'))->render();
            // $pdf = Pdf::loadHTML($pdf);
            // // $pdf = Pdf::loadHTML("<h1>Hello, world!!</h1>");
            $pdf = Pdf::loadView("bills.bill-pdf", compact('bill'));
            dump(
                public_path(),
                storage_path(),
                storage_path('facturas\1'),
                $bill->storage(),
            );
            Storage::disk('public')->put($bill->storage(), $pdf->output());
            Storage::put('factura.pdf', $pdf->output());
            // return $pdf->stream();
            // $pdf = Pdf::loadHTML("<h1>Hello, world!!</h1>");
            // return $pdf->stream();
            // return view('bills.bill-pdf', compact('bill'));
        }

    }

    public function generate()
    {
        $client = User::with('billinginfo')->find(2);
        $client->name = 'Alameda de Jandía';
        $users  = User::has('apartments')->with(['billinginfo','apartments','apartments.rent','billinginfo.withholding','billinginfo.vat'])->get();

        set_time_limit(0);

        foreach($users as $user)
        {

            $date = Carbon::now()->startOfMonth();
            $year = $date->year;
            $month = $date->month;

            $bill = new BillUser();
            $bill->emitter_id = $user->id;
            $bill->client_id = $client->id;
            $bill->date = $date->toDateString();
            $bill->doc_num = $user->billingInfo->counter;
            $bill->tax_identification_code = $user->billingInfo->tax_identification_code;
            $bill->address = $user->billingInfo->address;

            $data = ['user'=>$user,'client'=>$client];
            $data['detall'] = [];
            $data['amount'] = 0;
            $data['withholding'] = 0;

            $detall = [];
            foreach($user->apartments as $apartment)
            {

                $amount = round($apartment->rent->monthly * ($apartment->pivot->share /100),2);
                $withholding = $apartment->rent->monthly * ($user->billinginfo->withholding->coefficient);
                $data['detall'][] =[
                    "caption"=>"Renta del apartamento nº {$apartment->id}",
                    "price" => $amount,
                    'tax_rate' => round($user->billinginfo->vat->type, 2),
                    'tax' => round($amount * $user->billinginfo->vat->coefficient, 2),


                    "qty" => 1,
                    "amount" => $amount
                ];
                $data['amount'] += round($amount,2);
            }
            $data['withholding'] += round($data['amount'] * $user->billinginfo->withholding->coefficient, 2);
            $data['tax'] = round($data['amount'] * $user->billinginfo->vat->coefficient, 2);
            $data['neto'] = round($data['amount'] - $data['withholding'] + $data['tax'],2);

            $bill->taxable_base = $data['amount'];
            $bill->tax_coefficient = $user->billinginfo->vat->type;
            $bill->taxs = $data['tax'];
            $bill->withholding_coefficient = $user->billinginfo->withholding->type;
            $bill->withholding = $data['withholding'];
            $bill->amount = $data['neto'];

            $bill->save();
            $bill->detalls()->createMany($data['detall']);
            // dump($bill->toArray(), $data['detall']);
        }

    }
}
