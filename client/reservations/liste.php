<?php
// client/reservations/liste.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierClient();

$user_id = $_SESSION['utilisateur_id'];

// Récupérer les réservations
$stmt = $pdo->prepare("
    SELECT r.*, c.numero, c.type, c.image 
    FROM reservations r 
    JOIN chambres c ON r.chambre_id = c.id 
    WHERE r.utilisateur_id = ? 
    ORDER BY r.date_reservation DESC
");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll();

// Récupérer les infos du client
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$client = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réservations - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
    <style>
        .quick-actions {
            background: linear-gradient(135deg, #0A0F2C, #1a1f4a);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid rgba(201, 168, 76, 0.2);
        }
        .quick-actions .btn-action {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .quick-actions .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .btn-pdf {
            background: linear-gradient(135deg, #DC2626, #B91C1C);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-pdf:hover {
            background: linear-gradient(135deg, #B91C1C, #991B1B);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }
        .btn-excel {
            background: linear-gradient(135deg, #16A34A, #15803D);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-excel:hover {
            background: linear-gradient(135deg, #15803D, #166534);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }
        .btn-search {
            background: linear-gradient(135deg, #1B8FA8, #156f82);
            color: white;
            border: none;
        }
        .btn-search:hover {
            background: linear-gradient(135deg, #156f82, #0f5563);
            color: white;
        }
        .btn-profile {
            background: linear-gradient(135deg, #C9A84C, #b8943a);
            color: white;
            border: none;
        }
        .btn-profile:hover {
            background: linear-gradient(135deg, #b8943a, #a07d2e);
            color: white;
        }
        .photo-thumbnail {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #C9A84C;
        }
        .badge-gold {
            background: linear-gradient(135deg, #C9A84C, #b8943a);
            color: white;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_client.php'; ?>

    <div class="p-6 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <!-- En-tête -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div class="flex items-center gap-4">
                    <?php 
                    $photo_existe = false;
                    if (!empty($client['photo']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $client['photo'])) {
                        $photo_existe = true;
                    }
                    ?>
                    <?php if($photo_existe): ?>
                    <img src="<?= $client['photo'] ?>" alt="Photo" class="photo-thumbnail">
                    <?php else: ?>
                    <div class="w-12 h-12 bg-[#C9A84C]/20 rounded-full flex items-center justify-center border-2 border-[#C9A84C]">
                        <i class="fas fa-user text-[#C9A84C] text-xl"></i>
                    </div>
                    <?php endif; ?>
                    <div>
                        <h1 class="text-3xl font-serif text-[#0A0F2C]">
                            <i class="fas fa-calendar-check text-[#C9A84C] mr-2"></i> Mes réservations
                        </h1>
                        <p class="text-gray-600">Gérez toutes vos réservations en un seul endroit</p>
                    </div>
                </div>
                <a href="ajouter.php" class="btn btn-gold text-white mt-4 md:mt-0">
                    <i class="fas fa-plus-circle mr-2"></i> Nouvelle réservation
                </a>
            </div>

            <!-- Actions rapides -->
            <div class="quick-actions">
                <div class="flex flex-wrap gap-3 justify-center md:justify-start">
                    <a href="/HotelReservation/client/recherche.php" class="btn-action btn-search">
                        <i class="fas fa-search"></i> Rechercher
                    </a>
                    <a href="/HotelReservation/client/profil/modifier.php" class="btn-action btn-profile">
                        <i class="fas fa-user-cog"></i> Mon profil
                    </a>
                    <button onclick="exportAllReservations()" class="btn-action btn-excel">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                    <a href="/HotelReservation/client/dashboard.php" class="btn-action" style="background:linear-gradient(135deg,#0A0F2C,#1a1f4a);color:white;border:none;border-radius:10px;padding:10px 20px;font-weight:600;display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                </div>
            </div>

            <?php afficherMessageFlash(); ?>

            <?php if(count($reservations) > 0): ?>
            <div class="grid grid-cols-1 gap-6">
                <?php foreach($reservations as $resa): ?>
                <div class="card bg-white shadow-xl rounded-2xl overflow-hidden hover:shadow-2xl transition-shadow">
                    <div class="flex flex-col md:flex-row">
                        <div class="md:w-1/4 h-48 md:h-auto bg-gray-100">
                            <img src="<?= $resa['image'] ?: '/HotelReservation/images/chambres/default.jpg' ?>" 
                                 alt="Chambre <?= $resa['numero'] ?>" 
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='/HotelReservation/images/chambres/default.jpg'">
                        </div>
                        <div class="p-6 md:w-3/4">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="badge-gold">Chambre <?= $resa['numero'] ?></span>
                                <span class="badge <?= classeStatut($resa['statut']) ?>">
                                    <?= statutReservation($resa['statut']) ?>
                                </span>
                                <?php if($resa['statut'] === 'en_attente'): ?>
                                <span class="badge badge-warning gap-1 animate-pulse">
                                    <i class="fas fa-clock"></i> En attente
                                </span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="text-xl font-bold text-[#0A0F2C]">
                                <?= typeChambre($resa['type']) ?>
                            </h3>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mt-4">
                                <div>
                                    <p class="text-sm text-gray-500">Arrivée</p>
                                    <p class="font-semibold">
                                        <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i>
                                        <?= date('d/m/Y', strtotime($resa['date_debut'])) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Départ</p>
                                    <p class="font-semibold">
                                        <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i>
                                        <?= date('d/m/Y', strtotime($resa['date_fin'])) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Nuits</p>
                                    <p class="font-semibold">
                                        <i class="fas fa-moon text-[#C9A84C] mr-2"></i>
                                        <?= calculerNuits($resa['date_debut'], $resa['date_fin']) ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Total</p>
                                    <p class="font-bold text-[#C9A84C] text-lg">
                                        <?= formatPrix($resa['montant_total']) ?>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- === BOUTONS D'ACTIONS === -->
                            <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-gray-200">
                                <!-- Détails -->
                                <a href="#" class="btn btn-outline-gold btn-sm">
                                    <i class="fas fa-eye mr-2"></i> Détails
                                </a>
                                
                                <!-- Annuler (si en attente) -->
                                <?php if($resa['statut'] === 'en_attente'): ?>
                                <a href="annuler.php?id=<?= $resa['id'] ?>" class="btn btn-error btn-sm confirm-delete">
                                    <i class="fas fa-times mr-2"></i> Annuler
                                </a>
                                <?php endif; ?>
                                
                                <!-- ★★★ FACTURE PDF - OUVERTURE NOUVEL ONGLET ★★★ -->
                                <?php if($resa['statut'] === 'confirmee' || $resa['statut'] === 'terminee'): ?>
                                <a href="facture_dompdf.php?id=<?= $resa['id'] ?>" 
                                   class="btn btn-pdf btn-sm"
                                   target="_blank"
                                   onclick="window.open(this.href, '_blank'); return false;">
                                    <i class="fas fa-file-pdf mr-2"></i> Facture PDF
                                </a>
                                <?php endif; ?>
                                
                                <!-- ★★★ EXPORT EXCEL INDIVIDUEL ★★★ -->
                                <button onclick="exportReservation(<?= $resa['id'] ?>)" 
                                        class="btn btn-excel btn-sm">
                                    <i class="fas fa-file-excel mr-2"></i> Exporter
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Export all reservations -->
            <div class="text-center mt-8">
                <button onclick="exportAllReservations()" class="btn btn-excel">
                    <i class="fas fa-file-excel mr-2"></i> Exporter toutes les réservations
                </button>
            </div>

            <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-serif text-[#0A0F2C]">Aucune réservation</h3>
                <p class="text-gray-500 mb-4">Vous n'avez pas encore effectué de réservation</p>
                <a href="ajouter.php" class="btn btn-gold text-white">
                    <i class="fas fa-plus-circle mr-2"></i> Réserver maintenant
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>

    <script>
    /**
     * Exporter une réservation individuelle vers Excel
     */
    function exportReservation(id) {
        window.location.href = 'export_excel.php?action=single&id=' + id;
    }

    /**
     * Exporter toutes les réservations vers Excel
     */
    function exportAllReservations() {
        window.location.href = 'export_excel.php?action=all';
    }

    /**
     * Confirmation de suppression
     */
    document.querySelectorAll('.confirm-delete').forEach(el => {
        el.addEventListener('click', function(e) {
            if (!confirm('⚠️ Êtes-vous sûr de vouloir annuler cette réservation ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    </script>

</body>
</html>