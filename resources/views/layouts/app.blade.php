<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mobile Money')</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .navbar { background: #1a73e8; color: white; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; border-radius: 8px; flex-wrap: wrap; gap: 10px; }
        .navbar .brand { font-size: 20px; font-weight: bold; display: flex; align-items: center; gap: 10px; }
        .navbar .brand svg { fill: white; }
        .navbar .nav-links { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; }
        .navbar .nav-links a { color: white; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 5px; }
        .navbar .nav-links a:hover { text-decoration: underline; }
        .navbar .nav-links .user-info { display: flex; align-items: center; gap: 6px; background: rgba(255,255,255,0.15); padding: 5px 12px; border-radius: 20px; }
        .navbar .nav-links .logout-btn { background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; gap: 5px; font-size: 14px; }
        .navbar .nav-links .logout-btn:hover { text-decoration: underline; }
        .navbar .nav-links .admin-link { background: #ffc107; color: #000; padding: 5px 12px; border-radius: 20px; font-weight: bold; }
        .navbar .nav-links .admin-link:hover { background: #e0a800; text-decoration: none; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; color: white; font-weight: bold; font-size: 14px; }
        .btn-primary { background: #1a73e8; }
        .btn-success { background: #28a745; }
        .btn-danger { background: #dc3545; }
        .btn-info { background: #17a2b8; }
        .btn-secondary { background: #6c757d; }
        .btn svg { fill: white; }
        .alert { padding: 12px 20px; border-radius: 6px; margin-bottom: 15px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .loading { text-align: center; padding: 20px; color: #666; }
        small { color: #666; font-size: 12px; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 30px; }
        .stat-card { background: #f8f9fa; border-radius: 10px; padding: 25px; text-align: center; }
        .stat-card h3 { font-size: 14px; color: #666; margin-bottom: 5px; }
        .stat-card p { font-size: 28px; font-weight: bold; color: #1a73e8; }
        .actions { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; }
        table th { background: #f0f2f5; padding: 10px; text-align: left; }
        table td { padding: 10px; border-bottom: 1px solid #eee; }
        @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="container">
        @php
            $userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
            $isLoggedIn = isset($_SESSION['user_id']);
            $isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
        @endphp

        <div class="navbar">
            <div class="brand">
                <svg width="28" height="28" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm1-13h-2v6l5.25 3.15L17 12.23l-4-2.37V7z"/></svg>
                Mobile Money
            </div>
            <div class="nav-links">
                @if($isLoggedIn)
                    <span class="user-info">
                        <svg width="16" height="16" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        {{ $userName }}
                    </span>

                    @if($isAdmin)
                        <!-- Menu Admin -->
                        <a href="/admin/dashboard">Admin Dashboard</a>
                        <a href="/admin/users">Utilisateurs</a>
                        <a href="/admin/recharge">Recharger</a>
                        <a href="/admin/transactions">Transactions</a>
                    @else
                        <!-- Menu Utilisateur normal -->
                        <a href="/dashboard">Dashboard</a>
                        <a href="/transfer">Transfert</a>
                        <a href="/history">Historique</a>
                        <a href="/profile">Profil</a>
                    @endif

                    <form action="/logout" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="/login">Connexion</a>
                    <a href="/register">Créer un compte</a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>