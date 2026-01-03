<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'class'];

    public function transaction(){
        return $this->hasMany(Transaction::class);
    }

    public function getBalanceAttribute()
    {
        $deposit = $this->transaction()->where('type','deposit')->sum('amount');
        $withdraw = $this->transaction()->where('type','withdraw')->sum('amount');

        return $deposit - $withdraw;
    }
}
