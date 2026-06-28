<?php

namespace App\Actions;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferMoney
{
    public function execute(Wallet $fromWallet, Wallet $toWallet, int $amount, string $description, string $currency = 'CDF'): Transaction
    {
        if ($amount <= 0) {
            throw new \Exception("Le montant doit être supérieur à zéro.");
        }

        return DB::transaction(function () use ($fromWallet, $toWallet, $amount, $description, $currency) {

            $sender = Wallet::where('id', $fromWallet->id)->lockForUpdate()->first();
            $receiver = Wallet::where('id', $toWallet->id)->lockForUpdate()->first();

            $currentBalance = $currency === 'USD' ? $sender->balance_usd : $sender->balance_cdf;
            
            if ($currentBalance < $amount) {
                throw new \Exception("Solde insuffisant en $currency. Solde actuel: " . ($currentBalance/100) . " $currency");
            }

            $transaction = Transaction::create([
                'uuid' => (string) Str::uuid(),
                'from_wallet_id' => $sender->id,
                'to_wallet_id' => $receiver->id,
                'amount' => $amount,
                'currency' => $currency,
                'status' => 'completed',
                'type' => 'transfer',
                'reference' => 'TRF_' . Str::random(16),
                'description' => $description,
            ]);

            return $transaction;

        }, 3);
    }
}