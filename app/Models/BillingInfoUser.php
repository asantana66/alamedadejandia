<?php

namespace App\Models;

use App\Models\Vat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BillingInfoUser extends Model
{
    use HasFactory;

    protected $fillable = ['counter'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function vat()
    {
        return $this->belongsTo(Vat::class, 'vat_id', 'id');
    }

    public function withholding()
    {
        return $this->belongsTo(Withholding::class, 'withholdings_id', 'id');
    }

}
