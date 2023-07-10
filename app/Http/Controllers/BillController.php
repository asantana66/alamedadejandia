<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\BillUser;
use App\Mail\BillSendMail;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Barryvdh\Debugbar\Facades\Debugbar;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BillController extends Controller
{

    public function view($id)
    {
        $bill = BillUser::find($id);
        if($bill)
        {
            \Debugbar::disable();
            $linesPerRow = 20;

            $pdf = Pdf::loadView("bills.bill-pdf", compact('bill','linesPerRow'));
            return $pdf->stream();
        }

    }

    public function generation()
    {
        $years = [];
        $months = [];

        $firstDay = now()->startOfYear();
        $firstYear = $firstDay->year;

        // setlocale(LC_TIME ,'esp');
        for ($m=1; $m<=12; $m++) {
             $months[ $firstDay->month ] = ucfirst($firstDay->monthName);
             $firstDay->addMonth();
        }

        for($i=-1; $i < 2; $i++) $years[] = $firstYear + $i;

        $years = array_combine($years, $years);

        session()->put('generate.options', compact('years','months'));

        // dd($months,$years);

        return view('bills.generation', compact('years','months'));

    }

    public function generate()
    {

        $validator = Validator::make(
            request()->all(),
            [
                'year' => Rule::in(session()->get('generate.options.years')),
                'months' => Rule::in(session()->get('generate.options.months'))
            ],
            [
                'year.in' => 'Se ha de introducir un valor de la lista proporcionada.',
                'month.in' => 'Se ha de introducir un valor de la lista proporcionada.'
            ]
        );
        $validator->validate();
        // dd(request()->all(), session()->get('generate.options'), $validator->errors());
        $client = User::with('billinginfo')->find(2);
        $client->name = 'Alameda de Jandía';
        $users  = User::has('apartments')->with(['billinginfo','apartments','apartments.rent','billinginfo.withholding','billinginfo.vat'])->get();

        $year = request()->get('year') ?? $date->year;
        $month = request()->get('month') ?? $date->month;
        $date = Carbon::parse("$year-$month-1")->endOfMonth();

        set_time_limit(0);

        foreach($users as $user)
        {

            $bill = BillUser::where('date', $date->toDateString())->where('emitter_id', $user->id)->first();
            if($bill) continue;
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
        }
        return $this->relation($year, $month);

    }

    public function relation($year = null, $month = null)
    {
        $years = [];
        $months = [];

        $firstDay = now()->startOfYear();
        $firstYear = $firstDay->year;

        // setlocale(LC_TIME ,'esp');
        for ($m=1; $m<=12; $m++) {
             $months[ $firstDay->month ] = ucfirst($firstDay->monthName);
             $firstDay->addMonth();
        }

        for($i=-1; $i < 2; $i++) $years[] = $firstYear + $i;

        $years = array_combine($years, $years);

        if(request()->has('year')) {
            $year = request('year');
        };
        if(request()->has('month')) {
            $month = request('month');
        };
        if(! in_array($year,$years)) $year = now()->year;
        if(! \Arr::has($months,$month)) $month = now()->month;
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $date = Carbon::parse("$year-$month-1")->endOfMonth();

        \DB::enableQueryLog();

        $bills = BillUser::where('date', $date->toDateString())->get();

        // dump(\DB::getQueryLog());

        // dump($date);

        return view('bills.relation',compact('year','month','bills','years','months'));
    }

    public function send(Request $request)
    {
        $bills = BillUser::with('emitter')->whereIn('id', explode(',', $request->bills_to_send))->get();
        $bills->each(function($item) {
            echo "{$item->id} -> {$item->amount} -> {$item->emitter->fullname}<br>";

        });
        dump($bills);

        $bill = $bills->pop();
        $mail = new BillSendMail($bill);
        $bill->emitter->email = 'asantanahernandez@yahoo.es';
        $target = $request->has('mail_test') ? $request->mail_test : $bill->emitter->email;
        $mail = Mail::to($target, 'Developer')->send($mail);
        return response()->json([$request->all(), $mail]);
    }
}
