
@extends('user.app')

@section('content')
<div class="profile-container">
    <!-- Section d'informations du profil -->
    <div class="profile-section">
        <div class="profile-header">
            <h2 class="profile-title">Informations du Profil</h2>
            <p class="profile-subtitle">Mettez à jour les informations de votre compte</p>
        </div>
        <div class="profile-content">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- Section de changement de mot de passe -->
    <div class="profile-section">
        <div class="profile-header">
            <h2 class="profile-title">Changer le Mot de Passe</h2>
            <p class="profile-subtitle">Assurez-vous d'utiliser un mot de passe sécurisé</p>
        </div>
        <div class="profile-content">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <!-- Section de suppression du compte -->
    <div class="profile-section danger-zone">
        <div class="profile-header">
            <h2 class="profile-title">Supprimer le Compte</h2>
            <p class="profile-subtitle">Cette action est irréversible</p>
        </div>
        <div class="profile-content">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>

<style>
    /* Styles de base */
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    .profile-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .profile-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .profile-header {
        padding: 1.5rem 2rem;
        border-bottom: 1px solid #f0f0f0;
        background: linear-gradient(to right, #f8fafc, #ffffff);
    }

    .profile-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .profile-subtitle {
        color: #64748b;
        font-size: 0.95rem;
    }

    .profile-content {
        padding: 2rem;
    }

    /* Zone dangereuse */
    .danger-zone {
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .danger-zone .profile-header {
        background: linear-gradient(to right, #fef2f2, #ffffff);
        border-bottom: 1px solid rgba(239, 68, 68, 0.1);
    }

    .danger-zone .profile-title {
        color: #dc2626;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            padding: 1rem 0.5rem;
        }

        .profile-header {
            padding: 1rem 1.5rem;
        }

        .profile-content {
            padding: 1.5rem;
        }
    }

    /* Styles pour les formulaires inclus */
    .profile-content form {
        display: grid;
        gap: 1.5rem;
    }

    .profile-content .form-group {
        margin-bottom: 1.5rem;
    }

    .profile-content label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #334155;
    }

    .profile-content input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .profile-content input:focus {
        border-color: #6366f1;
        outline: none;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

   

    

    *{
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
    }
</style>

@endsection
