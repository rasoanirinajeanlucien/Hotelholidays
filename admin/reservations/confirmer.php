<?php
// admin/reservations/confirmer.php - Version simplifiée corrigée
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

$id = (int)($_GET['id'] ?? 0);

// Vérifier que la réservation existe et est en attente
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND statut = 'en_attente'");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if(!$reservation) {
    redirigerAvecMessage('liste.php', 'Réservation introuvable ou déjà traitée', 'error');
}

try {
    // Démarrer la transaction
    $pdo->beginTransaction();
    
    // 1. Confirmer la réservation
    $stmt = $pdo->prepare("UPDATE reservations SET statut = 'confirmee' WHERE id = ?");
    $stmt->execute([$id]);
    
    // 2. Mettre à jour le statut de la chambre
    $stmt = $pdo->prepare("UPDATE chambres SET statut = 'occupee' WHERE id = ?");
    $stmt->execute([$reservation['chambre_id']]);
    
    // 3. Valider
    $pdo->commit();
    
    redirigerAvecMessage('liste.php', '✅ Réservation confirmée avec succès', 'success');
    
} catch (Exception $e) {
    $pdo->rollBack();
    redirigerAvecMessage('liste.php', '❌ Erreur: ' . $e->getMessage(), 'error');
}
?>