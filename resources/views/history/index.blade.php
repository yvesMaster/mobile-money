@extends('layouts.app')

@section('title', 'Historique des transactions')

@section('content')

<script>
if (!getPhone()) {
    window.location.href = '/login';
}
</script>

<div class="card">
    <div class="card-header">
        <h2>Historique complet</h2>
        <div>
            <label>Filtrer : </label>
            <select id="filter" onchange="loadHistory()">
                <option value="all">Toutes</option>
                <option value="debit">Envois</option>
                <option value="credit">Réceptions</option>
            </select>
        </div>
    </div>
    <div id="history-list">
        <div class="loading">Chargement...</div>
    </div>
</div>

@push('scripts')
<script>
async function loadHistory() {
    const phone = getPhone();
    const filter = document.getElementById('filter').value;
    
    if (!phone) {
        window.location.href = '/login';
        return;
    }
    
    try {
        const response = await fetch(`/api/history/${phone}`);
        let transactions = await response.json();
        
        if (filter !== 'all') {
            transactions = transactions.filter(t => 
                (filter === 'debit' && t.type === 'Envoi') ||
                (filter === 'credit' && t.type === 'Réception')
            );
        }
        
        if (response.ok && transactions.length > 0) {
            let html = '<ul class="transaction-list">';
            transactions.forEach(t => {
                const typeClass = t.type === 'Envoi' ? 'transaction-debit' : 'transaction-credit';
                const sign = t.type === 'Envoi' ? '-' : '+';
                html += `
                    <li class="transaction-item">
                        <div>
                            <strong>${t.type}</strong><br>
                            <small>${t.counterparty}</small>
                        </div>
                        <div class="transaction-amount ${typeClass}">${sign} ${t.amount} FCFA</div>
                        <div class="transaction-date">${t.date}</div>
                        <div>
                            <span class="badge ${t.status === 'completed' ? 'badge-success' : 'badge-warning'}">
                                ${t.status === 'completed' ? '✓ Réussi' : 'En cours'}
                            </span>
                        </div>
                    </li>
                `;
            });
            html += '</ul>';
            document.getElementById('history-list').innerHTML = html;
        } else {
            document.getElementById('history-list').innerHTML = '<div class="alert alert-info">Aucune transaction trouvée</div>';
        }
    } catch (error) {
        document.getElementById('history-list').innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
    }
}

loadHistory();
</script>
@endpush
@endsection