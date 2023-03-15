<?php

namespace App\Models;

use App\Models\ApartmentsRent;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{

    public function rent()
    {
        return $this->hasOne(ApartmentsRent::class);
    }
}
