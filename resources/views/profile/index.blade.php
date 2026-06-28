@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')

<script>
if (!getPhone()) {
    window.location.href = '/login';
}
</script>

<div class="grid-2">
    <div class="card">
        <h2>👤 Mes informations</h2>
        <div id="profile-info">
            <div class="loading">Chargement...</div>
        </div>
    </div>
    
    <div class="card">
        <h2>Sécurité</h2>
        <form id="pin-form">
            @csrf
            <div class="form-group">
                <label>Ancien code PIN</label>
                <input type="password" id="old_pin" maxlength="4" required>
            </div>
            <div class="form-group">
                <label>Nouveau code PIN</label>
                <input type="password" id="new_pin" maxlength="4" required>
            </div>
            <div class="form-group">
                <label>Confirmer le nouveau PIN</label>
                <input type="password" id="confirm_pin" maxlength="4" required>
            </div>
            <button type="submit" class="btn btn-primary">Changer le PIN</button>
        </form>
        <div id="pin-result"></div>
    </div>
</div>

<div class="card">
    <h2>📊 Statistiques</h2>
    <div id="stats">
        <div class="loading">Chargement...</div>
    </div>
</div>

@push('scripts')
<script>
async function loadProfile() {
    const phone = getPhone();
    
    if (!phone) {
        window.location.href = '/login';
        return;
    }
    
    // Charger les informations du profil (sans PIN)
    try {
        const response = await fetch('/api/balance', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({phone: phone, pin_code: ''})
        });
        const data = await response.json();
        
        if (response.ok) {
            document.getElementById('profile-info').innerHTML = `
                <p><strong>Nom :</strong> ${data.name}</p>
                <p><strong>Téléphone :</strong> ${data.phone}</p>
                <p><strong>Solde CDF :</strong> ${data.balance_cdf?.toLocaleString() || 0} FC</p>
                <p><strong>Solde USD :</strong> ${data.balance_usd?.toLocaleString() || 0} $</p>
                <p><strong>Membre depuis :</strong> ${new Date().toLocaleDateString()}</p>
            `;
        } else {
            document.getElementById('profile-info').innerHTML = '<div class="alert alert-error">Erreur de chargement du profil</div>';
        }
    } catch (error) {
        document.getElementById('profile-info').innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
    }
    
    // Charger les statistiques (sans PIN)
    try {
        const historyResponse = await fetch(`/api/history/${phone}`);
        const transactions = await historyResponse.json();
        
        if (historyResponse.ok) {
            const totalSent = transactions.filter(t => t.type === 'Envoi').reduce((sum, t) => sum + t.amount, 0);
            const totalReceived = transactions.filter(t => t.type === 'Réception').reduce((sum, t) => sum + t.amount, 0);
            const transactionCount = transactions.length;
            
            // Calcul des totaux par devise
            const cdfSent = transactions.filter(t => t.type === 'Envoi' && t.currency === 'CDF').reduce((sum, t) => sum + t.amount, 0);
            const usdSent = transactions.filter(t => t.type === 'Envoi' && t.currency === 'USD').reduce((sum, t) => sum + t.amount, 0);
            const cdfReceived = transactions.filter(t => t.type === 'Réception' && t.currency === 'CDF').reduce((sum, t) => sum + t.amount, 0);
            const usdReceived = transactions.filter(t => t.type === 'Réception' && t.currency === 'USD').reduce((sum, t) => sum + t.amount, 0);
            
            document.getElementById('stats').innerHTML = `
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                    <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                        <h4>Total envoyé</h4>
                        <h3>${cdfSent.toLocaleString()} FC</h3>
                        <h3>${usdSent.toLocaleString()} $</h3>
                    </div>
                    <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 10px;">
                        <h4>Total reçu</h4>
                        <h3>${cdfReceived.toLocaleString()} FC</h3>
                        <h3>${usdReceived.toLocaleString()} $</h3>
                    </div>
                </div>
                <div style="text-align: center; margin-top: 15px;">
                    <h4>Nombre total de transactions</h4>
                    <h3>${transactionCount}</h3>
                </div>
            `;
        } else {
            document.getElementById('stats').innerHTML = '<div class="alert alert-info">Aucune transaction trouvée</div>';
        }
    } catch (error) {
        document.getElementById('stats').innerHTML = '<div class="alert alert-error">Erreur de chargement des statistiques</div>';
    }
}

loadProfile();

document.getElementById('pin-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const newPin = document.getElementById('new_pin').value;
    const confirmPin = document.getElementById('confirm_pin').value;
    
    if (newPin !== confirmPin) {
        document.getElementById('pin-result').innerHTML = '<div class="alert alert-error">Les nouveaux PIN ne correspondent pas</div>';
        return;
    }
    
    const resultDiv = document.getElementById('pin-result');
    resultDiv.innerHTML = '<div class="loading">Mise à jour...</div>';
    
    try {
        const response = await fetch('/api/change-pin', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({
                phone: getPhone(),
                old_pin: document.getElementById('old_pin').value,
                new_pin: newPin
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            resultDiv.innerHTML = '<div class="alert alert-success">PIN changé avec succès !</div>';
            document.getElementById('pin-form').reset();
        } else {
            resultDiv.innerHTML = `<div class="alert alert-error">❌ ${data.error}</div>`;
        }
    } catch (error) {
        resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
    }
});
</script>
@endpush
@endsection