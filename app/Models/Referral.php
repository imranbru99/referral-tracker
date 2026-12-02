<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    protected $table = 'referrals';

    protected $fillable = ['referrer', 'arrived', 'on_date', 'thanked'];

    protected $casts = ['on_date' => 'date', 'thanked' => 'boolean'];
}
