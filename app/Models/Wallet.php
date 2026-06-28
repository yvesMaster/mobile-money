<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_number',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function debits()
    {
        return $this->hasMany(Transaction::class, 'from_wallet_id')->where('status', 'completed');
    }

    public function credits()
    {
        return $this->hasMany(Transaction::class, 'to_wallet_id')->where('status', 'completed');
    }

    public function getBalanceCdfAttribute()
    {
        $credit = $this->credits()->where('currency', 'CDF')->sum('amount');
        $debit = $this->debits()->where('currency', 'CDF')->sum('amount');
        return $credit - $debit;
    }

    public function getBalanceUsdAttribute()
    {
        $credit = $this->credits()->where('currency', 'USD')->sum('amount');
        $debit = $this->debits()->where('currency', 'USD')->sum('amount');
        return $credit - $debit;
    }

    public function getBalanceAttribute()
    {
        return $this->credits()->sum('amount') - $this->debits()->sum('amount');
    }
}