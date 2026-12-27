
<?php

$sql = "SELECT reservations.*, trips.departure_city,
        trips.arrival_city, trips.trip_date, trips.trip_time,
        trips.price
        FROM reservations
        INNER JOIN trips 
        ON reservations.trip_id = trips.id
        WHERE reservations.passenger_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['user_id']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<section class="section">
    <div class="container">
        <h2 class="reservations-title">Mes réservations</h2>
        <div class="cards">
            <?php if (count($reservations) > 0): ?>
                <?php foreach ($reservations as $reservation): ?>
                    <div class="card">
                        <h3>
                            <?= htmlspecialchars($reservation['departure_city']) ?>
                            →
                            <?= htmlspecialchars($reservation['arrival_city']) ?>
                        </h3>

                        <p>Date : <?= htmlspecialchars($reservation['trip_date']) ?></p>

                        <p>Heure : <?= htmlspecialchars($reservation['trip_time']) ?></p>

                        <p>Places : <?= htmlspecialchars($reservation['seats']) ?></p>

                        <p class="price">
                            <?= htmlspecialchars($reservation['price']) ?> DH
                        </p>

                        <span class="badge">
                            <?= htmlspecialchars($reservation['status']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Vous n'avez pas encore effectué de réservation.</p>

            <?php endif; ?>

        </div>

    </div>

</section>
