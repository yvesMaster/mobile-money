@extends('layouts.app')

@section('title', 'Transfert d\'argent')

@section('content')

<script>
if (!getPhone()) {
    window.location.href = '/login';
}
</script>

<div class="card">
    <h2>Effectuer un transfert</h2>
    <form id="transfer-form">
        @csrf
        <div class="form-group">
            <label>Mon numéro</label>
            <input type="tel" id="from_phone" readonly style="background:#f5f5f5;">
        </div>
        <div class="form-group">
            <label>Numéro du destinataire</label>
            <input type="tel" id="to_phone" required placeholder="772345678">
        </div>
        <div class="form-group">
            <label>Devise</label>
            <select id="currency" required>
                <option value="CDF">Franc Congolais (FC)</option>
                <option value="USD">Dollar US ($)</option>
            </select>
        </div>
        <div class="form-group">
            <label>Montant</label>
            <input type="number" id="amount" required placeholder="Montant à envoyer" min="1">
        </div>
        <div class="form-group">
            <label>Code PIN</label>
            <input type="password" id="pin_code" maxlength="4" required placeholder="1234">
        </div>
        <button type="submit" class="btn btn-primary">Envoyer l'argent</button>
    </form>
    <div id="result"></div>
</div>

<div class="card">
    <h2>📞 Contacts récents</h2>
    <div id="contacts">
        <div class="loading">Chargement...</div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('from_phone').value = getPhone();

document.getElementById('transfer-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = '<div class="loading">Traitement du transfert...</div>';
    
    try {
        const response = await fetch('/api/transfer', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                from_phone: document.getElementById('from_phone').value,
                to_phone: document.getElementById('to_phone').value,
                amount: parseInt(document.getElementById('amount').value),
                pin_code: document.getElementById('pin_code').value
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            resultDiv.innerHTML = `<div class="alert alert-success">
                ✅ ${data.message}<br>
                Nouveau solde: ${data.new_balance} FCFA
            </div>`;
            document.getElementById('amount').value = '';
            document.getElementById('pin_code').value = '';
            loadContacts();
        } else {
            resultDiv.innerHTML = `<div class="alert alert-error">❌ ${data.error}</div>`;
        }
    } catch (error) {
        resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
    }
});

async function loadContacts() {
    const phone = getPhone();
    try {
        const response = await fetch('/api/transfer', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                from_phone: document.getElementById('from_phone').value,
                to_phone: document.getElementById('to_phone').value,
                amount: parseInt(document.getElementById('amount').value),
                pin_code: document.getElementById('pin_code').value,
                currency: document.getElementById('currency').value
            })
        });

        if (response.ok) {
            resultDiv.innerHTML = `<div class="alert alert-success">
                ✅ ${data.message}<br>
                Nouveau solde: ${data.new_balance} ${data.currency}
            </div>`;
        }else {
            document.getElementById('contacts').innerHTML = '<div class="alert alert-info">Aucun contact récent</div>';
        }
    } catch (error) {
        document.getElementById('contacts').innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
    }
}

loadContacts();
</script>
@endpush
@endsection