@extends('layouts.app')

@section('title', 'Transfert')

@section('content')
<div class="card">
    <h2>Envoyer de l'argent</h2>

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

    <form action="{{ route('transfer.send') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Destinataire (téléphone)</label>
            <input type="tel" name="receiver_phone" placeholder="855000000" value="{{ old('receiver_phone') }}" required>
            <small>9 chiffres sans le +243</small>
        </div>
        <div class="form-group">
            <label>Montant</label>
            <input type="number" name="amount" placeholder="1000" value="{{ old('amount') }}" required>
        </div>
        <div class="form-group">
            <label>Devise</label>
            <select name="currency" required>
                <option value="CDF" {{ old('currency') == 'CDF' ? 'selected' : '' }}>FC</option>
                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>$</option>
            </select>
        </div>
        <div class="form-group">
            <label>Votre PIN</label>
            <input type="password" name="pin_code" maxlength="4" placeholder="1234" required>
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
@endsection