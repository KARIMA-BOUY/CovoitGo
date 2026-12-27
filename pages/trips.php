
<div class="page-header">
    <div class="container">
        <h1>Nos trajets</h1>
        <p>Trouvez le trajet qui vous convient.</p>
    </div>
</div>
<section class="section">
    <div class="container">
        <form method="GET" class="filters">
            <input type="hidden" name="page" value="trips">

            <input type="text"
                   name="departure"
                   placeholder="Ville de départ">

            <input type="text"
                   name="arrival"
                   placeholder="Ville d'arrivée">

            <button type="submit" class="btn">
                Rechercher
            </button>

        </form>

        <div class="section-title">
            <h2>Les trajets disponibles</h2>
        </div>

        <div class="cards">
            <?php foreach ($trips as $trip): ?>
                <div class="card">
                    <span class="badge">Trajet disponible</span>
                    <h3>
                        <?= htmlspecialchars($trip['departure_city']) ?>
                        →
                        <?= htmlspecialchars($trip['arrival_city']) ?>
                    </h3>
                    <p>Conducteur :<?= htmlspecialchars($trip['name']) ?> </p>
                    <p> Date : <?= htmlspecialchars($trip['trip_date']) ?></p>
                    <p> Heure : <?= htmlspecialchars($trip['trip_time']) ?> </p>
                    <p class="price"><?= htmlspecialchars($trip['price']) ?> DH
                    </p>
                    <?php if ($isLoggedIn): ?> <form method="POST">
                            <input type="hidden"
                                   name="trip_id"
                                   value="<?= $trip['id'] ?>">

                            <input type="number"
                                   name="seats"
                                   placeholder="Nombre de places"
                                   min="1"
                                   required>

                            <button type="submit"
                                    name="reserve"
                                    class="btn">
                                Réserver
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
