<?php
// admin/chambres/supprimer.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

$id = (int)($_GET['id'] ?? 0);

// Vérifier que la chambre existe
$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
$stmt->execute([$id]);
$chambre = $stmt->fetch();

if(!$chambre) {
    header('Location: liste.php');
    exit();
}

// Vérifier s'il y a des réservations
$stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE chambre_id = ? AND statut IN ('confirmee', 'en_attente')");
$stmt->execute([$id]);
$nb_reservations = $stmt->fetchColumn();

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmer'])) {
    if($nb_reservations > 0) {
        redirigerAvecMessage('liste.php', 'Impossible de supprimer : cette chambre a des réservations actives', 'error');
    } else {
        $stmt = $pdo->prepare("DELETE FROM chambres WHERE id = ?");
        $stmt->execute([$id]);
        redirigerAvecMessage('liste.php', 'Chambre supprimée avec succès', 'success');
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer la chambre - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_admin.php'; ?>

    <div class="p-6 min-h-screen flex items-center justify-center">
        <div class="card w-full max-w-lg bg-white shadow-2xl rounded-2xl">
            <div class="card-body p-8 text-center">
                <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-4xl text-red-600"></i>
                </div>
                
                <h2 class="text-2xl font-bold text-[#0A0F2C]">Supprimer la chambre</h2>
                <p class="text-gray-600 mt-2">
                    Êtes-vous sûr de vouloir supprimer la chambre <?= $chambre['numero'] ?> ?
                </p>
                
                <?php if($nb_reservations > 0): ?>
                <div class="alert alert-error mt-4">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Cette chambre a <?= $nb_reservations ?> réservation(s) active(s). Impossible de la supprimer.</span>
                </div>
                <?php endif; ?>
                
                <div class="bg-gray-50 rounded-xl p-4 my-4 text-left">
                    <p><strong>Numéro :</strong> <?= $chambre['numero'] ?></p>
                    <p><strong>Type :</strong> <?= typeChambre($chambre['type']) ?></p>
                    <p><strong>Prix :</strong> <?= formatPrix($chambre['prix_nuit']) ?></p>
                    <p><strong>Statut :</strong> <?= ucfirst($chambre['statut']) ?></p>
                </div>
                
                <p class="text-sm text-red-600 mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Cette action est irréversible.
                </p>
                
                <div class="flex gap-4 justify-center">
                    <a href="liste.php" class="btn btn-ghost">
                        <i class="fas fa-arrow-left mr-2"></i> Retour
                    </a>
                    <?php if($nb_reservations == 0): ?>
                    <form method="POST" action="">
                        <button type="submit" name="confirmer" class="btn btn-error text-white">
                            <i class="fas fa-trash mr-2"></i> Confirmer la suppression
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>