<nav class="navbar">
    <div class="navbar-container">
        <a href="/" class="navbar-brand">Mobile Money</a>
        <ul class="navbar-menu">
            <!-- Éléments visibles tout le temps -->
            <li><a href="/login" id="login-link" style="{{ session('user_phone') ? 'display:none' : 'display:block' }}">Connexion</a></li>
            <li><a href="/register" id="register-link" style="{{ session('user_phone') ? 'display:none' : 'display:block' }}">Créer un compte</a></li>
            
            <!-- Éléments visibles seulement quand connecté -->
            <li id="dashboard-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="/dashboard">Tableau de bord</a></li>
            <li id="transfer-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="/transfer">Transférer</a></li>
            <li id="history-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="/history">Historique</a></li>
            <li id="profile-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="/profile">Mon profil</a></li>
            <li id="recharge-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="/recharge">Recharger</a></li>
            <li id="logout-link" style="{{ session('user_phone') ? 'display:block' : 'display:none' }}"><a href="#" onclick="logout()">Déconnexion</a></li>
        </ul>
    </div>
</nav>

<script>
function updateNavbar(phone) {
    if (phone) {
        document.getElementById('login-link').style.display = 'none';
        document.getElementById('register-link').style.display = 'none';
        document.getElementById('dashboard-link').style.display = 'block';
        document.getElementById('transfer-link').style.display = 'block';
        document.getElementById('history-link').style.display = 'block';
        document.getElementById('profile-link').style.display = 'block';
        document.getElementById('recharge-link').style.display = 'block';
        document.getElementById('logout-link').style.display = 'block';
    } else {
        document.getElementById('login-link').style.display = 'block';
        document.getElementById('register-link').style.display = 'block';
        document.getElementById('dashboard-link').style.display = 'none';
        document.getElementById('transfer-link').style.display = 'none';
        document.getElementById('history-link').style.display = 'none';
        document.getElementById('profile-link').style.display = 'none';
        document.getElementById('recharge-link').style.display = 'none';
        document.getElementById('logout-link').style.display = 'none';
    }
}

function logout() {
    sessionStorage.removeItem('user_phone');
    sessionStorage.removeItem('user_name');
    // Appeler API de déconnexion
    fetch('/api/logout', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({})
    }).finally(() => {
        window.location.href = '/login';
    });
}

// Vérifier l'état de connexion au chargement
document.addEventListener('DOMContentLoaded', function() {
    const phone = sessionStorage.getItem('user_phone');
    updateNavbar(phone);
});
</script>