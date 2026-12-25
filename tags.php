<?php
$querytag = $conn->query("SELECT * FROM tag");

if (isset($_POST['ajoutertag'])) {
    $stmt = $conn->prepare("INSERT INTO tag (nom) VALUES (?)");
    $stmt->execute([$_POST['nomtag']]);

    header('Location: ../pages/index.php');
    exit;
}

?>
  <!-- Form: Ajouter des tags -->
  <div class="modal fade" id="modalTags" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="POST" action="../pages/index.php">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter des tags</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="tagNoms">Tags (séparés par des virgules)</label>
          <input class="form-control mb-3" id="tagNoms" type="text" placeholder="Nouveau, Promo" name="nomtag">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop" name="ajoutertag">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>


  <!-- Form: Ajouter des tags -->
  <div class="modal fade" id="affichertag" tabindex="-1" aria-labelledby="modalCategorieTitre" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5" id="modalCategorieTitre">Liste des Tags</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>

      <div class="modal-body">
        <ul class="list-group list-group-flush overflow-auto" style="height: 300px;">
          <?php while ($tag = $querytag->fetch(PDO::FETCH_ASSOC)) : ?>
          <li class="list-group-item" value="<?= $tag['id'] ?>"><?= htmlspecialchars($tag['nom']) ?></li>
          <?php endwhile?>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>