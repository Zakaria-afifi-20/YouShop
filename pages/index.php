<?php

include '../configue.php';
include '../categorie.php';
include '../tags.php';
include '../produits.php';
include '../tagproduits.php';

include '../headeradmin.php';


?>


<body>

  <nav class="navbar navbar-dark top-bar">
    <div class="container">
      <span class="navbar-brand">Administration</span>
      <a class="btn btn-light btn-sm rounded-pill" href="catalogue.php">Voir la boutique</a>
    </div>
  </nav>

  <main class="container my-4">

    <!-- The three buttons -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalProduit"> Ajouter un produit</button>
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalCategorie">Ajouter une catégorie</button>
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalTags">Ajouter tag</button>
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalTagsasosier">Ajouter des tags au produit</button>
      <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#afficherCategorie">Afficher les categorie</button>
      <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#affichertag">Afficher les tags</button>
    </div>
       

    <!-- Products table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle bg-white">
        <thead>
          <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Quantité</th>
            <th>Categorie</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($produit = $affichquery->fetch(PDO::FETCH_ASSOC)) : ?>
            <tr>
              <td class="fs-2"><img src="../Assets\images\<?= htmlspecialchars($produit['img'] ?? '') ?>" alt=""></td>
              <td><?= htmlspecialchars($produit['nom']) ?></td>
              <td><?= htmlspecialchars($produit['quantite']) ?></td>
              <td><span class="badge rounded-pill tag"><?= htmlspecialchars($produit['nom_categorie']) ?></span></td>
              <td>
                <button type="button" class="btn btn-shop btn-sm" data-bs-toggle="modal" data-bs-target="#modalModifier">Modifier</button>
                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalSupprimer">Supprimer</button>
              </td>
            </tr>
          <?php endwhile ?>

        </tbody>
      </table>
    </div>
  </main>

 


  <!-- Form: Modifier le produit -->
  <div class="modal fade" id="modalModifier" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5">Modifier le produit</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="modifNom">Nom</label>
          <input class="form-control mb-3" id="modifNom" type="text">
          <label class="form-label" for="modifImage">Image</label>
          <input class="form-control mb-3" id="modifImage" type="file" accept="image/*">
          <label class="form-label" for="modifQuantite">Quantité</label>
          <input class="form-control mb-3" id="modifQuantite" type="number" min="0">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Form: Supprimer le produit -->
  <div class="modal fade" id="modalSupprimer" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5">Supprimer le produit</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <p>Voulez-vous vraiment supprimer ce produit ?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop">Supprimer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap JavaScript: only needed to open the pop-up forms -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>