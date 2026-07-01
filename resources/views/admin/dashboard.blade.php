@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="card">
    <div style="display: flex; align-items: center; gap: 15px; border-bottom: 2px solid #1a73e8; padding-bottom: 15px; margin-bottom: 25px;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="#1a73e8">
            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
        </svg>
        <h2 style="margin: 0; color: #1a73e8;">Tableau de bord</h2>
        <span style="margin-left: auto; background: #e8f0fe; color: #1a73e8; padding: 4px 15px; border-radius: 20px; font-size: 14px; font-weight: 500;">
            {{ $_SESSION['user_name'] ?? 'Admin' }}
        </span>
    </div>

    <div class="dashboard-grid">
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#1a73e8">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <h3>Utilisateurs</h3>
            <p>{{ $totalUsers }}</p>
        </div>
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#17a2b8">
                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            <h3>Transactions</h3>
            <p>{{ $totalTransactions }}</p>
        </div>
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#28a745">
                <path d="M11.5 1L2 6v2h19V6l-9.5-5zM2 10v8l2 1.5V10H2zm4 1.5V20l5.5 2.5V13.5L6 11.5zm12 0v8.5l4-2V10h-4v1.5zm-6 2.5v9l5.5-2.5V13.5L12 14z"/>
            </svg>
            <h3>Total FC</h3>
            <p>{{ number_format($totalCDF, 0, ',', ' ') }} FC</p>
        </div>
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#ffc107">
                <path d="M11.5 1L2 6v2h19V6l-9.5-5zM2 10v8l2 1.5V10H2zm4 1.5V20l5.5 2.5V13.5L6 11.5zm12 0v8.5l4-2V10h-4v1.5zm-6 2.5v9l5.5-2.5V13.5L12 14z"/>
            </svg>
            <h3>Total USD</h3>
            <p>{{ number_format($totalUSD, 2, ',', ' ') }} $</p>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <div style="display: flex; align-items: center; gap: 10px; border-bottom: 2px solid #e0e0e0; padding-bottom: 10px; margin-bottom: 15px;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="#555">
                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            <h3 style="margin: 0; color: #555;">3 dernières transactions</h3>
        </div>

        @if($recentTransactions->isEmpty())
            <p style="color: #999;">Aucune transaction récente.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width:100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                            <th style="padding: 10px 12px; text-align: left; color: #555;">Référence</th>
                            <th style="padding: 10px 12px; text-align: left; color: #555;">Expéditeur</th>
                            <th style="padding: 10px 12px; text-align: left; color: #555;">Destinataire</th>
                            <th style="padding: 10px 12px; text-align: right; color: #555;">Montant</th>
                            <th style="padding: 10px 12px; text-align: left; color: #555;">Type</th>
                            <th style="padding: 10px 12px; text-align: left; color: #555;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $transaction)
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
                                <td style="padding: 10px 12px; font-weight: 500; color: #333;">{{ $transaction->reference }}</td>
                                <td style="padding: 10px 12px;">
                                    @if($transaction->type == 'recharge')
                                        <span style="background: #ffc107; color: #000; padding: 2px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;">Admin</span>
                                    @else
                                        {{ $senderName }}
                                    @endif
                                </td>
                                <td style="padding: 10px 12px;">{{ $receiverName }}</td>
                                <td style="padding: 10px 12px; text-align: right; font-weight: 600; color: {{ $transaction->type == 'recharge' ? '#28a745' : '#1a73e8' }}">
                                    {{ number_format($transaction->amount, $transaction->currency === 'USD' ? 2 : 0, ',', ' ') }} {{ $transaction->currency === 'USD' ? '$' : 'FC' }}
                                </td>
                                <td style="padding: 10px 12px;">
                                    <span style="background: {{ $transaction->type == 'recharge' ? '#28a745' : '#17a2b8' }}; color: white; padding: 2px 12px; border-radius: 12px; font-size: 12px;">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                </td>
                                <td style="padding: 10px 12px; color: #777;">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="actions" style="margin-top: 30px; display: flex; gap: 12px; flex-wrap: wrap;">
        <a href="/admin/users" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; background: #1a73e8; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            Utilisateurs
        </a>
        <a href="/admin/recharge" class="btn btn-success" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; background: #28a745; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
            Recharger
        </a>
        <a href="/admin/transactions" class="btn btn-info" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 22px; background: #17a2b8; color: white; border-radius: 6px; text-decoration: none; font-weight: 600;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
            Transactions
        </a>
    </div>
</div>
@endsection