<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'firstname',
        'lastname',
        'plan_id',
        'photo'
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
