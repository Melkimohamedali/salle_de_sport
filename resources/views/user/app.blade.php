<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'User')</title>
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
    @include('user.sidebar') <!-- Inclusion de la sidebar -->

    <div class="flex-fill ">
        @yield('content')
    </div>
</div>
</body>
</html>

