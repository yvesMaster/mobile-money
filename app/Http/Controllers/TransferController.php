<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    public function showTransfer()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }
        return view('transfer.send');
    }

    public function send(Request $request)
    {
        if (!isset($_SESSION['user_id'])) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $request->validate([
            'receiver_phone' => 'required|regex:/^[0-9]{9}$/',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|in:CDF,USD',
            'pin_code' => 'required|string|size:4'
        ]);

        $sender = User::find($_SESSION['user_id']);
        $receiver = User::where('phone', '+243' . $request->receiver_phone)->first();

        if (!$receiver) {
            return back()->withErrors(['receiver_phone' => 'Destinataire introuvable'])->withInput();
        }

        if ($sender->id == $receiver->id) {
            return back()->withErrors(['receiver_phone' => 'Vous ne pouvez pas vous transférer à vous-même'])->withInput();
        }

        if (!Hash::check($request->pin_code, $sender->pin_code)) {
            return back()->withErrors(['pin_code' => 'PIN incorrect'])->withInput();
        }

        $amount = $request->amount;
        $currency = $request->currency;
        $balanceField = $currency === 'USD' ? 'balance_usd' : 'balance_cdf';
        $symbol = $currency === 'USD' ? '$' : 'FC';

        if ($sender->wallet->$balanceField < $amount) {
            return back()->withErrors(['amount' => 'Solde insuffisant en ' . $currency])->withInput();
        }

        try {
            DB::transaction(function () use ($sender, $receiver, $amount, $currency, $balanceField) {
                $sender->wallet->decrement($balanceField, $amount);
                $receiver->wallet->increment($balanceField, $amount);

                Transaction::create([
                    'sender_wallet_id' => $sender->wallet->id,
                    'receiver_wallet_id' => $receiver->wallet->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => 'completed',
                    'type' => 'transfer',
                    'reference' => 'TRF_' . Str::random(16),
                    'description' => 'Transfert vers ' . $receiver->phone
                ]);
            });

            return redirect('/dashboard')->with('success', 'Transfert de ' . number_format($amount, 0, ',', ' ') . ' ' . $symbol . ' effectué avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['amount' => 'Erreur lors du transfert'])->withInput();
        }
    }
}