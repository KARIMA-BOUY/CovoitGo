<?php

$departure = trim($_POST['departure_city']);
$arrival = trim($_POST['arrival_city']);
$date = $_POST['trip_date'];
$time = $_POST['trip_time'];
$price = $_POST['price'];
$seats = $_POST['total_seats'];

if ($departure != '' && $arrival != '' && $price > 0 && $seats > 0) {

    $sql = "INSERT INTO trips(driver_id, departure_city, arrival_city,trip_date, trip_time, price, total_seats)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_SESSION['user_id'],
        $departure,
        $arrival,
        $date,
        $time,
        $price,
        $seats
    ]);

    $message = "Trajet ajouté avec succès.";

} else {

    $error = "Veuillez vérifier les informations.";

}
?>