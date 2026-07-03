<?php
// client/reservations/export_excel.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';

// ★★★ MODIFICATION : Accepter admin ET client ★★★
verifierConnexion(); // Seulement vérifier la connexion

// Si l'utilisateur est admin, on autorise l'accès
$is_admin = estAdmin();
$user_id = $_SESSION['utilisateur_id'];

$action = $_GET['action'] ?? 'all';
$id = (int)($_GET['id'] ?? 0);

// ★★★ MODIFICATION : Requête adaptée pour admin ★★★
if ($action === 'single' && $id > 0) {
    if ($is_admin) {
        // Admin peut voir toutes les réservations
        $stmt = $pdo->prepare("
            SELECT r.*, c.numero, c.type 
            FROM reservations r 
            JOIN chambres c ON r.chambre_id = c.id 
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
    } else {
        // Client voit uniquement ses réservations
        $stmt = $pdo->prepare("
            SELECT r.*, c.numero, c.type 
            FROM reservations r 
            JOIN chambres c ON r.chambre_id = c.id 
            WHERE r.id = ? AND r.utilisateur_id = ?
        ");
        $stmt->execute([$id, $user_id]);
    }
    $data = $stmt->fetchAll();
} else {
    if ($is_admin) {
        // Admin voit toutes les réservations
        $data = $pdo->query("
            SELECT r.*, c.numero, c.type 
            FROM reservations r 
            JOIN chambres c ON r.chambre_id = c.id 
            ORDER BY r.date_reservation DESC
        ")->fetchAll();
    } else {
        // Client voit uniquement ses réservations
        $stmt = $pdo->prepare("
            SELECT r.*, c.numero, c.type 
            FROM reservations r 
            JOIN chambres c ON r.chambre_id = c.id 
            WHERE r.utilisateur_id = ? 
            ORDER BY r.date_reservation DESC
        ");
        $stmt->execute([$user_id]);
        $data = $stmt->fetchAll();
    }
}

if (empty($data)) {
    die('Aucune réservation trouvée');
}

// En-têtes Excel
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="mes_reservations_' . date('Y-m-d') . '.xls"');
header('Cache-Control: max-age=0');

echo '<html><head><meta charset="UTF-8"></head><body>';
echo '<h2 style="color:#C9A84C;">Mes réservations - Hotel Paradise</h2>';
echo '<p>Exporté le ' . date('d/m/Y H:i') . '</p>';
echo '<table border="1" cellpadding="5">';

echo '<tr style="background-color:#0A0F2C;color:#FFFFFF;font-weight:bold;">';
echo '<th>#</th><th>Chambre</th><th>Type</th><th>Arrivée</th><th>Départ</th>';
echo '<th>Nuits</th><th>Personnes</th><th>Montant</th><th>Statut</th><th>Date réservation</th>';
echo '</tr>';

$total = 0;
foreach ($data as $resa) {
    $nuits = calculerNuits($resa['date_debut'], $resa['date_fin']);
    $total += $resa['montant_total'];
    echo '<tr>';
    echo '<td>' . $resa['id'] . '</td>';
    echo '<td>Chambre ' . $resa['numero'] . '</td>';
    echo '<td>' . typeChambre($resa['type']) . '</td>';
    echo '<td>' . date('d/m/Y', strtotime($resa['date_debut'])) . '</td>';
    echo '<td>' . date('d/m/Y', strtotime($resa['date_fin'])) . '</td>';
    echo '<td>' . $nuits . '</td>';
    echo '<td>' . $resa['nb_personnes'] . '</td>';
    echo '<td>' . number_format($resa['montant_total'], 2, ',', ' ') . ' €</td>';
    echo '<td>' . statutReservation($resa['statut']) . '</td>';
    echo '<td>' . date('d/m/Y H:i', strtotime($resa['date_reservation'])) . '</td>';
    echo '</tr>';
}

echo '<tr style="background-color:#C9A84C;font-weight:bold;">';
echo '<td colspan="7" align="right">TOTAL</td>';
echo '<td>' . number_format($total, 2, ',', ' ') . ' €</td>';
echo '<td colspan="2"></td>';
echo '</tr>';

echo '</table>';
echo '<p style="margin-top:20px;color:#666;font-size:12px;">© Hotel Paradise</p>';
echo '</body></html>';
exit();
?>