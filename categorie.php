<?php

$querycategorie = $conn->query("SELECT * FROM categorie");
if (isset($_POST['ajoutercategorie'])) {
    $stmt = $conn->prepare("INSERT INTO categorie (nom) VALUES (?)");
    $stmt->execute([
        $_POST['nomcategorie']
    ]);

    header('Location: ../pages/index.php');
    exit;
}
if(isset($_POST['affichecategorie']))
  {
    $stmt =$conn->prepare("SELECT * FROM categorie");
    
  }
?>

  <!-- Form: Ajouter une catégorie -->
  <div class="modal fade" id="modalCategorie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="POST" action="../pages/index.php">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter une catégorie</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="categorieNom">Nom de la catégorie</label>
          <input class="form-control mb-3" id="categorieNom" type="text" name="nomcategorie">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop" name="ajoutercategorie">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

    <!-- affichage des catégories -->
  <div class="modal fade" id="afficherCategorie" tabindex="-1" aria-labelledby="modalCategorieTitre" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5" id="modalCategorieTitre">Liste des catégories</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <div class="modal-body">
        <ul class="list-group list-group-flush overflow-auto" style="height: 300px;">
          <?php while ($cat = $querycategorie->fetch(PDO::FETCH_ASSOC)) : ?>
          <li class="list-group-item" value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></li>
          <?php endwhile?>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>