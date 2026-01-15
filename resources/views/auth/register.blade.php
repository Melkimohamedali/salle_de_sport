<div class="register-form-container">
    <div class="register-form">
        <h2>Créer un compte</h2>
        
        @if($errors->any())
            <div class="form-errors">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Nom -->
            <div class="form-group">
                <label for="name">Nom complet</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    value="{{ old('name') }}" 
                    required 
                    autofocus
                    placeholder="Votre nom"
                >
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Adresse email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    required
                    placeholder="votre@email.com"
                >
            </div>

            <!-- Mot de passe -->
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required
                    placeholder="••••••••"
                >
            </div>

            <!-- Confirmation mot de passe -->
            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required
                    placeholder="••••••••"
                >
            </div>

            <!-- Bouton d'inscription -->
            <button type="submit" class="submit-btn">
                S'inscrire
            </button>

            <!-- Lien vers connexion -->
            <div class="login-link">
                <p>Déjà membre ? <a href="{{ route('login') }}">Se connecter</a></p>
            </div>
        </form>
    </div>
</div>

<style>
    .register-form-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-color: #f8f9fa;
        padding: 20px;
    }

    .register-form {
        width: 100%;
        max-width: 450px;
        padding: 2.5rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .register-form h2 {
        text-align: center;
        color: #1a1a1a;
        margin-bottom: 1.8rem;
        font-size: 1.8rem;
        font-weight: 700;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.6rem;
        font-weight: 500;
        color: #333;
        font-size: 0.95rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.9rem 1rem;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-group input:focus {
        border-color: #ff6b6b;
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
        margin-top: 0.5rem;
        background-color: #ff6b6b;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background-color: #ff5252;
        transform: translateY(-2px);
    }

    .login-link {
        text-align: center;
        margin-top: 1.8rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f0f0f0;
        color: #666;
        font-size: 0.95rem;
    }

    .login-link a {
        color: #ff6b6b;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }

    .login-link a:hover {
        color: #ff5252;
        text-decoration: underline;
    }

    .form-errors {
        color: #e74c3c;
        background-color: #fde8e8;
        padding: 0.8rem 1rem;
        border-radius: 6px;
        margin-bottom: 1.8rem;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .form-errors p {
        margin: 0;
    }

    @media (max-width: 480px) {
        .register-form {
            padding: 1.8rem;
        }
        
        .register-form h2 {
            font-size: 1.6rem;
        }
    }
    /*font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";*/
</style>

