<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillUser extends Model
{
    use HasFactory;

    public function emitter()
    {
        return $this->hasOne(User::class,'id','emitter_id');
    }

    public function client()
    {
        return $this->hasOne(User::class,'id','client_id');
    }
}
