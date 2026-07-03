<?php
// admin/recherche_ajax.php
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierAdmin();

$term = $_GET['term'] ?? '';
$type = $_GET['type'] ?? 'reservations';

if (strlen($term) < 2) {
    echo '<div class="text-center text-gray-500 py-8">Trop court</div>';
    exit();
}

$search = '%' . $term . '%';

switch ($type) {
    case 'reservations':
        $stmt = $pdo->prepare("
            SELECT r.*, u.nom, u.prenom, c.numero
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN chambres c ON r.chambre_id = c.id
            WHERE u.nom LIKE ? OR u.prenom LIKE ? OR c.numero LIKE ? OR r.id LIKE ?
            ORDER BY r.date_reservation DESC
            LIMIT 20
        ");
        $stmt->execute([$search, $search, $search, $search]);
        $results = $stmt->fetchAll();

        if (empty($results)) {
            echo '<div class="text-center text-gray-500 py-8">Aucune réservation trouvée</div>';
        } else {
            echo '<div class="overflow-x-auto"><table class="table table-zebra w-full">';
            echo '<thead class="bg-[#0A0F2C] text-white"><tr><th>#</th><th>Client</th><th>Chambre</th><th>Montant</th><th>Statut</th></tr></thead><tbody>';
            foreach ($results as $row) {
                echo '<tr>';
                echo '<td>#' . str_pad($row['id'], 6, '0', STR_PAD_LEFT) . '</td>';
                echo '<td>' . htmlspecialchars($row['prenom'] . ' ' . $row['nom']) . '</td>';
                echo '<td>Chambre ' . $row['numero'] . '</td>';
                echo '<td>' . formatPrix($row['montant_total']) . '</td>';
                echo '<td><span class="badge-statut ' . $row['statut'] . '">' . statutReservation($row['statut']) . '</span></td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }
        break;

    case 'clients':
        $stmt = $pdo->prepare("
            SELECT * FROM utilisateurs 
            WHERE role = 'client' 
            AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR telephone LIKE ?)
            LIMIT 20
        ");
        $stmt->execute([$search, $search, $search, $search]);
        $results = $stmt->fetchAll();

        if (empty($results)) {
            echo '<div class="text-center text-gray-500 py-8">Aucun client trouvé</div>';
        } else {
            echo '<div class="overflow-x-auto"><table class="table table-zebra w-full">';
            echo '<thead class="bg-[#0A0F2C] text-white"><tr><th>#</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Téléphone</th></tr></thead><tbody>';
            foreach ($results as $row) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . htmlspecialchars($row['nom']) . '</td>';
                echo '<td>' . htmlspecialchars($row['prenom']) . '</td>';
                echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                echo '<td>' . htmlspecialchars($row['telephone']) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }
        break;

    case 'chambres':
        $stmt = $pdo->prepare("
            SELECT * FROM chambres 
            WHERE numero LIKE ? OR type LIKE ? OR description LIKE ?
            LIMIT 20
        ");
        $stmt->execute([$search, $search, $search]);
        $results = $stmt->fetchAll();

        if (empty($results)) {
            echo '<div class="text-center text-gray-500 py-8">Aucune chambre trouvée</div>';
        } else {
            echo '<div class="overflow-x-auto"><table class="table table-zebra w-full">';
            echo '<thead class="bg-[#0A0F2C] text-white"><tr><th>#</th><th>Numéro</th><th>Type</th><th>Prix</th><th>Statut</th></tr></thead><tbody>';
            foreach ($results as $row) {
                echo '<tr>';
                echo '<td>' . $row['id'] . '</td>';
                echo '<td>' . $row['numero'] . '</td>';
                echo '<td>' . typeChambre($row['type']) . '</td>';
                echo '<td>' . formatPrix($row['prix_nuit']) . '</td>';
                echo '<td><span class="badge-statut ' . $row['statut'] . '">' . ucfirst($row['statut']) . '</span></td>';
                echo '</tr>';
            }
            echo '</tbody></table></div>';
        }
        break;
}
?>