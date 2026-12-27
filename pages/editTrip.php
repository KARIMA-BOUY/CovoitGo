
<?php
$id = (int) ($_GET['id'] ?? 0);
$sql = "SELECT * FROM trips WHERE id = ? AND driver_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $_SESSION['user_id']]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<div class="form-container">

    <h2>Modifier mon trajet</h2>
    <p class="subtitle">Modifiez les informations de votre trajet.</p>

    <?php if ($trip): ?>

        <form method="POST">

            <input type="hidden" name="id" value="<?= $trip['id'] ?>">

            <div class="form-group">
                <label>Ville de départ</label>
                <input type="text" name="departure_city"
                       value="<?= htmlspecialchars($trip['departure_city']) ?>" required>
            </div>

            <div class="form-group">
                <label>Ville d'arrivée</label>
                <input type="text" name="arrival_city"
                       value="<?= htmlspecialchars($trip['arrival_city']) ?>" required>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="trip_date"
                       value="<?= htmlspecialchars($trip['trip_date']) ?>" required>
            </div>

            <div class="form-group">
                <label>Heure</label>
                <input type="time" name="trip_time"
                       value="<?= htmlspecialchars($trip['trip_time']) ?>" required>
            </div>

            <div class="form-group">
                <label>Prix (DH)</label>
                <input type="number" name="price"
                       value="<?= htmlspecialchars($trip['price']) ?>"
                       min="0.01" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Nombre de places</label>
                <input type="number" name="total_seats"
                       value="<?= htmlspecialchars($trip['total_seats']) ?>"
                       min="1" required>
            </div>

            <button type="submit" name="edit_trip" class="btn">
                Modifier le trajet
            </button>

        </form>

    <?php else: ?>

        <p>Trajet introuvable.</p>

    <?php endif; ?>

</div>
