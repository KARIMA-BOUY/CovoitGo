
<?php
session_start();

require_once __DIR__ . '/config/database.php';


$message = '';
$error = '';


$page = $_GET['page'] ?? 'home';


if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if ($name != '' && $email != '' && $password != '') {

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, phone, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $phone, $password]);

        $message = "Inscription réussie.";

    } else {
        $error = "Veuillez remplir les champs.";
    }
}

if (isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header('Location: index.php');
        exit;

    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}

if (isset($_POST['add_trip'])) {

    if (isset($_SESSION['user_id'])) {

        $departure = trim($_POST['departure_city']);
        $arrival = trim($_POST['arrival_city']);
        $date = $_POST['trip_date'];
        $time = $_POST['trip_time'];
        $price = $_POST['price'];
        $seats = $_POST['total_seats'];

        if ($departure != '' && $arrival != '' && $price > 0 && $seats > 0) {

            $sql = "INSERT INTO trips
                    (driver_id, departure_city, arrival_city,
                    trip_date, trip_time, price, total_seats)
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

    } else {
        $error = "Connectez-vous pour ajouter un trajet.";
    }
}

$sql = "SELECT trips.*, users.name
        FROM trips
        INNER JOIN users ON trips.driver_id = users.id";

$params = [];

if (!empty($_GET['departure'])) {
    $sql .= " WHERE departure_city LIKE ?";
    $params[] = '%' . $_GET['departure'] . '%';
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CovoitGo</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>CovoitGo</h1>

    <a href="index.php">Accueil</a>
    <a href="index.php?page=trips">Trajets</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <a href="index.php?page=add-trip">Ajouter un trajet</a>
        <a href="index.php?logout=1">Déconnexion</a>

    <?php else: ?>

        <a href="index.php?page=login">Connexion</a>
        <a href="index.php?page=register">Inscription</a>

    <?php endif; ?>
</header>

<main>

    <?php if ($message != ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($error != ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>


    <?php if ($page == 'register'): ?>

        <h2>Inscription</h2>

        <form method="POST">
            <input type="text" name="name" placeholder="Nom" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="phone" placeholder="Téléphone">
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit" name="register">S'inscrire</button>
        </form>


    <?php elseif ($page == 'login'): ?>

        <h2>Connexion</h2>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit" name="login">Se connecter</button>
        </form>


    <?php elseif ($page == 'add-trip'): ?>

        <h2>Ajouter un trajet</h2>

        <?php if (isset($_SESSION['user_id'])): ?>

            <form method="POST">

                <input type="text" name="departure_city" placeholder="Ville de départ" required>

                <input type="text" name="arrival_city" placeholder="Ville d'arrivée" required>

                <input type="date" name="trip_date" required>

                <input type="time" name="trip_time" required>

                <input type="number" name="price" placeholder="Prix" min="0.01" step="0.01" required>

                <input type="number" name="total_seats" placeholder="Nombre de places" min="1" required>

                <button type="submit" name="add_trip">Ajouter</button>

            </form>

        <?php else: ?>

            <p>Connectez-vous pour ajouter un trajet.</p>

        <?php endif; ?>


    <?php else: ?>

        <h2>Rechercher un trajet</h2>

        <form method="GET">
            <input type="hidden" name="page" value="trips">
            <input type="text" name="departure" placeholder="Ville de départ">
            <button type="submit">Rechercher</button>
        </form>

        <h2>Les trajets disponibles</h2>

        <?php foreach ($trips as $trip): ?>

            <div class="card">

                <h3>
                    <?= htmlspecialchars($trip['departure_city']) ?>
                    →
                    <?= htmlspecialchars($trip['arrival_city']) ?>
                </h3>

                <p>Conducteur : <?= htmlspecialchars($trip['name']) ?></p>
                <p>Date : <?= htmlspecialchars($trip['trip_date']) ?></p>
                <p>Heure : <?= htmlspecialchars($trip['trip_time']) ?></p>
                <p>Prix : <?= htmlspecialchars($trip['price']) ?> DH</p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<footer>
    <p>© 2026 CovoitGo</p>
</footer>

</body>
</html>
