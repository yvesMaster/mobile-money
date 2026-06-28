@extends('layouts.app')

@section('title', 'Créer un compte')

@section('content')
<div class="grid-2">
    <div class="card">
        <h2>Créer un compte Mobile Money</h2>
        <form id="register-form">
            @csrf
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" id="name" required placeholder="Jean Dupont">
            </div>
            <div class="form-group">
                <label>Numéro de téléphone</label>
                <input type="tel" id="phone" required placeholder="771234567">
                <small>Format: 9 chiffres (ex: 771234567)</small>
            </div>
            <div class="form-group">
                <label>Code PIN (4 chiffres)</label>
                <input type="password" id="pin_code" maxlength="4" required placeholder="1234">
            </div>
            <div class="form-group">
                <label>Confirmer le PIN</label>
                <input type="password" id="pin_confirmation" maxlength="4" required placeholder="1234">
            </div>
            <button type="submit" class="btn btn-primary">Créer mon compte</button>
        </form>
        <div id="result"></div>
    </div>
    
    <div class="card">
        <h2>Déjà un compte ?</h2>
        <p style="margin-bottom: 20px;">Connectez-vous pour accéder à votre compte Mobile Money.</p>
        <a href="/login" class="btn btn-primary">Se connecter</a>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const pin = document.getElementById('pin_code').value;
    const pinConfirm = document.getElementById('pin_confirmation').value;
    
    if (pin !== pinConfirm) {
        document.getElementById('result').innerHTML = '<div class="alert alert-error">Les codes PIN ne correspondent pas</div>';
        return;
    }
    
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = '<div class="loading">Création du compte...</div>';
    
    try {
        const response = await fetch('/api/register', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({
                name: document.getElementById('name').value,
                phone: document.getElementById('phone').value,
                pin_code: pin
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            resultDiv.innerHTML = '<div class="alert alert-success">Compte créé avec succès ! Redirection...</div>';
            setTimeout(() => {
                window.location.href = '/login';
            }, 2000);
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