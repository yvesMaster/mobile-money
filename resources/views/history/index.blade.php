@extends('layouts.app')

@section('title', 'Historique')

@section('content')
<div class="card">
    <h2>Historique des transactions</h2>

    @php
        $user = \App\Models\User::find($_SESSION['user_id']);
        $transactions = \App\Models\Transaction::where('sender_wallet_id', $user->wallet->id)
            ->orWhere('receiver_wallet_id', $user->wallet->id)
            ->with(['senderWallet.user', 'receiverWallet.user'])
            ->orderBy('created_at', 'desc')
            ->get();
    @endphp

    @if($transactions->isEmpty())
        <p>Aucune transaction pour le moment.</p>
    @else
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f0f2f5;">
                    <th style="padding: 10px; text-align: left;">Type</th>
                    <th style="padding: 10px; text-align: left;">Montant</th>
                    <th style="padding: 10px; text-align: left;">Destinataire/Expéditeur</th>
                    <th style="padding: 10px; text-align: left;">Date</th>
                    <th style="padding: 10px; text-align: left;">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                    @php
                        $symbol = $transaction->currency === 'USD' ? '$' : 'FC';
                        $isSent = $transaction->sender_wallet_id == $user->wallet->id;
                    @endphp
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 10px;">
                            @if($transaction->type == 'recharge')
                                 Recharge
                            @elseif($isSent)
                                 Envoi
                            @else
                                 Réception
                            @endif
                        </td>
                        <td style="padding: 10px;">
                            {{ number_format($transaction->amount, $transaction->currency === 'USD' ? 2 : 0, ',', ' ') }} {{ $symbol }}
                        </td>
                        <td style="padding: 10px;">
                            @if($transaction->type == 'recharge')
                                Admin
                            @elseif($isSent)
                                {{ $transaction->receiverWallet->user->name ?? 'Inconnu' }}
                            @else
                                {{ $transaction->senderWallet->user->name ?? 'Inconnu' }}
                            @endif
                        </td>
                        <td style="padding: 10px;">
                            {{ $transaction->created_at->format('d/m/Y à H:i') }}
                        </td>
                        <td style="padding: 10px;">
                            <span style="color: {{ $transaction->status == 'completed' ? 'green' : 'orange' }};">
                                {{ $transaction->status == 'completed' ? ' Réussi' : ' En attente' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection