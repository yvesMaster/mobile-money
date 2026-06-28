@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="grid-2">
    <div class="card">
        <h2>Connexion</h2>
        <form id="login-form">
            @csrf
            <div class="form-group">
                <label>Numéro de téléphone</label>
                <input type="tel" id="phone" required placeholder="771234567">
            </div>
            <div class="form-group">
                <label>Code PIN</label>
                <input type="password" id="pin_code" maxlength="4" required placeholder="1234">
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <div id="result"></div>
    </div>
    
    <div class="card">
        <h2>Nouveau client ?</h2>
        <p style="margin-bottom: 20px;">Créez votre compte Mobile Money en quelques secondes.</p>
        <a href="/register" class="btn btn-primary">Créer un compte</a>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const resultDiv = document.getElementById('result');
    resultDiv.innerHTML = '<div class="loading">Connexion...</div>';
    
    try {
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
            body: JSON.stringify({
                phone: document.getElementById('phone').value,
                pin_code: document.getElementById('pin_code').value
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            setPhone(data.phone);
            sessionStorage.setItem('user_name', data.name);
            resultDiv.innerHTML = '<div class="alert alert-success">Connexion réussie ! Redirection...</div>';
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 1000);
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