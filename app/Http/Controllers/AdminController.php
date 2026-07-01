<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $user = User::find($_SESSION['user_id']);
        
        if (!$user || !$user->is_admin) {
            return redirect('/dashboard');
        }

        $totalUsers = User::count();
        $totalTransactions = Transaction::count();
        
        $totalCDF = Wallet::whereHas('user', function ($query) {
            $query->where('is_admin', 0);
        })->sum('balance_cdf');
        
        $totalUSD = Wallet::whereHas('user', function ($query) {
            $query->where('is_admin', 0);
        })->sum('balance_usd');
        
        $recentTransactions = Transaction::with(['senderWallet.user', 'receiverWallet.user'])
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTransactions',
            'totalCDF',
            'totalUSD',
            'recentTransactions'
        ));
    }

    public function users()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $admin = User::with('wallet')->find($_SESSION['user_id']);
        
        $users = User::where('id', '!=', $_SESSION['user_id'])
            ->with('wallet')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users', compact('admin', 'users'));
    }

    public function editUser($id)
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->with('error', 'Utilisateur introuvable');
        }

        return view('admin.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->with('error', 'Utilisateur introuvable');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|unique:users,phone,' . $id,
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'phone.required' => 'Le téléphone est obligatoire.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
        ]);

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->save();

        return redirect('/admin/users')->with('success', 'Utilisateur modifié avec succès');
    }

    public function deleteUser($id)
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        if ($id == $_SESSION['user_id']) {
            return redirect('/admin/users')->with('error', 'Vous ne pouvez pas supprimer votre propre compte');
        }

        $user = User::find($id);
        if (!$user) {
            return redirect('/admin/users')->with('error', 'Utilisateur introuvable');
        }

        DB::transaction(function () use ($user) {
            $user->wallet()->delete();
            $user->delete();
        });

        return redirect('/admin/users')->with('success', 'Utilisateur supprimé avec succès');
    }

    public function rechargeForm()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $users = User::where('id', '!=', $_SESSION['user_id'])
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.recharge', compact('users'));
    }

    public function recharge(Request $request)
    {
        if (!isset($_SESSION['user_id'])) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|in:CDF,USD'
        ], [
            'user_id.required' => 'L\'utilisateur est obligatoire.',
            'user_id.exists' => 'L\'utilisateur sélectionné n\'existe pas.',
            'amount.required' => 'Le montant est obligatoire.',
            'amount.numeric' => 'Le montant doit être un nombre.',
            'amount.min' => 'Le montant doit être supérieur à 0.',
            'currency.required' => 'La devise est obligatoire.',
            'currency.in' => 'La devise doit être CDF ou USD.'
        ]);

        try {
            $user = User::find($request->user_id);
            $amount = $request->amount;
            $currency = $request->currency;
            $balanceField = $currency === 'USD' ? 'balance_usd' : 'balance_cdf';
            $symbol = $currency === 'USD' ? '$' : 'FC';

            DB::transaction(function () use ($user, $amount, $currency, $balanceField) {
                $user->wallet->increment($balanceField, $amount);

                Transaction::create([
                    'sender_wallet_id' => null,
                    'receiver_wallet_id' => $user->wallet->id,
                    'amount' => $amount,
                    'currency' => $currency,
                    'status' => 'completed',
                    'type' => 'recharge',
                    'reference' => 'RCH_' . Str::random(16),
                    'description' => 'Recharge admin'
                ]);
            });

            return redirect('/admin/recharge')->with('success', 'Recharge de ' . number_format($amount, 0, ',', ' ') . ' ' . $symbol . ' effectuée avec succès');

        } catch (\Exception $e) {
            return back()->withErrors(['amount' => 'Erreur: ' . $e->getMessage()])->withInput();
        }
    }

    public function transactions()
    {
        if (!isset($_SESSION['user_id'])) {
            return redirect('/login');
        }

        $transactions = Transaction::with(['senderWallet.user', 'receiverWallet.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.transactions', compact('transactions'));
    }
}