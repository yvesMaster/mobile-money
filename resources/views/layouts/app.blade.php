<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mobile Money')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('components.navbar')
    
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('content')
    </div>
    
    <script>
        // Stocker le numéro de téléphone dans sessionStorage
        function setPhone(phone) {
            sessionStorage.setItem('user_phone', phone);
            // Mettre à jour la navbar
            if (typeof updateNavbar === 'function') {
                updateNavbar(phone);
            }
        }
        
        function getPhone() {
            return sessionStorage.getItem('user_phone');
        }
        
        function getUserName() {
            return sessionStorage.getItem('user_name');
        }
        
        // Vérifier si l'utilisateur est connecté avant d'accéder aux pages protégées
        function requireAuth() {
            const phone = getPhone();
            if (!phone) {
                window.location.href = '/login';
                return false;
            }
            return true;
        }
    </script>
    
    @stack('scripts')
</body>
</html>