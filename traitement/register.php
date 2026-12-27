<?php

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$password = $_POST['password'];

if ($name != '' && $email != '' && $phone != '' && $password != '') {
    $password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $phone, $password]);
        $message = "Inscription réussie.";

    } catch (PDOException $e) {
        $error = "Cet email existe déjà.";
    }
} else {
    $error = "Veuillez remplir tous les champs.";
}
?>