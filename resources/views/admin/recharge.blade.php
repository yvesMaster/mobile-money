@extends('layouts.app')

@section('title', 'Recharge Admin')

@section('content')
<div class="card">
    <h2>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#28a745" style="vertical-align: middle;">
            <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
        </svg>
        Recharger un compte
    </h2>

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

    @if($users->isEmpty())
        <p style="color: #777; margin-top: 20px;">Aucun utilisateur disponible pour une recharge.</p>
    @else
        <form action="{{ route('admin.recharge.do') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Utilisateur</label>
                <select name="user_id" required>
                    <option value="">Sélectionner un utilisateur</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->phone }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Montant</label>
                <input type="number" name="amount" placeholder="1000" min="1" required>
            </div>
            <div class="form-group">
                <label>Devise</label>
                <select name="currency" required>
                    <option value="CDF">FC</option>
                    <option value="USD">$ </option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="white">
                    <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                </svg>
                Recharger
            </button>
        </form>
    @endif
</div>
@endsection