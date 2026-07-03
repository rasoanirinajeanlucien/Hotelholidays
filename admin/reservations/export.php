<?php
// admin/export.php
// Export Excel pour l'administrateur
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierAdmin();

$type = $_GET['type'] ?? 'reservations';

// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

switch ($type) {
    case 'reservations':
        $data = $pdo->query("
            SELECT 
                r.id,
                u.nom as client_nom,
                u.prenom as client_prenom,
                u.email as client_email,
                c.numero as chambre_numero,
                c.type as chambre_type,
                r.date_debut,
                r.date_fin,
                r.nb_personnes,
                r.montant_total,
                r.statut,
                r.date_reservation
            FROM reservations r
            JOIN utilisateurs u ON r.utilisateur_id = u.id
            JOIN chambres c ON r.chambre_id = c.id
            ORDER BY r.date_reservation DESC
        ")->fetchAll();
        
        // Préparer les données pour l'export
        $export_data = [];
        foreach ($data as $row) {
            $export_data[] = [
                'ID' => $row['id'],
                'Client' => $row['client_prenom'] . ' ' . $row['client_nom'],
                'Email' => $row['client_email'],
                'Chambre' => 'Chambre ' . $row['chambre_numero'],
                'Type' => typeChambre($row['chambre_type']),
                'Arrivée' => date('d/m/Y', strtotime($row['date_debut'])),
                'Départ' => date('d/m/Y', strtotime($row['date_fin'])),
                'Personnes' => $row['nb_personnes'],
                'Montant' => number_format($row['montant_total'], 2, ',', ' ') . ' €',
                'Statut' => statutReservation($row['statut']),
                'Date réservation' => date('d/m/Y H:i', strtotime($row['date_reservation']))
            ];
        }
        $filename = 'reservations_' . date('Y-m-d') . '.xls';
        $title = 'Liste des réservations - Hotel Paradise';
        break;
        
    case 'chambres':
        $data = $pdo->query("
            SELECT 
                id,
                numero,
                type,
                prix_nuit,
                capacite,
                statut,
                date_creation
            FROM chambres
            ORDER BY numero ASC
        ")->fetchAll();
        
        $export_data = [];
        foreach ($data as $row) {
            $export_data[] = [
                'ID' => $row['id'],
                'Numéro' => $row['numero'],
                'Type' => typeChambre($row['type']),
                'Prix/nuit' => number_format($row['prix_nuit'], 2, ',', ' ') . ' €',
                'Capacité' => $row['capacite'] . ' pers.',
                'Statut' => ucfirst($row['statut']),
                'Créé le' => date('d/m/Y', strtotime($row['date_creation']))
            ];
        }
        $filename = 'chambres_' . date('Y-m-d') . '.xls';
        $title = 'Liste des chambres - Hotel Paradise';
        break;
        
    case 'clients':
        $data = $pdo->query("
            SELECT 
                id,
                nom,
                prenom,
                email,
                telephone,
                adresse,
                date_inscription,
                statut
            FROM utilisateurs
            WHERE role = 'client'
            ORDER BY date_inscription DESC
        ")->fetchAll();
        
        $export_data = [];
        foreach ($data as $row) {
            $export_data[] = [
                'ID' => $row['id'],
                'Nom' => $row['nom'],
                'Prénom' => $row['prenom'],
                'Email' => $row['email'],
                'Téléphone' => $row['telephone'],
                'Adresse' => $row['adresse'],
                'Inscription' => date('d/m/Y', strtotime($row['date_inscription'])),
                'Statut' => ucfirst($row['statut'])
            ];
        }
        $filename = 'clients_' . date('Y-m-d') . '.xls';
        $title = 'Liste des clients - Hotel Paradise';
        break;
        
    default:
        header('Location: dashboard.php');
        exit();
}

// Générer l'export
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

echo '<html>';
echo '<head><meta charset="UTF-8"></head>';
echo '<body>';
echo '<h2 style="color:#C9A84C;">' . $title . '</h2>';
echo '<p>Exporté le ' . date('d/m/Y H:i') . '</p>';
echo '<table border="1" cellpadding="5">';

if (!empty($export_data)) {
    // En-têtes
    echo '<tr style="background-color:#0A0F2C;color:#FFFFFF;font-weight:bold;">';
    foreach (array_keys($export_data[0]) as $key) {
        echo '<th>' . htmlspecialchars($key) . '</th>';
    }
    echo '</tr>';
    
    // Données
    foreach ($export_data as $row) {
        echo '<tr>';
        foreach ($row as $value) {
            echo '<td>' . htmlspecialchars($value) . '</td>';
        }
        echo '</tr>';
    }
}

echo '</table>';
echo '<p style="margin-top:20px;color:#666;font-size:12px;">© Hotel Paradise</p>';
echo '</body></html>';
exit();
?>