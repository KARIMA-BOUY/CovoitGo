<?php

$id = $_POST['id'];
$sql = "DELETE FROM trips WHERE id = ? AND driver_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $id,
    $_SESSION['user_id']
]);
$message = "Trajet supprimé avec succès.";
?>