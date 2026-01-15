<div class="login-form">
    <h2>Connexion</h2>
    
    <!-- Affichage des erreurs -->
    @if($errors->any())
        <div class="error-message">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input 
                type="email" 
                id="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus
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

        <!-- Se souvenir de moi -->
        <div class="remember-me">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Se souvenir de moi</label>
        </div>

        <!-- Bouton de soumission -->
        <button type="submit" class="submit-btn">Se connecter</button>

        <!-- Lien mot de passe oublié -->
        <div class="forgot-password">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>
    </form>

    <!-- Lien vers l'inscription -->
    <div class="register-link">
        <p>Pas encore membre ? <a href="{{ route('register') }}">S'inscrire</a></p>
    </div>
</div>

<style>
    .login-form {
        max-width: 400px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .login-form h2 {
        text-align: center;
        color: #1a1a1a;
        margin-bottom: 1.5rem;
        font-size: 1.8rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #333;
    }

    .form-group input {
        width: 100%;
        padding: 0.8rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
        transition: border-color 0.3s;
    }

    .form-group input:focus {
        border-color: #ff6b6b;
        outline: none;
    }

    .remember-me {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .remember-me input {
        margin-right: 0.5rem;
    }

    .submit-btn {
        width: 100%;
        padding: 0.8rem;
        background-color: #ff6b6b;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .submit-btn:hover {
        background-color: #ff5252;
    }

    .forgot-password {
        text-align: center;
        margin-top: 1rem;
    }

    .forgot-password a {
        color: #666;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }

    .forgot-password a:hover {
        color: #ff6b6b;
        text-decoration: underline;
    }

    .register-link {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid #eee;
    }

    .register-link a {
        color: #ff6b6b;
        text-decoration: none;
        font-weight: 500;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    .error-message {
        color: #e74c3c;
        background-color: #fde8e8;
        padding: 0.8rem;
        border-radius: 4px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
    }

    .error-message p {
        margin: 0;
    }
</style>