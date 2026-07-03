<?php
// client/recherche_ajax.php
// Traitement AJAX pour la recherche
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierClient();

$user_id = $_SESSION['utilisateur_id'];
$term = $_GET['term'] ?? '';
$f_type = $_GET['f_type'] ?? '';
$f_price = $_GET['f_price'] ?? '';
$f_capacity = $_GET['f_capacity'] ?? '';

// Recherche dans les chambres disponibles
$sql = "SELECT * FROM chambres WHERE statut = 'disponible'";
$params = [];

if (!empty($term)) {
    $sql .= " AND (numero LIKE ? OR type LIKE ? OR description LIKE ?)";
    $search = '%' . $term . '%';
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
}

if (!empty($f_type)) {
    $sql .= " AND type = ?";
    $params[] = $f_type;
}

if (!empty($f_price)) {
    $sql .= " AND prix_nuit <= ?";
    $params[] = $f_price;
}

if (!empty($f_capacity)) {
    $sql .= " AND capacite >= ?";
    $params[] = $f_capacity;
}

$sql .= " ORDER BY prix_nuit ASC LIMIT 20";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

if (count($results) > 0) {
    foreach ($results as $row) {
        // Déterminer la classe de statut
        $statusClass = 'badge-available';
        $statusText = 'Disponible';
        if ($row['statut'] === 'occupee') {
            $statusClass = 'badge-occupied';
            $statusText = 'Occupée';
        } elseif ($row['statut'] === 'maintenance') {
            $statusClass = 'badge-maintenance';
            $statusText = 'Maintenance';
        }
        ?>
        <div class="card bg-white shadow-xl result-card rounded-2xl overflow-hidden">
            <figure class="relative h-48 bg-gray-200">
                <img src="<?= $row['image'] ?: '/HotelReservation/images/chambres/default.jpg' ?>" 
                     alt="Chambre <?= $row['numero'] ?>" 
                     class="w-full h-full object-cover"
                     onerror="this.onerror=null; this.src='/HotelReservation/images/chambres/default.jpg'">
                <div class="absolute top-2 right-2">
                    <span class="badge-gold text-sm"><?= typeChambre($row['type']) ?></span>
                </div>
                <?php if($row['statut'] === 'disponible'): ?>
                <div class="absolute bottom-2 left-2">
                    <span class="badge <?= $statusClass ?> gap-1">
                        <i class="fas fa-check-circle"></i> <?= $statusText ?>
                    </span>
                </div>
                <?php endif; ?>
            </figure>
            <div class="card-body p-4">
                <h3 class="card-title text-[#0A0F2C] text-lg">
                    Chambre <?= $row['numero'] ?>
                    <span class="text-sm font-normal text-gray-500"><?= typeChambre($row['type']) ?></span>
                </h3>
                <p class="text-gray-600 text-sm"><?= htmlspecialchars($row['description']) ?></p>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-2xl font-bold text-[#C9A84C]"><?= formatPrix($row['prix_nuit']) ?></span>
                    <span class="text-sm text-gray-500">
                        <i class="fas fa-user text-[#C9A84C]"></i> <?= $row['capacite'] ?> pers.
                    </span>
                </div>
                <div class="card-actions justify-end mt-2">
                    <a href="/HotelReservation/client/reservations/ajouter.php?chambre=<?= $row['id'] ?>" 
                       class="btn btn-gold text-white btn-sm">
                        <i class="fas fa-calendar-plus mr-2"></i> Réserver
                    </a>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="col-span-full text-center text-gray-500 py-12">';
    echo '  <i class="fas fa-bed text-4xl mb-4"></i>';
    echo '  <p>Aucune chambre disponible correspondant à vos critères</p>';
    echo '  <p class="text-sm mt-2">Essayez de modifier vos critères de recherche</p>';
    echo '</div>';
}
?>