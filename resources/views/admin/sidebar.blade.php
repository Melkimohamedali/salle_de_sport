<style>

.admin-sidebar {
    width: 240px;
    background-color: #1d1f21;
    color: white;
    height: 100vh;
    padding: 20px;
    position: fixed;
}

.sidebar-title {
    font-size: 1.4rem;
    margin-bottom: 20px;
    text-align: center;
    color: #f8f9fa;
}

.sidebar-nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav li {
    margin-bottom: 15px;
}

.sidebar-nav a {
    color: white;
    text-decoration: none;
    padding: 10px;
    display: block;
    border-radius: 6px;
    transition: background 0.2s;
}

.sidebar-nav a:hover {
    background-color: #343a40;
}

</style>


<div class="admin-sidebar">
    <h4 class="sidebar-title">Admin Panel</h4>
    <ul class="sidebar-nav">
        <li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
        <li><a href="{{ route('admin.users.index') }}">👤 Utilisateurs</a></li>
        <li><a href="{{ route('admin.coach.index') }}">🧑‍🏫 Gérer les coachs </a></li>
        <li><a href="{{ route('equipements.index') }}">🛠️ Équipements</a></li>
        <li><a href="{{ route('salles.index') }}">🏟️ Salles  </a></li>
        <li><a href="{{ route('specialites.index') }}">🎓 Spécialités </a></li>
        <li><a href="{{ route('admin.courses.index') }}">📚 Cours </a></li>
        <li><a href="{{ route('admin.subscription_offers.index') }}">💼 Offres d'abonnement </a></li>
        <li><a href="{{ route('admin.subscriptions.index') }}">💳 Paiements</a></li>
        

               
        <li>  
          

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="all: unset; cursor: pointer; color: red;">
                    🚪 Déconnexion
                </button>
            </form></li>
    </ul>
</div>