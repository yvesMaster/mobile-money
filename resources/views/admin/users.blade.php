@extends('layouts.app')

@section('title', 'Utilisateurs')

@section('content')
<div class="card">
    <h2>
        <svg width="28" height="28" viewBox="0 0 24 24" fill="#1a73e8" style="vertical-align: middle;">
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
        Gestion des utilisateurs
    </h2>

    <!-- ADMIN (sans solde) -->
    <div style="background: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 15px 20px; margin-bottom: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
            <div>
                <span style="background: #ffc107; color: #000; padding: 2px 12px; border-radius: 12px; font-size: 12px; font-weight: bold;">ADMIN</span>
                <span style="font-weight: 600; margin-left: 10px;">{{ $admin->name }}</span>
                <span style="color: #777; margin-left: 10px;">{{ $admin->phone }}</span>
            </div>
        </div>
    </div>

    @if($users->isEmpty())
        <p style="color: #777; margin-top: 20px;">Aucun utilisateur inscrit.</p>
    @else
        <div style="overflow-x: auto; margin-top: 20px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                <thead>
                    <tr style="background: #f0f2f5; border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #333;">ID</th>
                        <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #333;">Nom</th>
                        <th style="padding: 12px 15px; text-align: left; font-weight: 600; color: #333;">Téléphone</th>
                        <th style="padding: 12px 15px; text-align: right; font-weight: 600; color: #333;">Solde FC</th>
                        <th style="padding: 12px 15px; text-align: right; font-weight: 600; color: #333;">Solde USD</th>
                        <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #333;">Date</th>
                        <th style="padding: 12px 15px; text-align: center; font-weight: 600; color: #333;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px 15px; text-align: left; color: #555;">{{ $user->id }}</td>
                            <td style="padding: 12px 15px; text-align: left; font-weight: 500; color: #222;">{{ $user->name }}</td>
                            <td style="padding: 12px 15px; text-align: left; color: #555;">{{ $user->phone }}</td>
                            <td style="padding: 12px 15px; text-align: right; font-weight: 500; color: #1a73e8;">{{ number_format($user->wallet->balance_cdf ?? 0, 0, ',', ' ') }} FC</td>
                            <td style="padding: 12px 15px; text-align: right; font-weight: 500; color: #28a745;">{{ number_format($user->wallet->balance_usd ?? 0, 2, ',', ' ') }} $</td>
                            <td style="padding: 12px 15px; text-align: center; color: #777;">{{ $user->created_at->format('d/m/Y') }}</td>
                            <td style="padding: 12px 15px; text-align: center;">
                                <a href="/admin/users/{{ $user->id }}/edit" style="background: #17a2b8; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; margin-right: 5px;">Modifier</a>
                                <form action="/admin/users/{{ $user->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #dc3545; color: white; padding: 5px 12px; border-radius: 4px; border: none; cursor: pointer; font-size: 12px;">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection