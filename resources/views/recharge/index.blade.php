@extends('layouts.app')

@section('title', 'Recharger mon compte')

@section('content')

<script>
if (!getPhone()) {
    window.location.href = '/login';
}
</script>

<div class="grid-2">
    <div class="card">
        <h2>Recharger mon compte</h2>
        
        <div id="current-balance" style="margin-bottom: 20px; padding: 15px; background: #f0f7ff; border-radius: 10px;">
            <p><strong>Solde actuel :</strong></p>
            <p id="balance-display" class="loading">Chargement...</p>
        </div>
        
        <form id="recharge-form">
            @csrf
            <input type="hidden" id="phone" value="{{ session('user_phone') ?? '' }}">
            
            <div class="form-group">
                <label>Montant à recharger</label>
                <input type="number" id="amount" required placeholder="1000" min="100">
            </div>
            
            <div class="form-group">
                <label>Devise</label>
                <select id="currency" required>
                    <option value="CDF">Franc Congolais (FC)</option>
                    <option value="USD">Dollar US ($)</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">💳 Recharger</button>
        </form>
        <div id="result"></div>
    </div>
    
    <div class="card">
        <h2>Derniers rechargements</h2>
        <div id="recent-recharges">
            <div class="loading">Chargement...</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Charger le solde actuel
async function loadBalance() {
    const phone = getPhone();
    if (!phone) return;
    
    try {
        const response = await fetch('/api/balance', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({phone: phone, pin_code: ''})
        });
        const data = await response.json();
        
        if (response.ok) {
            document.getElementById('balance-display').innerHTML = `
                <span style="font-size: 1.2em;">
                    <strong>CDF :</strong> ${(data.balance_cdf || 0).toLocaleString()} FC<br>
                    <strong>USD :</strong> ${(data.balance_usd || 0).toLocaleString()} $
                </span>
            `;
        }
    } catch (error) {
        document.getElementById('balance-display').innerHTML = 'Erreur de chargement';
    }
}

// Charger l'historique des rechargements
async function loadRecharges() {
    const phone = getPhone();
    if (!phone) return;
    
    try {
        const response = await fetch(`/api/history/${phone}`);
        const transactions = await response.json();
        
        if (response.ok) {
            // Filtrer seulement les rechargements (deposits)
            const recharges = transactions.filter(t => t.type === 'Réception' && t.symbol === 'FC' || t.symbol === '$');
            
            if (recharges.length > 0) {
                let html = '<ul class="transaction-list">';
                recharges.slice(0, 5).forEach(t => {
                    html += `
                        <li class="transaction-item">
                            <div>
                                <strong>Rechargement</strong><br>
                                <small>${t.date}</small>
                            </div>
                            <div class="transaction-credit">+ ${t.amount.toLocaleString()} ${t.symbol}</div>
                        </li>
                    `;
                });
                html += '</ul>';
                document.getElementById('recent-recharges').innerHTML = html;
            } else {
                document.getElementById('recent-recharges').innerHTML = '<div class="alert alert-info">Aucun rechargement encore</div>';
            }
        }
    } catch (error) {
        document.getElementById('recent-recharges').innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
    }
}

// Soumettre le formulaire de recharge
document.getElementById('recharge-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = '<div class="loading">Traitement du rechargement...</div>';
    const submitBtn = document.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.textContent = 'Traitement...';
    
    try {
        const response = await fetch('/api/recharge', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({
                phone: getPhone(),
                amount: parseInt(document.getElementById('amount').value),
                currency: document.getElementById('currency').value
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Afficher le succès avec les nouveaux soldes
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    ✅ ${data.message}<br>
                    <strong>Montant rechargé :</strong> ${data.amount.toLocaleString()} ${data.currency}<br>
                    <strong>Nouveau solde ${data.currency} :</strong> ${data.new_balance.toLocaleString()} ${data.currency}<br>
                    <hr style="margin: 10px 0;">
                    <strong>Solde total CDF :</strong> ${data.balance_cdf.toLocaleString()} FC<br>
                    <strong>Solde total USD :</strong> ${data.balance_usd.toLocaleString()} $
                </div>
            `;
            document.getElementById('recharge-form').reset();
            
            // Rafraîchir le solde et l'historique
            setTimeout(() => {
                loadBalance();
                loadRecharges();
            }, 1000);
        } else {
            resultDiv.innerHTML = `<div class="alert alert-error">❌ ${data.error}</div>`;
        }
    } catch (error) {
        resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = '💳 Recharger';
    }
});

// Charger les données au chargement de la page
loadBalance();
loadRecharges();
</script>
@endpush
@endsection