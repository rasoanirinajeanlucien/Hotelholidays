<?php
// client/reservations/facture.php
// Génération de facture PDF pour une réservation

require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';

// === VÉRIFIER QUE LES FICHIERS EXISTENT ===
$fpdf_path = __DIR__ . '/../../includes/fpdf/fpdf.php';
if (!file_exists($fpdf_path)) {
    die('❌ FPDF introuvable');
}
require_once $fpdf_path;

$facture_path = __DIR__ . '/../../includes/FacturePDF.php';
if (!file_exists($facture_path)) {
    die('❌ FacturePDF introuvable');
}
require_once $facture_path;

// === VÉRIFIER LA CLASSE ===
if (!class_exists('FacturePDF')) {
    die('❌ Classe FacturePDF non trouvée');
}

// === AUTHENTIFICATION ===
verifierConnexion();

$is_admin = estAdmin();
$user_id = $_SESSION['utilisateur_id'];
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    if ($is_admin) {
        redirigerAvecMessage('/HotelReservation/admin/reservations/liste.php', 'ID invalide', 'error');
    } else {
        redirigerAvecMessage('liste.php', 'ID invalide', 'error');
    }
}

// === RÉCUPÉRATION ===
if ($is_admin) {
    $stmt = $pdo->prepare("
        SELECT r.*, c.numero, c.type, c.prix_nuit
        FROM reservations r
        JOIN chambres c ON r.chambre_id = c.id
        WHERE r.id = ? AND r.statut IN ('confirmee', 'terminee')
    ");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("
        SELECT r.*, c.numero, c.type, c.prix_nuit
        FROM reservations r
        JOIN chambres c ON r.chambre_id = c.id
        WHERE r.id = ? AND r.utilisateur_id = ? AND r.statut IN ('confirmee', 'terminee')
    ");
    $stmt->execute([$id, $user_id]);
}

$reservation = $stmt->fetch();

if (!$reservation) {
    if ($is_admin) {
        redirigerAvecMessage('/HotelReservation/admin/reservations/liste.php', 'Réservation introuvable', 'error');
    } else {
        redirigerAvecMessage('liste.php', 'Réservation introuvable', 'error');
    }
}

// === INFOS ===
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$reservation['utilisateur_id']]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
$stmt->execute([$reservation['chambre_id']]);
$chambre = $stmt->fetch();

// === GÉNÉRATION ===
try {
    $pdf = new FacturePDF($reservation, $client, $chambre);
    $pdf_content = $pdf->generer();
    
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="facture_' . $reservation['id'] . '_' . date('Ymd') . '.pdf"');
    header('Content-Length: ' . strlen($pdf_content));
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    echo $pdf_content;
    exit();
    
} catch (Exception $e) {
    if ($is_admin) {
        redirigerAvecMessage('/HotelReservation/admin/reservations/liste.php', 'Erreur: ' . $e->getMessage(), 'error');
    } else {
        redirigerAvecMessage('liste.php', 'Erreur: ' . $e->getMessage(), 'error');
    }
}
?>