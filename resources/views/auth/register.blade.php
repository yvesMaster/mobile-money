@extends('layouts.app')

@section('title', 'Creer un compte')

@section('content')
<div class="grid-2">
    <div class="card">
        <h2>Creer un compte Mobile Money</h2>

        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="/register" method="POST">
            @csrf
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="name" required placeholder="benoix" value="{{ old('name') }}">
            </div>
            <div class="form-group">
                <label>Numero de telephone</label>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="background:#f0f0f0; padding:10px; border-radius:6px; font-weight:bold;">+243</span>
                    <input type="tel" name="phone" required placeholder="850000000" style="flex:1;" value="{{ old('phone') }}">
                </div>
                <small>9 chiffres (ex: 850000000)</small>
            </div>
            <div class="form-group">
                <label>Code PIN (4 chiffres)</label>
                <input type="password" name="pin_code" maxlength="4" required placeholder="1234">
            </div>
            <button type="submit" class="btn btn-primary">Creer mon compte</button>
        </form>
    </div>
    
    <div class="card">
        <h2>Deja un compte ?</h2>
        <p style="margin-bottom: 20px;">Connectez-vous pour acceder a votre compte Mobile Money.</p>
        <a href="/login" class="btn btn-primary">Se connecter</a>
    </div>
</div>
@endsection