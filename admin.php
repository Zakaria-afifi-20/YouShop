<?php
include 'configue.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administration - Ma Boutique Tech</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <!-- Our own CSS (keep it after Bootstrap) -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-dark top-bar">
    <div class="container">
      <span class="navbar-brand">Administration</span>
      <a class="btn btn-light btn-sm rounded-pill" href="index.php">Voir la boutique</a>
    </div>
  </nav>

  <main class="container my-4">

    <!-- The three buttons -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalProduit">+ Ajouter un produit</button>
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalCategorie">+ Ajouter une catégorie</button>
      <button type="button" class="btn btn-shop" data-bs-toggle="modal" data-bs-target="#modalTags">+ Ajouter des tags</button>
    </div>

    <!-- Products table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle bg-white">
        <thead>
          <tr><th>Image</th><th>Nom</th><th>Quantité</th><th>Tags</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <tr>
            <td class="fs-2"><img src="" alt=""></td>
            <td>Ordinateur portable</td>
            <td>8</td>
            <td><span class="badge rounded-pill tag">Bureautique</span> <span class="badge rounded-pill tag">Nouveau</span></td>
            <td>
              <button type="button" class="btn btn-shop btn-sm" data-bs-toggle="modal" data-bs-target="#modalModifier">Modifier</button>
              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalSupprimer">Supprimer</button>
            </td>
          </tr>
          <tr>
            <td class="fs-2">⌚</td>
            <td>Montre connectée</td>
            <td>15</td>
            <td><span class="badge rounded-pill tag">Santé</span> <span class="badge rounded-pill tag">Promo</span></td>
            <td>
              <button type="button" class="btn btn-shop btn-sm" data-bs-toggle="modal" data-bs-target="#modalModifier">Modifier</button>
              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalSupprimer">Supprimer</button>
            </td>
          </tr>
          <tr>
            <td class="fs-2">🎧</td>
            <td>Casque sans fil</td>
            <td>23</td>
            <td><span class="badge rounded-pill tag">Bluetooth</span> <span class="badge rounded-pill tag">Musique</span></td>
            <td>
              <button type="button" class="btn btn-shop btn-sm" data-bs-toggle="modal" data-bs-target="#modalModifier">Modifier</button>
              <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalSupprimer">Supprimer</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- Form: Ajouter un produit -->
  <div class="modal fade" id="modalProduit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter un produit</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="ajoutNom">Nom</label>
          <input class="form-control mb-3" id="ajoutNom" type="text">
          <label class="form-label" for="ajoutImage">Image</label>
          <input class="form-control mb-3" id="ajoutImage" type="file" accept="image/*">
          <label class="form-label" for="ajoutQuantite">Quantité</label>
          <input class="form-control mb-3" id="ajoutQuantite" type="number" min="0">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Form: Ajouter une catégorie -->
  <div class="modal fade" id="modalCategorie" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter une catégorie</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="categorieNom">Nom de la catégorie</label>
          <input class="form-control mb-3" id="categorieNom" type="text">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Form: Ajouter des tags -->
  <div class="modal fade" id="modalTags" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5">Ajouter des tags</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label class="form-label" for="tagProduit">Produit</label>
          <select class="form-select mb-3" id="tagProduit">
            <option>Ordinateur portable</option>
            <option>Montre connectée</option>
            <option>Casque sans fil</option>
          </select>
          <label class="form-label" for="tagNoms">Tags (séparés par des virgules)</label>
          <input class="form-control mb-3" id="tagNoms" type="text" placeholder="Nouveau, Promo">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-shop">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>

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
