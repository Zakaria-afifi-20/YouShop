<?php
if(isset($_POST['ajouterasosier'])){
    $stmt = $conn->prepare("INSERT into tags (id_produit,id_tag) values (?,?)");
    $stmt->execute([$_POST['produitasos'],$_POST['tagasos']]);

    header("location: ./pages/index.php");
}
?>
 <!-- asosier produit avec tag -->
<div class="modal fade" id="modalTagsasosier" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content" method="POST" action="../pages/index.php">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter des tags au produit</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="tagProduit">Produit</label>
          <select class="form-select mb-3" id="tagProduit" name="produitasos">
            <?php while ($prod = $queryprod->fetch(PDO::FETCH_ASSOC)) : ?>
            <option value="<?= $prod['id'] ?>"><?= htmlspecialchars($prod['nom']) ?></option>
            <?php endwhile ?>
          </select>
          <label class="form-label" for="tagProduit">tag</label>
           <select class="form-select mb-3" id="tagProduit" name="tagasos">
            <?php while ($tag = $querytag->fetch(PDO::FETCH_ASSOC)) : ?>
            <option value="<?= $tag['id'] ?>"><?= htmlspecialchars($tag['nom']) ?></option>
            <?php endwhile ?>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop" name="ajouterasosier">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>