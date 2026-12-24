<?php
include 'configue.php';

if (isset($_POST['ajoutercategorie'])) {
    $stmt = $conn->prepare("INSERT INTO categorie (nom) VALUES (?)");
    $stmt->execute([
        $_POST['nomcategorie']
    ]);

    header('Location: admin.php');
    exit;
}
?>