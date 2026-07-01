@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="card">
    <h2>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#17a2b8" style="vertical-align: middle;">
            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
        </svg>
        Toutes les transactions
    </h2>

    @if($transactions->isEmpty())
        <p>Aucune transaction.</p>
    @else
        <div style="overflow-x: auto;">
            <table style="width:100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="background: #f0f2f5; border-bottom: 2px solid #ddd;">
                        <th style="padding: 10px; text-align: left;">Référence</th>
                        <th style="padding: 10px; text-align: left;">Expéditeur</th>
                        <th style="padding: 10px; text-align: left;">Destinataire</th>
                        <th style="padding: 10px; text-align: right;">Montant</th>
                        <th style="padding: 10px; text-align: left;">Type</th>
                        <th style="padding: 10px; text-align: left;">Statut</th>
                        <th style="padding: 10px; text-align: left;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $transaction)
                        @php
                            $senderName = 'Admin';
                            $receiverName = 'Inconnu';
                            
                            if ($transaction->senderWallet && $transaction->senderWallet->user) {
                                $senderName = $transaction->senderWallet->user->name;
                            }
                            
                            if ($transaction->receiverWallet && $transaction->receiverWallet->user) {
                                $receiverName = $transaction->receiverWallet->user->name;
                            }
                        @endphp
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 10px; font-weight: 500;">{{ $transaction->reference }}</td>
                            <td style="padding: 10px;">
                                @if($transaction->type == 'recharge')
                                    <span style="background: #ffc107; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: bold;">Admin</span>
                                @else
                                    {{ $senderName }}
                                @endif
                            </td>
                            <td style="padding: 10px;">{{ $receiverName }}</td>
                            <td style="padding: 10px; text-align: right; font-weight: 500; color: {{ $transaction->type == 'recharge' ? '#28a745' : '#1a73e8' }};">
                                {{ number_format($transaction->amount, $transaction->currency === 'USD' ? 2 : 0, ',', ' ') }} {{ $transaction->currency === 'USD' ? '$' : 'FC' }}
                            </td>
                            <td style="padding: 10px;">
                                <span style="background: {{ $transaction->type == 'recharge' ? '#28a745' : '#17a2b8' }}; color: white; padding: 2px 10px; border-radius: 12px; font-size: 12px;">
                                    {{ ucfirst($transaction->type) }}
                                </span>
                            </td>
                            <td style="padding: 10px;">
                                <span style="color: {{ $transaction->status == 'completed' ? '#28a745' : '#ffc107' }}; font-weight: 500;">
                                    {{ $transaction->status == 'completed' ? ' Réussi' : ' En attente' }}
                                </span>
                            </td>
                            <td style="padding: 10px; color: #777;">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection