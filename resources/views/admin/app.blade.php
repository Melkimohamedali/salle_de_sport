<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<style>
    /* Container principal en flex */
/* Container principal en flex */
.d-flex {
    display: flex;
    min-height: 100vh;
    overflow-x: hidden;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #343a40;
    color: #fff;
    padding: 20px;
    position: fixed; /* Fixe la sidebar à gauche */
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 1000; /* Assure que la sidebar est toujours devant */
}

/* Sidebar - ajustement des liens */
.sidebar h4 {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    color: #ffc107;
}

.sidebar .nav {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar .nav-item {
    margin-bottom: 10px;
}

.sidebar .nav-link {
    color: #ffffff;
    text-decoration: none;
    padding: 8px 12px;
    display: block;
    border-radius: 4px;
    transition: background 0.3s;
}

.sidebar .nav-link:hover {
    background-color: #495057;
}

/* Contenu principal */
.flex-fill {
    flex: 1;
    padding: 20px;
    background-color: #f8f9fa;
    margin-left: 250px; /* Ajouté pour que le contenu ne soit pas derrière la sidebar */
    transition: margin-left 0.3s;
}

/* Pour rendre la page responsive (mobile) */
@media (max-width: 768px) {
    .sidebar {
        width: 200px;
    }

    .flex-fill {
        margin-left: 200px; /* Ajuster la marge pour les petits écrans */
    }
}


</style>
<body>
<div class="d-flex">
    @include('admin.sidebar') <!-- Inclusion de la sidebar -->

    <div class="flex-fill ">
        @yield('content')
    </div>
</div>
</body>
</html>


