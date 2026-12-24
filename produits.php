<?php
include 'configue.php';

if (isset($_POST['ajouterproduit'])) {
    $stmt = $conn->prepare("INSERT INTO produit (nom, img, prix, quantite, id_categorie) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'],
        $_POST['img'],          
        $_POST['prix'],
        $_POST['quantite'],
        $_POST['id_categorie']
    ]);

    header('Location: admin.php');
    exit;
}
$affichquery = $conn->query("SELECT p.*, c.nom AS nom_categorie FROM produit p LEFT JOIN categorie c ON p.id_categorie = c.id ORDER BY p.id DESC");
$querycategorie = $conn->query("SELECT * FROM categorie");
?>