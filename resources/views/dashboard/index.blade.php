@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')

<script>
if (!getPhone()) {
    window.location.href = '/login';
}
</script>

<div class="grid-2">
    <!-- Carte de solde -->
    <div class="balance-card">
        <h2>Mes soldes</h2>
        <div class="amount">
            <div>Franc Congolais (FC)</div>
            <div id="balance-cdf">--</div>
            <hr style="margin: 15px 0; opacity: 0.3;">
            <div>Dollar US ($)</div>
            <div id="balance-usd">--</div>
        </div>
        <button class="btn btn-primary" style="margin-top: 20px; background: rgba(255,255,255,0.2);" onclick="refreshBalance()">
            🔄 Rafraîchir
        </button>
    </div>
    
    <!-- Actions rapides -->
    <div class="card">
        <h2>Actions rapides</h2>
        <div style="display: flex; gap: 10px; flex-direction: column;">
            <a href="/transfer" class="btn btn-primary">💸 Faire un transfert</a>
            <a href="/history" class="btn btn-primary">📜 Voir historique</a>
            <a href="/profile" class="btn btn-primary">👤 Mon profil</a>
        </div>
    </div>
</div>

<!-- Dernières transactions -->
<div class="card">
    <div class="card-header">
        <h2>Dernières transactions</h2>
        <a href="/history" class="btn btn-secondary">Voir tout</a>
    </div>
    <div id="recent-transactions">
        <div class="loading">Chargement...</div>
    </div>
</div>

@push('scripts')
<script>
async function loadDashboard() {
    const phone = getPhone();
    if (!phone) {
        window.location.href = '/login';
        return;
    }
    
    // Charger le solde (sans PIN)
    try {
        const balanceResponse = await fetch('/api/balance', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({phone: phone, pin_code: ''})
        });
        const data = await balanceResponse.json();
        
        if (balanceResponse.ok) {
            document.getElementById('balance-cdf').innerText = (data.balance_cdf || 0).toLocaleString();
            document.getElementById('balance-usd').innerText = (data.balance_usd || 0).toLocaleString();
        } else {
            document.getElementById('balance-cdf').innerText = 'Erreur';
            document.getElementById('balance-usd').innerText = 'Erreur';
        }
    } catch (error) {
        document.getElementById('balance-cdf').innerText = 'Erreur';
        document.getElementById('balance-usd').innerText = 'Erreur';
    }
    
    // Charger les dernières transactions (sans PIN)
    try {
        const historyResponse = await fetch(`/api/history/${phone}`);
        const transactions = await historyResponse.json();
        
        if (historyResponse.ok && transactions.length > 0) {
            let html = '<ul class="transaction-list">';
            transactions.slice(0, 5).forEach(t => {
                const typeClass = t.type === 'Envoi' ? 'transaction-debit' : 'transaction-credit';
                const sign = t.type === 'Envoi' ? '-' : '+';
                html += `
                    <li class="transaction-item">
                        <div>
                            <strong>${t.type}</strong><br>
                            <small>${t.counterparty}</small>
                        </div>
                        <div class="transaction-amount ${typeClass}">${sign} ${t.amount.toLocaleString()} ${t.symbol}</div>
                        <div class="transaction-date">${t.date}</div>
                    </li>
                `;
            });
            html += '</ul>';
            document.getElementById('recent-transactions').innerHTML = html;
        } else {
            document.getElementById('recent-transactions').innerHTML = '<div class="alert alert-info">Aucune transaction</div>';
        }
    } catch (error) {
        document.getElementById('recent-transactions').innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
    }
}

function refreshBalance() {
    loadDashboard();
}

loadDashboard();
</script>
@endpush
@endsection