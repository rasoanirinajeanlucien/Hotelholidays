<?php
// client/dashboard.php
// Espace client - Tableau de bord
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

// Vérifier que l'utilisateur est connecté et est un client
verifierConnexion();
if(!estClient()) {
    header('Location: /HotelReservation/public/index.php');
    exit();
}

$user_id = $_SESSION['utilisateur_id'];

// Statistiques du client
$stats = $pdo->prepare("
    SELECT 
        (SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ?) as total_reservations,
        (SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'confirmee') as confirmees,
        (SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'en_attente') as en_attente,
        (SELECT COUNT(*) FROM reservations WHERE utilisateur_id = ? AND statut = 'terminee') as terminees,
        (SELECT COALESCE(SUM(montant_total), 0) FROM reservations WHERE utilisateur_id = ? AND statut IN ('confirmee', 'terminee')) as total_depenses
");
$stats->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
$stats = $stats->fetch();

// Prochain séjour
$prochain = $pdo->prepare("
    SELECT r.*, c.numero, c.type, c.image 
    FROM reservations r 
    JOIN chambres c ON r.chambre_id = c.id 
    WHERE r.utilisateur_id = ? AND r.statut IN ('confirmee', 'en_attente') AND r.date_debut >= CURDATE()
    ORDER BY r.date_debut ASC LIMIT 1
");
$prochain->execute([$user_id]);
$prochain = $prochain->fetch();

// Dernières réservations
$dernieres = $pdo->prepare("
    SELECT r.*, c.numero, c.type 
    FROM reservations r 
    JOIN chambres c ON r.chambre_id = c.id 
    WHERE r.utilisateur_id = ? 
    ORDER BY r.date_reservation DESC LIMIT 5
");
$dernieres->execute([$user_id]);
$dernieres = $dernieres->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Client - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_client.php'; ?>

    <div class="p-4 md:p-6 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <!-- En-tête -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl md:text-4xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-chart-pie text-[#C9A84C] mr-2"></i> Tableau de bord
                    </h1>
                    <p class="text-gray-600">Bonjour <?= htmlspecialchars($_SESSION['prenom'] ?? 'Client') ?> !</p>
                </div>
                <a href="reservations/ajouter.php" class="btn btn-gold text-white mt-4 md:mt-0">
                    <i class="fas fa-plus-circle mr-2"></i> Nouvelle réservation
                </a>
            </div>

            <?php afficherMessageFlash(); ?>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total réservations</p>
                            <p class="text-2xl md:text-3xl font-bold text-[#0A0F2C]"><?= $stats['total_reservations'] ?></p>
                        </div>
                        <div class="stat-icon stat-icon-gold">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Confirmées</p>
                            <p class="text-2xl md:text-3xl font-bold text-green-600"><?= $stats['confirmees'] ?></p>
                        </div>
                        <div class="stat-icon stat-icon-turquoise">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">En attente</p>
                            <p class="text-2xl md:text-3xl font-bold text-yellow-600"><?= $stats['en_attente'] ?></p>
                        </div>
                        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.1); color: #F59E0B;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Dépenses totales</p>
                            <p class="text-2xl md:text-3xl font-bold text-[#C9A84C]"><?= formatPrix($stats['total_depenses']) ?></p>
                        </div>
                        <div class="stat-icon stat-icon-navy">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prochain séjour -->
            <?php if($prochain): ?>
            <div class="card bg-white shadow-xl rounded-2xl overflow-hidden mb-8">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-1/3 h-48 md:h-auto bg-gray-200">
                        <img src="<?= $prochain['image'] ?: '/HotelReservation/images/chambres/default.jpg' ?>" 
                             alt="Chambre <?= $prochain['numero'] ?>" 
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 md:w-2/3">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="badge-gold">Prochain séjour</span>
                            <span class="badge <?= classeStatut($prochain['statut']) ?>">
                                <?= statutReservation($prochain['statut']) ?>
                            </span>
                        </div>
                        <h3 class="text-2xl font-bold text-[#0A0F2C]">
                            Chambre <?= $prochain['numero'] ?> - <?= typeChambre($prochain['type']) ?>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                            <div>
                                <p class="text-sm text-gray-500">Arrivée</p>
                                <p class="font-semibold">
                                    <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i>
                                    <?= date('d/m/Y', strtotime($prochain['date_debut'])) ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Départ</p>
                                <p class="font-semibold">
                                    <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i>
                                    <?= date('d/m/Y', strtotime($prochain['date_fin'])) ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="font-bold text-[#C9A84C]">
                                    <?= formatPrix($prochain['montant_total']) ?>
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="reservations/liste.php" class="btn btn-outline-gold btn-sm">
                                <i class="fas fa-eye mr-2"></i> Voir détails
                            </a>
                            <?php if($prochain['statut'] === 'en_attente'): ?>
                            <a href="reservations/annuler.php?id=<?= $prochain['id'] ?>" 
                               class="btn btn-error btn-sm confirm-delete">
                                <i class="fas fa-times mr-2"></i> Annuler
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="card bg-white shadow-xl rounded-2xl p-6 mb-8 text-center">
                <i class="fas fa-calendar-plus text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-bold text-[#0A0F2C]">Aucun séjour prévu</h3>
                <p class="text-gray-500 mb-4">Vous n'avez pas de réservation à venir</p>
                <a href="reservations/ajouter.php" class="btn btn-gold text-white">
                    <i class="fas fa-plus-circle mr-2"></i> Réserver maintenant
                </a>
            </div>
            <?php endif; ?>

            <!-- Dernières réservations -->
            <?php if(count($dernieres) > 0): ?>
            <div class="card bg-white shadow-xl rounded-2xl p-6">
                <h3 class="text-xl font-bold text-[#0A0F2C] mb-4">
                    <i class="fas fa-history text-[#C9A84C] mr-2"></i> Dernières réservations
                </h3>
                <div class="overflow-x-auto">
                    <table class="table table-sm w-full">
                        <thead>
                            <tr>
                                <th>Chambre</th>
                                <th>Dates</th>
                                <th>Montant</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($dernieres as $resa): ?>
                            <tr>
                                <td class="font-semibold">Chambre <?= $resa['numero'] ?></td>
                                <td>
                                    <?= date('d/m/Y', strtotime($resa['date_debut'])) ?> 
                                    → <?= date('d/m/Y', strtotime($resa['date_fin'])) ?>
                                </td>
                                <td><?= formatPrix($resa['montant_total']) ?></td>
                                <td>
                                    <span class="badge <?= classeStatut($resa['statut']) ?>">
                                        <?= statutReservation($resa['statut']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 text-center">
                    <a href="reservations/liste.php" class="btn btn-ghost btn-sm">
                        Voir toutes mes réservations <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Actions rapides -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mt-8">
                <a href="reservations/liste.php" class="card bg-white shadow-xl card-hover rounded-2xl p-6 text-center">
                    <div class="w-16 h-16 bg-[#C9A84C]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-check text-3xl text-[#C9A84C]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#0A0F2C]">Mes réservations</h3>
                    <p class="text-gray-500 text-sm">Gérer vos réservations</p>
                </a>
                
                <a href="reservations/ajouter.php" class="card bg-white shadow-xl card-hover rounded-2xl p-6 text-center">
                    <div class="w-16 h-16 bg-[#1B8FA8]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-plus-circle text-3xl text-[#1B8FA8]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#0A0F2C]">Nouvelle réservation</h3>
                    <p class="text-gray-500 text-sm">Réserver une chambre</p>
                </a>
                
                <a href="profil/modifier.php" class="card bg-white shadow-xl card-hover rounded-2xl p-6 text-center">
                    <div class="w-16 h-16 bg-[#0A0F2C]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-cog text-3xl text-[#0A0F2C]"></i>
                    </div>
                    <h3 class="text-lg font-bold text-[#0A0F2C]">Mon profil</h3>
                    <p class="text-gray-500 text-sm">Modifier mes informations</p>
                </a>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>