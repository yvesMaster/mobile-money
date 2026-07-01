@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="card">
    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 25px; border-bottom: 3px solid #1a73e8; padding-bottom: 15px;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="#1a73e8">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
        <h2 style="margin: 0; color: #1a73e8;">Mon profil</h2>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $user = \App\Models\User::find($_SESSION['user_id']);
    @endphp

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 10px;">
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #1a73e8;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="#1a73e8">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                <span style="font-weight: 600; color: #333;">{{ $user->name }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#555">
                    <path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
                </svg>
                <span style="color: #555;">{{ $user->phone }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#555">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/>
                </svg>
                <span style="color: #777; font-size: 14px;">Inscrit le {{ $user->created_at->format('d/m/Y a H:i') }}</span>
            </div>
        </div>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; border-left: 4px solid #28a745;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="#28a745">
                    <path d="M11.5 1L2 6v2h19V6l-9.5-5zM2 10v8l2 1.5V10H2zm4 1.5V20l5.5 2.5V13.5L6 11.5zm12 0v8.5l4-2V10h-4v1.5zm-6 2.5v9l5.5-2.5V13.5L12 14z"/>
                </svg>
                <span style="font-weight: 600; color: #333;">Solde</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee;">
                <span style="color: #555;">Franc Congolais (FC)</span>
                <span style="font-weight: 600; color: #1a73e8;">{{ number_format($user->wallet->balance_cdf ?? 0, 0, ',', ' ') }} FC</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 8px 0;">
                <span style="color: #555;">Dollar ($)</span>
                <span style="font-weight: 600; color: #28a745;">{{ number_format($user->wallet->balance_usd ?? 0, 2, ',', ' ') }} $</span>
            </div>
        </div>
    </div>

    <hr style="margin: 30px 0; border: 1px solid #eee;">

    <div style="background: #f8f9fa; padding: 25px; border-radius: 10px; border-left: 4px solid #dc3545;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="#dc3545">
                <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
            </svg>
            <h3 style="margin: 0; color: #dc3545;">Sécurité</h3>
        </div>

        <div id="pin-result"></div>
        <form id="change-pin-form" style="max-width: 400px;">
            @csrf
            <div class="form-group">
                <label>Ancien PIN</label>
                <input type="password" id="old_pin" maxlength="4" placeholder="1234" required style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 12px;">
            </div>
            <div class="form-group">
                <label>Nouveau PIN</label>
                <input type="password" id="new_pin" maxlength="4" placeholder="5678" required style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 12px;">
            </div>
            <div class="form-group">
                <label>Confirmer le nouveau PIN</label>
                <input type="password" id="new_pin_confirmation" maxlength="4" placeholder="5678" required style="border: 2px solid #e0e0e0; border-radius: 8px; padding: 12px;">
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px; font-weight: 600;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="white" style="vertical-align: middle;">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                </svg>
                Changer mon PIN
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('change-pin-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const oldPin = document.getElementById('old_pin').value;
    const newPin = document.getElementById('new_pin').value;
    const newPinConfirm = document.getElementById('new_pin_confirmation').value;
    const resultDiv = document.getElementById('pin-result');
    
    if (newPin !== newPinConfirm) {
        resultDiv.innerHTML = '<div class="alert alert-error">Les nouveaux PIN ne correspondent pas.</div>';
        return;
    }
    
    if (oldPin === newPin) {
        resultDiv.innerHTML = '<div class="alert alert-error">Le nouveau PIN doit etre different de l\'ancien.</div>';
        return;
    }
    
    resultDiv.innerHTML = '<div class="loading">Modification en cours...</div>';
    
    try {
        const response = await fetch('/api/change-pin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                phone: '{{ $user->phone }}',
                old_pin: oldPin,
                new_pin: newPin
            })
        });
        
        const data = await response.json();
        
        if (response.ok) {
            resultDiv.innerHTML = '<div class="alert alert-success">' + data.message + '</div>';
            document.getElementById('old_pin').value = '';
            document.getElementById('new_pin').value = '';
            document.getElementById('new_pin_confirmation').value = '';
        } else {
            let errorMsg = data.error || 'Erreur lors du changement';
            if (data.errors) {
                for (let key in data.errors) {
                    errorMsg += ' ' + data.errors[key][0];
                }
            }
            resultDiv.innerHTML = '<div class="alert alert-error">' + errorMsg + '</div>';
        }
    } catch (error) {
        resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
    }
});
</script>
@endpush
@endsection