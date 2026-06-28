<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RechargeController extends Controller
{
    public function index()
    {
        return view('recharge.index');
    }

    public function recharge(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'currency' => 'required|in:CDF,USD'
        ]);

        // Récupérer l'utilisateur connecté
        $user = User::where('phone', $request->phone)->first();
        
        if (!$user) {
            return response()->json(['error' => 'Utilisateur non trouvé'], 404);
        }

        $wallet = $user->wallet;
        $amountInCents = $request->currency === 'USD' ? $request->amount * 100 : $request->amount;

        // Créer la transaction de recharge
        $transaction = Transaction::create([
            'uuid' => Str::uuid(),
            'from_wallet_id' => $wallet->id,
            'to_wallet_id' => $wallet->id,
            'amount' => $amountInCents,
            'currency' => $request->currency,
            'status' => 'completed',
            'type' => 'deposit',
            'reference' => 'DEP_' . Str::random(16),
            'description' => 'Rechargement de compte'
        ]);

        // Forcer le rechargement du modèle pour avoir le nouveau solde
        $wallet->refresh();

        // Récupérer le nouveau solde depuis la base
        if ($request->currency === 'USD') {
            $newBalance = $wallet->credits()->where('currency', 'USD')->sum('amount') - $wallet->debits()->where('currency', 'USD')->sum('amount');
            $newBalance = $newBalance / 100;
        } else {
            $newBalance = $wallet->credits()->where('currency', 'CDF')->sum('amount') - $wallet->debits()->where('currency', 'CDF')->sum('amount');
            $newBalance = $newBalance;
        }

        return response()->json([
            'success' => true,
            'message' => 'Rechargement effectué avec succès',
            'amount' => $request->amount,
            'currency' => $request->currency,
            'new_balance' => $newBalance,
            'balance_cdf' => $wallet->credits()->where('currency', 'CDF')->sum('amount') - $wallet->debits()->where('currency', 'CDF')->sum('amount'),
            'balance_usd' => ($wallet->credits()->where('currency', 'USD')->sum('amount') - $wallet->debits()->where('currency', 'USD')->sum('amount')) / 100
        ]);
    }
}