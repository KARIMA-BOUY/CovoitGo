
<?php

session_start();
require_once 'config/database.php';

$message = '';
$error = '';
$page = $_GET['page'] ?? 'home';
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();

    header('Location: index.php');
    exit;
}

$isLoggedIn = isset($_SESSION['user_id']);
if (
    in_array($page, ['add-trip', 'my-trips', 'edit-trip', 'reservations'])
    && !$isLoggedIn
) {
    header('Location: index.php?page=login');
    exit;
}
if (isset($_POST['register'])) {
    require 'traitement/register.php';
}
if (isset($_POST['login'])) {
    require 'traitement/login.php';
}
if (isset($_POST['add_trip']) && $isLoggedIn) {
    require 'traitement/addTips.php';
}
if (isset($_POST['edit_trip']) && $isLoggedIn) {
    require 'traitement/edit.php';
}
if (isset($_POST['delete_trip']) && $isLoggedIn) {
    require 'traitement/delete.php';
}
if (isset($_POST['reserve']) && $isLoggedIn) {
    require 'traitement/reserve.php';
}
$sql = "SELECT trips.*, users.name FROM trips
        INNER JOIN users 
        ON trips.driver_id = users.id";

$params = [];
$departure = trim($_GET['departure'] ?? '');
$arrival = trim($_GET['arrival'] ?? '');

// Recherche par ville de départ
if ($departure != '') {
    $sql .= " WHERE trips.departure_city LIKE ?";
    $params[] = '%' . $departure . '%';
}
if ($arrival != '') {
    if (count($params) == 0) {
        $sql .= " WHERE trips.arrival_city LIKE ?";
    } else {
        $sql .= " AND trips.arrival_city LIKE ?";
    }
    $params[] = '%' . $arrival . '%';
}
$sql .= " ORDER BY trips.trip_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

require 'includes/header.php';
require 'includes/navbar.php';
if ($message != '') {
    echo '<p>' . htmlspecialchars($message) . '</p>';
}
if ($error != '') {
    echo '<p>' . htmlspecialchars($error) . '</p>';
}
if ($page == 'register') {
    require 'pages/register.php';
} elseif ($page == 'login') {
    require 'pages/login.php';
} elseif ($page == 'add-trip') {
    require 'pages/add-trip.php';
} elseif ($page == 'trips') {
    require 'pages/trips.php';
} elseif ($page == 'my-trips') {
    require 'pages/myTrips.php';
} elseif ($page == 'edit-trip') {
    require 'pages/editTrip.php';
} elseif ($page == 'reservations') {
    require 'pages/reservations.php';
} else {
    require 'pages/home.php';
}
?>
