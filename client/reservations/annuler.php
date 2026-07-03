<?php
// client/reservations/annuler.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierClient();

$id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['utilisateur_id'];

// Vérifier que la réservation appartient au client et est en attente
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ? AND utilisateur_id = ? AND statut = 'en_attente'");
$stmt->execute([$id, $user_id]);
$reservation = $stmt->fetch();

if(!$reservation) {
    redirigerAvecMessage('liste.php', 'Réservation introuvable ou non annulable', 'error');
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
    $stmt = $pdo->prepare("UPDATE reservations SET statut = 'annulee' WHERE id = ?");
    $stmt->execute([$id]);
    redirigerAvecMessage('liste.php', 'Réservation annulée avec succès', 'success');
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuler la réservation - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_client.php'; ?>

    <div class="p-6 min-h-screen flex items-center justify-center">
        <div class="card w-full max-w-lg bg-white shadow-2xl rounded-2xl">
            <div class="card-body p-8 text-center">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
                </div>
                
                <h2 class="text-2xl font-bold text-[#0A0F2C]">Annuler la réservation</h2>
                <p class="text-gray-600 mt-2">
                    Êtes-vous sûr de vouloir annuler cette réservation ?
                </p>
                
                <div class="bg-gray-50 rounded-xl p-4 my-4 text-left">
                    <p><strong>Chambre :</strong> Chambre <?= $reservation['chambre_id'] ?></p>
                    <p><strong>Du :</strong> <?= date('d/m/Y', strtotime($reservation['date_debut'])) ?></p>
                    <p><strong>Au :</strong> <?= date('d/m/Y', strtotime($reservation['date_fin'])) ?></p>
                    <p><strong>Total :</strong> <?= formatPrix($reservation['montant_total']) ?></p>
                </div>
                
                <p class="text-sm text-red-600 mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Cette action est irréversible.
                </p>
                
                <div class="flex gap-4 justify-center">
                    <a href="liste.php" class="btn btn-ghost">
                        <i class="fas fa-arrow-left mr-2"></i> Retour
                    </a>
                    <form method="POST" action="">
                        <button type="submit" name="confirmer" class="btn btn-error text-white">
                            <i class="fas fa-check mr-2"></i> Confirmer l'annulation
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>