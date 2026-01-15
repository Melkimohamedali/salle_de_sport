<style>

    .admin-sidebar {
        width: 240px;
        background-color:rgb(17, 143, 21);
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
        background-color: #46a04a;
    }
    
    </style>
    
    
    <div class="admin-sidebar">
        <h4 class="sidebar-title">User Panel</h4>
        <ul class="sidebar-nav">
            <li><a href="{{ route('user.courses.index') }}">📚 Les cours</a></li>
            <li><a href="{{ route('user.subscription.index') }}">💼Les offres</a></li>
            <li><a href="{{ route('user.subscription.show') }}">💳 Mes abonements</a></li>
            <li><a href="{{ route('profile.edit') }}">👤 Mon profil</a></li>
            <li>  
          

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="all: unset; cursor: pointer; color: red;">
                    🚪 Déconnexion
                </button>
            </form></li>
        </ul>
    </div>