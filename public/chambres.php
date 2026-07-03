<?php
// public/chambres.php
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

// Filtres
$where = "statut = 'disponible'";
$params = [];

if(isset($_GET['type']) && !empty($_GET['type'])) {
    $where .= " AND type = ?";
    $params[] = $_GET['type'];
}

if(isset($_GET['search']) && !empty($_GET['search'])) {
    $where .= " AND (numero LIKE ? OR description LIKE ?)";
    $search = '%' . $_GET['search'] . '%';
    $params[] = $search;
    $params[] = $search;
}

// Récupération des chambres
$query = "SELECT * FROM chambres WHERE $where ORDER BY prix_nuit ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$chambres = $stmt->fetchAll();

// Récupération des types pour le filtre
$types = $pdo->query("SELECT DISTINCT type FROM chambres")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Chambres - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_visiteur.php'; ?>

    <div class="py-20">
        <div class="container mx-auto px-4">
            <!-- En-tête -->
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-serif text-[#0A0F2C] mb-2">Nos Chambres</h1>
                <div class="section-divider"></div>
                <p class="text-gray-600 mt-4">Découvrez notre sélection de chambres d'exception</p>
            </div>

            <!-- Filtres -->
            <div class="bg-white rounded-2xl shadow-xl p-6 mb-8">
                <form method="GET" action="" class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="label text-[#0A0F2C] font-semibold">
                            <i class="fas fa-search text-[#C9A84C] mr-2"></i> Rechercher
                        </label>
                        <input type="text" name="search" class="input input-bordered w-full focus:border-[#C9A84C]" 
                               placeholder="Numéro de chambre..." value="<?= $_GET['search'] ?? '' ?>">
                    </div>
                    <div class="flex-1">
                        <label class="label text-[#0A0F2C] font-semibold">
                            <i class="fas fa-filter text-[#C9A84C] mr-2"></i> Type de chambre
                        </label>
                        <select name="type" class="select select-bordered w-full focus:border-[#C9A84C]">
                            <option value="">Tous les types</option>
                            <?php foreach($types as $t): ?>
                            <option value="<?= $t['type'] ?>" <?= ($_GET['type'] ?? '') === $t['type'] ? 'selected' : '' ?>>
                                <?= typeChambre($t['type']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="btn btn-gold text-white px-8">
                            <i class="fas fa-search mr-2"></i> Filtrer
                        </button>
                        <a href="chambres.php" class="btn btn-ghost ml-2">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Résultats -->
            <?php if(count($chambres) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($chambres as $chambre): ?>
                <div class="card bg-white shadow-xl card-hover rounded-2xl overflow-hidden room-card"
                     data-title="Chambre <?= $chambre['numero'] ?>" 
                     data-type="<?= $chambre['type'] ?>">
                    <figure class="relative h-64">
                        <img src="<?= $chambre['image'] ?: '/HotelReservation/images/chambres/default.jpg' ?>" 
                             alt="Chambre <?= $chambre['numero'] ?>" 
                             class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4">
                            <span class="badge-gold text-sm">
                                <?= typeChambre($chambre['type']) ?>
                            </span>
                        </div>
                        <?php if($chambre['statut'] === 'disponible'): ?>
                        <div class="absolute bottom-4 left-4">
                            <span class="badge badge-success gap-1">
                                <i class="fas fa-check-circle"></i> Disponible
                            </span>
                        </div>
                        <?php endif; ?>
                    </figure>
                    <div class="card-body">
                        <h3 class="card-title text-[#0A0F2C] text-xl">
                            Chambre <?= $chambre['numero'] ?>
                        </h3>
                        <p class="text-gray-600"><?= htmlspecialchars($chambre['description']) ?></p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-2xl font-bold text-[#C9A84C]">
                                <?= formatPrix($chambre['prix_nuit']) ?>
                            </span>
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-user text-[#C9A84C]"></i> <?= $chambre['capacite'] ?> pers.
                            </span>
                        </div>
                        <div class="card-actions justify-end mt-4">
                            <a href="/HotelReservation/auth/login.php" class="btn btn-gold text-white">
                                <i class="fas fa-calendar-plus mr-2"></i> Réserver
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-bed text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-serif text-[#0A0F2C]">Aucune chambre trouvée</h3>
                <p class="text-gray-500">Essayez de modifier vos critères de recherche</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>