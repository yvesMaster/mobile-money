@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="grid-2">
    <div class="card">
        <h2>Connexion</h2>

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

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label>Numero de telephone</label>
                <div style="display:flex; align-items:center; gap:8px;">
                    <span style="background:#f0f0f0; padding:10px; border-radius:6px; font-weight:bold;">+243</span>
                    <input type="tel" name="phone" required placeholder="850000000" style="flex:1;" value="{{ old('phone') }}">
                </div>
            </div>
            <div class="form-group">
                <label>Code PIN</label>
                <input type="password" name="pin_code" maxlength="4" required placeholder="1234">
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
    </div>
    
    <div class="card">
        <h2>Nouveau client ?</h2>
        <p style="margin-bottom: 20px;">Creez votre compte Mobile Money en quelques secondes.</p>
        <a href="/register" class="btn btn-primary">Creer un compte</a>
    </div>
</div>
@endsection