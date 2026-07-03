<?php
// client/reservations/facture_dompdf.php
// Génération de facture PDF avec Dompdf

require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';

// Charger Dompdf
use Dompdf\Dompdf;
use Dompdf\Options;
require_once '../../vendor/autoload.php';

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

// === RÉCUPÉRATION DE LA RÉSERVATION ===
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

// === RÉCUPÉRATION DU CLIENT ET DE LA CHAMBRE ===
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$reservation['utilisateur_id']]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
$stmt->execute([$reservation['chambre_id']]);
$chambre = $stmt->fetch();

$nuits = calculerNuits($reservation['date_debut'], $reservation['date_fin']);

$logo_path = realpath(__DIR__ . '/../../images/logo_hotel.png');
$logo_uri = '';
if ($logo_path && file_exists($logo_path)) {
    $logo_uri = 'file://' . str_replace('\\', '/', $logo_path);
}

// === TEMPLATE HTML DE LA FACTURE ===
$html = '
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Hotel Paradise</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Helvetica", "Arial", sans-serif; background: #F4F6FA; padding: 20px; }
        .invoice-wrapper { max-width: 900px; margin: 0 auto; }
        .invoice-card { background: #FFFFFF; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 60px rgba(15, 23, 42, 0.08); }
        .invoice-header { display: flex; align-items: stretch; min-height: 220px; }
        .invoice-sidebar { width: 280px; background: #0A0F2C; color: #FFFFFF; padding: 30px; display: flex; flex-direction: column; justify-content: space-between; }
        .sidebar-logo { display: flex; align-items: center; gap: 14px; margin-bottom: 25px; }
        .sidebar-logo img { width: 64px; border-radius: 18px; background: #FFFFFF; padding: 10px; }
        .sidebar-title { font-size: 20px; font-weight: 900; letter-spacing: 1px; }
        .sidebar-text { font-size: 12px; line-height: 1.7; color: rgba(255,255,255,0.82); }
        .sidebar-divider { width: 100%; height: 1px; background: rgba(255,255,255,0.12); margin: 22px 0; }
        .company-note { font-size: 11px; color: rgba(255,255,255,0.72); line-height: 1.8; }
        .invoice-main { flex: 1; padding: 30px; }
        .invoice-top { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 18px; }
        .invoice-label { display: inline-flex; align-items: center; justify-content: center; background: #C9A84C; color: #0A0F2C; font-weight: 800; font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; padding: 10px 18px; border-radius: 999px; }
        .invoice-title { font-size: 34px; font-weight: 800; color: #0A0F2C; margin-top: 8px; }
        .invoice-meta { text-align: right; min-width: 200px; }
        .invoice-meta p { font-size: 12px; color: #6B7280; margin: 6px 0; }
        .invoice-meta .number { display: block; font-size: 20px; font-weight: 700; color: #0A0F2C; margin-top: 6px; }
        .invoice-meta .status { display: inline-block; margin-top: 12px; padding: 8px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; color: #FFFFFF; }
        .status.confirmee { background: #10B981; }
        .status.terminee { background: #3B82F6; }
        .address-blocks { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin: 30px 0; }
        .address-card { background: #F8F7F4; border-radius: 16px; padding: 22px; }
        .address-card h3 { margin-bottom: 14px; font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; color: #0A0F2C; }
        .address-card p { font-size: 12px; line-height: 1.8; color: #4B5563; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .details-table th, .details-table td { padding: 16px 14px; }
        .details-table th { background: #0A0F2C; color: #FFFFFF; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; border-bottom: 1px solid #E5E7EB; }
        .details-table td { border-bottom: 1px solid #E5E7EB; font-size: 13px; color: #374151; }
        .details-table tbody tr:last-child td { border-bottom: none; }
        .details-table .text-right { text-align: right; }
        .summary { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 18px; margin-top: 26px; }
        .summary .notes { flex: 1; min-width: 200px; background: #F8F7F4; border-radius: 16px; padding: 20px; font-size: 12px; color: #4B5563; line-height: 1.7; }
        .summary .totals { width: 280px; background: #F8F7F4; border-radius: 16px; padding: 20px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 10px; color: #374151; }
        .summary-row.total { font-size: 18px; font-weight: 800; color: #0A0F2C; border-top: 1px solid #E5E7EB; padding-top: 12px; margin-top: 12px; }
        .footer { margin-top: 34px; display: flex; justify-content: center; font-size: 11px; color: #9CA3AF; }
        .footer span { margin: 0 8px; }
        @media (max-width: 720px) {
            .invoice-header { flex-direction: column; }
            .invoice-meta { text-align: left; }
            .address-blocks { grid-template-columns: 1fr; }
            .summary { flex-direction: column; }
            .invoice-sidebar { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="invoice-wrapper">
        <div class="invoice-card">
            <div class="invoice-header">
                <div class="invoice-sidebar">
                    <div>
                        <div class="sidebar-logo">
                            <img src="' . $logo_uri . '" alt="Hotel Paradise">
                            <div>
                                <div class="sidebar-title">Hotel Paradise</div>
                            </div>
                        </div>
                        <p class="sidebar-text">123 Avenue du Paradis<br>75001 Paris<br>France</p>
                        <p class="sidebar-text">Tel: +33 1 23 45 67 89<br>Email: contact@hotelparadise.com</p>
                    </div>
                    <div>
                        <p class="sidebar-text">Facture générée automatiquement. Merci de votre confiance et bon séjour.</p>
                    </div>
                </div>
                <div class="invoice-main">
                    <div class="invoice-top">
                        <div>
                            <span class="invoice-label">Facture</span>
                            <div class="invoice-title">FAC-' . str_pad($reservation['id'], 6, '0', STR_PAD_LEFT) . '</div>
                        </div>
                        <div class="invoice-meta">
                            <p>Date de facturation</p>
                            <p class="number">' . date('d/m/Y') . '</p>
                            <span class="status ' . $reservation['statut'] . '">' . ($reservation['statut'] === 'confirmee' ? 'Confirmée' : 'Terminée') . '</span>
                        </div>
                    </div>
                    <div class="address-blocks">
                        <div class="address-card">
                            <h3>Facturé à</h3>
                            <p>' . htmlspecialchars($client['prenom'] . ' ' . $client['nom']) . '</p>
                            <p>' . htmlspecialchars($client['email']) . '</p>
                            <p>Tél: ' . htmlspecialchars($client['telephone'] ?? 'Non renseigné') . '</p>
                        </div>
                        <div class="address-card">
                            <h3>Détails de la réservation</h3>
                            <p><strong>Chambre :</strong> ' . $reservation['numero'] . '</p>
                            <p><strong>Type :</strong> ' . typeChambre($reservation['type']) . '</p>
                            <p><strong>Arrivée :</strong> ' . date('d/m/Y', strtotime($reservation['date_debut'])) . '</p>
                            <p><strong>Départ :</strong> ' . date('d/m/Y', strtotime($reservation['date_fin'])) . '</p>
                            <p><strong>Nuits :</strong> ' . $nuits . '</p>
                        </div>
                    </div>
                    <table class="details-table">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th class="text-center">Quantité</th>
                                <th class="text-right">Prix unitaire</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Location de chambre ' . $reservation['numero'] . ' (' . typeChambre($reservation['type']) . ')</td>
                                <td class="text-center">' . $nuits . '</td>
                                <td class="text-right">' . number_format($reservation['prix_nuit'], 2, ',', ' ') . ' €</td>
                                <td class="text-right">' . number_format($reservation['montant_total'], 2, ',', ' ') . ' €</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="summary">
                        <div class="notes">
                            <strong>Notes :</strong>
                            <p>Le tarif indiqué comprend l\'hébergement pour la période réservée.</p>
                            <p>Nous vous remercions de votre confiance et espérons vous revoir bientôt.</p>
                        </div>
                        <div class="totals">
                            <div class="summary-row"><span>Sous-total</span><span>' . number_format($reservation['montant_total'], 2, ',', ' ') . ' €</span></div>
                            <div class="summary-row"><span>Remise</span><span>0,00 €</span></div>
                            <div class="summary-row"><span>TVA</span><span>0,00 €</span></div>
                            <div class="summary-row total"><span>Total TTC</span><span>' . number_format($reservation['montant_total'], 2, ',', ' ') . ' €</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer">
                <span>Hotel Paradise - 123 Avenue du Paradis, 75001 Paris</span>
                <span>Tel: +33 1 23 45 67 89</span>
                <span>contact@hotelparadise.com</span>
            </div>
        </div>
    </div>
</body>
</html>';

// === GÉNÉRATION DU PDF ===
try {
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $options->set('isRemoteEnabled', true); // Pour charger les images
    $options->set('isHtml5ParserEnabled', true);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    // Envoyer le PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="facture_' . $reservation['id'] . '_' . date('Ymd') . '.pdf"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    echo $dompdf->output();
    exit;
    
} catch (Exception $e) {
    if ($is_admin) {
        redirigerAvecMessage('/HotelReservation/admin/reservations/liste.php', 'Erreur PDF: ' . $e->getMessage(), 'error');
    } else {
        redirigerAvecMessage('liste.php', 'Erreur PDF: ' . $e->getMessage(), 'error');
    }
}
?>