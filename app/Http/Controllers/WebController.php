<?php

namespace App\Http\Controllers;

use App\Actions\TransferMoney;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WebController extends Controller
{
    protected TransferMoney $transferAction;

    public function __construct(TransferMoney $transferAction)
    {
        $this->transferAction = $transferAction;
    }

    public function getBalance(Request $request)
    {
        $user = User::where('phone', $request->phone)->first();
        
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        $balanceCDF = $user->wallet->balance_cdf ?? $user->wallet->balance / 100;
        $balanceUSD = $user->wallet->balance_usd ?? 0;

        return response()->json([
            'phone' => $user->phone,
            'name' => $user->name,
            'balance_cdf' => $balanceCDF,
            'balance_usd' => $balanceUSD,
            'currency' => 'CDF'
        ]);
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'from_phone' => 'required',
            'to_phone' => 'required',
            'amount' => 'required|numeric|min:1',
            'pin_code' => 'required',
            'currency' => 'required|in:CDF,USD'
        ]);

        $fromUser = User::where('phone', $request->from_phone)->first();
        $toUser = User::where('phone', $request->to_phone)->first();

        if (!$fromUser || !$toUser) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        if (!Hash::check($request->pin_code, $fromUser->pin_code)) {
            return response()->json(['error' => 'Code PIN incorrect'], 401);
        }

        $amountInCents = $request->currency === 'USD' ? $request->amount * 100 : $request->amount;

        try {
            $transaction = $this->transferAction->execute(
                $fromUser->wallet,
                $toUser->wallet,
                $amountInCents,
                "Transfert de {$fromUser->phone} vers {$toUser->phone}",
                $request->currency
            );

            $newBalance = $request->currency === 'USD' 
                ? $fromUser->wallet->balance_usd / 100 
                : $fromUser->wallet->balance_cdf;

            return response()->json([
                'success' => true,
                'message' => 'Transfert effectué avec succès',
                'new_balance' => $newBalance,
                'currency' => $request->currency
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function history($phone)
    {
        $user = User::where('phone', $phone)->first();
        
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        $transactions = Transaction::where('from_wallet_id', $user->wallet->id)
            ->orWhere('to_wallet_id', $user->wallet->id)
            ->with(['fromWallet.user', 'toWallet.user'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($transaction) use ($user) {
                $currency = $transaction->currency ?? 'CDF';
                $symbol = $currency === 'USD' ? '$' : 'FC';
                return [
                    'type' => $transaction->from_wallet_id == $user->wallet->id ? 'Envoi' : 'Réception',
                    'amount' => $transaction->amount / 100,
                    'currency' => $currency,
                    'symbol' => $symbol,
                    'counterparty' => $transaction->from_wallet_id == $user->wallet->id 
                        ? $transaction->toWallet->user->phone 
                        : $transaction->fromWallet->user->phone,
                    'date' => $transaction->created_at->format('d/m/Y H:i'),
                    'status' => $transaction->status
                ];
            });

        return response()->json($transactions);
    }
}