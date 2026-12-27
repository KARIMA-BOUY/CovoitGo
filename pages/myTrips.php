
<section class="section">

    <h2 class="section-title">Mes trajets</h2>
    <?php
    $sql = "SELECT * FROM trips WHERE driver_id = ?";$stmt = $pdo->prepare($sql);
    $stmt->execute([$_SESSION['user_id']]); 
    $myTrips = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="cards">
        <?php if (count($myTrips) > 0): ?>
            <?php foreach ($myTrips as $trip): ?>
                <div class="card">
                    <h3>
                        <?= htmlspecialchars($trip['departure_city']) ?>
                        →
                        <?= htmlspecialchars($trip['arrival_city']) ?>
                    </h3>

                    <p>Date : <?= htmlspecialchars($trip['trip_date']) ?></p>
                    <p>Heure : <?= htmlspecialchars($trip['trip_time']) ?></p>
                    <p>Prix : <?= htmlspecialchars($trip['price']) ?> DH</p>
                    <p>Places : <?= htmlspecialchars($trip['total_seats']) ?></p>

                    <div class="trip-actions">

                        <a class="btn" href="index.php?page=edit-trip&id=<?= $trip['id'] ?>">
                            Modifier
                        </a>

                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $trip['id'] ?>">

                            <button type="submit" name="delete_trip" class="btn btn-delete">
                                Supprimer
                            </button>
                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Vous n'avez pas encore ajouté de trajets.</p>

        <?php endif; ?>

    </div>

</section>
