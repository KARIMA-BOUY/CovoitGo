<div class="form-container">
    <h2>Connexion</h2>
    <p class="subtitle">Connectez-vous à votre compte.</p>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login" class="btn">
            Se connecter
        </button>
    </form>

    <p class="form-link">
        Pas encore de compte ?
        <a href="index.php?page=register">Inscription</a>
    </p>
</div>