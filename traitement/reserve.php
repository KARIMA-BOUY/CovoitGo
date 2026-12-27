
<?php

$tripId = $_POST['trip_id'];
$seats = $_POST['seats'];

$userId = $_SESSION['user_id'];
$sql = "SELECT * FROM trips WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$tripId]);

$trip = $stmt->fetch(PDO::FETCH_ASSOC);
if ($trip) {
    if ($trip['driver_id'] == $userId) {
        $error = "Vous ne pouvez pas réserver votre propre trajet.";
    } elseif ($seats <= 0) {
        $error = "Nombre de places invalide.";
    } else {
        $sql = "SELECT SUM(seats) AS total
                FROM reservations
                WHERE trip_id = ?
                AND status != 'cancelled'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$tripId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $reservedSeats = $result['total'] ?? 0;
        $availableSeats = $trip['total_seats'] - $reservedSeats;
        if ($seats > $availableSeats) {
            $error = "Places insuffisantes.";

        } else {
            $sql = "INSERT INTO reservations
                    (trip_id, passenger_id, seats, status)
                    VALUES (?, ?, ?, 'pending')";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $tripId,
                $userId,
                $seats
            ]);
            $message = "Réservation effectuée avec succès.";
        }
    }

} else {
    $error = "Trajet introuvable.";
}
?>
