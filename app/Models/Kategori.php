<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\Budget;

class Kategori extends Model
{
    protected $fillable = [

        'user_id',

        'nama',

    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function transaksis()
{
    return $this->hasMany(Transaksi::class);
}

public function budgets()
{
    return $this->hasMany(Budget::class);
}
}


