<nav>

    <a href="index.php">Accueil</a>

    <a href="index.php?page=trips">Trajets</a>

    <?php if ($isLoggedIn): ?>

        <a href="index.php?page=add-trip">Ajouter un trajet</a>

        <a href="index.php?page=my-trips">Mes trajets</a>

        <a href="index.php?page=reservations">Mes réservations</a>

        <a href="index.php?logout=1">Déconnexion</a>

    <?php else: ?>

        <a href="index.php?page=login">Connexion</a>

        <a href="index.php?page=register">Inscription</a>

    <?php endif; ?>

</nav>

    </div>
</header>

<main>