<?php

namespace App\Models;

use App\Models\User;
use App\Models\ApartmentsRent;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{

    public function rent()
    {
        return $this->hasOne(ApartmentsRent::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
