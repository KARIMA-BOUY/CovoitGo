<?php

$id = $_POST['id'];
$departure = trim($_POST['departure_city']);
$arrival = trim($_POST['arrival_city']);
$date = $_POST['trip_date'];
$time = $_POST['trip_time'];
$price = $_POST['price'];
$seats = $_POST['total_seats'];

if ($departure != '' && $arrival != '' && $price > 0 && $seats > 0) {

    $sql = "UPDATE trips
            SET departure_city = ?,
                arrival_city = ?,
                trip_date = ?,
                trip_time = ?,
                price = ?,
                total_seats = ?
            WHERE id = ? AND driver_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $departure,
        $arrival,
        $date,
        $time,
        $price,
        $seats,
        $id,
        $_SESSION['user_id']
    ]);

    $message = "Trajet modifié avec succès.";

} else {

    $error = "Veuillez vérifier les informations.";

}
?>