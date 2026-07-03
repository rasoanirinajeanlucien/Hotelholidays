<?php
// admin/reservations/annuler.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

$id = (int)($_GET['id'] ?? 0);

// Vérifier que la réservation existe
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND statut NOT IN ('annulee', 'terminee')");
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if(!$reservation) {
    redirigerAvecMessage('liste.php', 'Réservation introuvable ou déjà annulée', 'error');
}

// Annuler la réservation
$stmt = $pdo->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = ?");
$stmt->execute([$id]);

redirigerAvecMessage('liste.php', 'Réservation annulée avec succès', 'success');
?>