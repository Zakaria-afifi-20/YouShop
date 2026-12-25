<?php

$querycategorie = $conn->query("SELECT * FROM categorie");
if (isset($_POST['ajouterproduit'])) {
    $stmt = $conn->prepare("INSERT INTO produit (nom, img, prix, quantite, id_categorie) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['nom'],
        $_POST['img'],          
        $_POST['prix'],
        $_POST['quantite'],
        $_POST['id_categorie']
    ]);

    header('Location: ./pages/index.php');
    exit;
}
$affichquery = $conn->query("SELECT p.*, c.nom AS nom_categorie FROM produit p LEFT JOIN categorie c ON p.id_categorie = c.id ORDER BY p.id DESC");
$queryprod = $conn->query("SELECT * FROM produit");
?>


 <!-- Form: Ajouter un produit -->
  <div class="modal fade" id="modalProduit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="POST" action="../pages/index.php">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter un produit</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="ajoutNom">Nom</label>
          <input class="form-control mb-3" id="ajoutNom" type="text" name="nom" required>
          <label class="form-label" for="ajoutImage">Image</label>
          <input class="form-control mb-3" id="ajoutImage" type="file" accept="image/*" name="img">
          <label class="form-label" for="ajoutPrix">Prix</label>
          <input class="form-control mb-3" id="ajoutPrix" type="number" min="0" step="0.01" name="prix" required>
          <label class="form-label" for="ajoutQuantite">Quantité</label>
          <input class="form-control mb-3" id="ajoutQuantite" type="number" min="0" name="quantite" required>
          <label class="form-label" for="categorieProduit">Categorie</label>
          <select class="form-select mb-3" id="categorieProduit" name="id_categorie">
            <?php while ($cat = $querycategorie->fetch(PDO::FETCH_ASSOC)) : ?>
              <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
            <?php endwhile ?>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop" name="ajouterproduit">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>