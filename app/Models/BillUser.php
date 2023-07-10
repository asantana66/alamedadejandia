<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\BillDetall;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BillUser extends Model
{
    use HasFactory;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::created(function (BillUser $bill) {
            // Se actualiza el contador de facturas del emisor
            $billInfo = $bill->emitter->billingInfo;
            $billInfo->counter++;
            $billInfo->save();

            // Se genera el documento PDF de la factura
            $pdf = Pdf::loadView("bills.bill-pdf", compact('bill'));
            Storage::disk('public')->put($bill->storage(), $pdf->output());
        });
    }

    public function fullDocNum(): Attribute
    {
        return Attribute::make(
            get: fn ($value, array $bill) => (
                $year = Carbon::parse($bill['date'])->year . '-' .\Str::padLeft($bill['doc_num'],3,'0')
            ),
        );
    }

    public function emitter()
    {
        return $this->hasOne(User::class,'id','emitter_id');
    }

    public function client()
    {
        return $this->hasOne(User::class,'id','client_id');
    }

    public function detalls()
    {
        return $this->hasMany(BillDetall::class);
    }

    public function storage()
    {
        $month = Carbon::parse($this->date)->locale('es')->monthName;
        $year = Carbon::parse($this->date)->year;
        return join(DIRECTORY_SEPARATOR, ['facturas', $this->emitter_id, "{$year}-{$month}-{$this->doc_num}.pdf" ]);
    }
}
