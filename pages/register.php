<div class="form-container">
    <h2>Créer un compte</h2>
    <p class="subtitle">Inscrivez-vous sur CovoitGo.</p>

    <form method="POST">
        <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="register" class="btn">
            S'inscrire
        </button>
    </form>

    <p class="form-link">
        Déjà inscrit ?
        <a href="index.php?page=login">Connexion</a>
    </p>
</div>