<?php
include 'configue.php';
$query = mysqli_query($conn, "select * from produit")

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ma Boutique Tech</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Our own CSS (keep it after Bootstrap) -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Top bar -->
    <nav class="navbar navbar-dark top-bar">
        <div class="container">
            <a class="navbar-brand" href="#">YouShop</a>
            <button type="button" class="btn btn-light rounded-pill">🛒 Panier (0)</button>
        </div>
    </nav>

    <!-- Dashboard: shop summary (change the numbers by hand) -->
    <section class="container mt-3" aria-label="Tableau de bord">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="stat-box">
                    <span class="stat-icon">📦</span>
                    <strong class="stat-number">3</strong>
                    <span>Produits</span>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="stat-box">
                    <span class="stat-icon">🗂️</span>
                    <strong class="stat-number">3</strong>
                    <span>Catégories</span>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="stat-box">
                    <span class="stat-icon">🏷️</span>
                    <strong class="stat-number">1</strong>
                    <span>Promotion</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Page title -->
    <header class="container text-center hero my-4">
        <h1>La technologie qui simplifie votre quotidien.</h1>
        <p class="text-muted">Livraison rapide partout au Maroc.</p>
    </header>

    <!-- Search bar: category list + search field + button -->
    <section class="container mb-4">
        <form class="row g-2" role="search">
            <div class="col-12 col-md-3">
                <select class="form-select" name="categorie" aria-label="Catégorie">
                    <option value="">Toutes les catégories</option>
                    <option value="ordinateurs">Ordinateurs</option>
                    <option value="montres">Montres connectées</option>
                    <option value="audio">Audio</option>
                </select>
            </div>
            <div class="col-12 col-md-7">
                <input type="search" class="form-control" name="recherche" placeholder="Rechercher un produit..." aria-label="Rechercher un produit">
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-shop w-100">Rechercher</button>
            </div>
        </form>
    </section>

    <!-- Product list -->
    <main class="container mb-5">
        <div class="row g-4">

            <!-- Product 1 (col-12: phone, col-md-4: 3 cards per row on larger screens) -->
            <?php
            while ($user = mysqli_fetch_assoc($query)): ?>

                <div class="col-12 col-md-4">
                    <div class="card h-100 text-center product-card">
                        <div class="card-header category"><?=  $user['nom'] ?></div>
                        <div class="product-image"><img src="Assets\images\<?=  $user['img'] ?>" alt=""></div>
                        <div class="card-body">
                            <h2 class="card-title h5"><?=  $user['nom'] ?></h2>
                            <p class="price"><?=  $user['prix'] ?>DH</p>
                            <div class="mb-3">
                                <span class="badge rounded-pill tag">Bureautique</span>
                                <span class="badge rounded-pill tag">Nouveau</span>
                            </div>
                            <button type="button" class="btn btn-shop w-100 rounded-pill">Ajouter au panier</button>
                        </div>
                    </div>
                </div>

            <?php endwhile ?>

        </div>
    </main>

    <!-- Footer -->
    <footer class="site-footer text-center py-3">
        © 2026 Ma Boutique Tech. Tous droits réservés.
    </footer>

</body>

</html>