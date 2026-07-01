<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'phone', 'pin_code', 'is_admin'])]
#[Hidden(['pin_code', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function sentTransactions()
    {
        return $this->hasMany(Transaction::class, 'sender_wallet_id');
    }

    public function receivedTransactions()
    {
        return $this->hasMany(Transaction::class, 'receiver_wallet_id');
    }

    public function isAdmin()
    {
        return $this->is_admin == 1;
    }

    protected function casts(): array
    {
        return [
            'pin_code' => 'hashed',
        ];
    }
}