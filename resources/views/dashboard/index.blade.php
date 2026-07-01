@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <h2>Bonjour, {{ $_SESSION['user_name'] ?? 'Utilisateur' }}</h2>
    <p>Voici un aperçu de votre compte.</p>

    @php
        $user = \App\Models\User::find($_SESSION['user_id']);
        $balanceCDF = $user->wallet->balance_cdf ?? 0;
        $balanceUSD = $user->wallet->balance_usd ?? 0;
    @endphp

    <div class="dashboard-grid">
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#1a73e8"><path d="M11.5 1L2 6v2h19V6l-9.5-5zM2 10v8l2 1.5V10H2zm4 1.5V20l5.5 2.5V13.5L6 11.5zm12 0v8.5l4-2V10h-4v1.5zm-6 2.5v9l5.5-2.5V13.5L12 14z"/></svg>
            <h3>Solde FC</h3>
            <p>{{ number_format($balanceCDF, 0, ',', ' ') }} FC</p>
        </div>
        <div class="stat-card">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="#28a745"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
            <h3>Solde USD</h3>
            <p>{{ number_format($balanceUSD, 2, ',', ' ') }} $</p>
        </div>
    </div>

    <div class="actions">
        <a href="/transfer" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
            Envoyer
        </a>
        <a href="/history" class="btn btn-info">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
            Historique
        </a>
        <a href="/profile" class="btn btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            Profil
        </a>
    </div>
</div>
@endsection