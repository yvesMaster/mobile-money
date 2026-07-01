@extends('layouts.app')

@section('title', 'Modifier utilisateur')

@section('content')
<div class="card">
    <h2>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#17a2b8" style="vertical-align: middle;">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
        Modifier l'utilisateur
    </h2>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" value="{{ $user->name }}" required>
        </div>
        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="phone" value="{{ $user->phone }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="/admin/users" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection