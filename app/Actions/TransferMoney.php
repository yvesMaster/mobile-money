<?php

namespace App\Actions;

use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferMoney
{
    public function execute(Wallet $fromWallet, Wallet $toWallet, float $amount, string $currency = 'CDF'): Transaction
    {
        if ($amount <= 0) {
            throw new \Exception("Le montant doit être supérieur à zéro.");
        }

        if ($fromWallet->id === $toWallet->id) {
            throw new \Exception("Vous ne pouvez pas transférer sur le même compte.");
        }

        return DB::transaction(function () use ($fromWallet, $toWallet, $amount, $currency) {
            $sender = Wallet::where('id', $fromWallet->id)->lockForUpdate()->first();
            $receiver = Wallet::where('id', $toWallet->id)->lockForUpdate()->first();

            if (!$sender || !$receiver) {
                throw new \Exception("Portefeuille introuvable.");
            }

            $balanceField = $currency === 'USD' ? 'balance_usd' : 'balance_cdf';

            if ($sender->$balanceField < $amount) {
                throw new \Exception("Solde insuffisant en $currency. Solde actuel: " . $sender->$balanceField . " $currency");
            }

            $sender->$balanceField -= $amount;
            $receiver->$balanceField += $amount;

            $sender->save();
            $receiver->save();

            $transaction = Transaction::create([
                'uuid' => (string) Str::uuid(),
                'sender_wallet_id' => $sender->id,
                'receiver_wallet_id' => $receiver->id,
                'amount' => $amount,
                'currency' => $currency,
                'status' => 'completed',
                'type' => 'transfer',
                'reference' => 'TRF_' . Str::random(16),
                'description' => "Transfert de {$sender->user->phone} vers {$receiver->user->phone}"
            ]);

            return $transaction;
        }, 3);
    }
}