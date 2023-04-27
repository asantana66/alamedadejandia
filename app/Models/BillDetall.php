<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillDetall extends Model
{
    use HasFactory;

    protected $fillable = ['caption', 'qty', 'price', 'tax_rate', 'tax', 'amount'];
}
