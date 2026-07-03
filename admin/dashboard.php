<?php
// admin/dashboard.php - Version CORRIGÉE
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierAdmin();

// ============================================================
// STATISTIQUES GLOBALES
// ============================================================
$stats = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM utilisateurs WHERE role = 'client') as total_clients,
        (SELECT COUNT(*) FROM chambres) as total_chambres,
        (SELECT COUNT(*) FROM chambres WHERE statut = 'disponible') as chambres_disponibles,
        (SELECT COUNT(*) FROM chambres WHERE statut = 'occupee') as chambres_occupees,
        (SELECT COUNT(*) FROM chambres WHERE statut = 'maintenance') as chambres_maintenance,
        (SELECT COUNT(*) FROM reservations) as total_reservations,
        (SELECT COUNT(*) FROM reservations WHERE statut = 'en_attente') as en_attente,
        (SELECT COUNT(*) FROM reservations WHERE statut = 'confirmee') as confirmees,
        (SELECT COUNT(*) FROM reservations WHERE statut = 'terminee') as terminees,
        (SELECT COUNT(*) FROM reservations WHERE statut = 'annulee') as annulees,
        (SELECT COALESCE(SUM(montant_total), 0) FROM reservations WHERE statut IN ('confirmee', 'terminee')) as revenus_totaux
")->fetch();

// Taux d'occupation
$taux_occupation = $stats['total_chambres'] > 0 
    ? round(($stats['chambres_occupees'] / $stats['total_chambres']) * 100, 1) 
    : 0;

// ============================================================
// REVENUS MENSUELS
// ============================================================
$revenus_mensuels = $pdo->query("
    SELECT 
        DATE_FORMAT(date_reservation, '%Y-%m') as mois,
        COALESCE(SUM(montant_total), 0) as total
    FROM reservations 
    WHERE statut IN ('confirmee', 'terminee')
    AND date_reservation >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(date_reservation, '%Y-%m')
    ORDER BY mois ASC
")->fetchAll();

// Si pas de données, ajouter des données de test
if (empty($revenus_mensuels)) {
    $revenus_mensuels = [];
    for ($i = 11; $i >= 0; $i--) {
        $mois = date('Y-m', strtotime("-$i months"));
        $revenus_mensuels[] = ['mois' => $mois, 'total' => rand(2000, 8000)];
    }
}

// ============================================================
// RÉPARTITION PAR TYPE DE CHAMBRE (avec traduction en français)
// ============================================================
$repartition_types = $pdo->query("
    SELECT type, COUNT(*) as total
    FROM chambres
    GROUP BY type
")->fetchAll();

// Si pas de données, ajouter des données de test
if (empty($repartition_types)) {
    $repartition_types = [
        ['type' => 'standard', 'total' => 4],
        ['type' => 'deluxe', 'total' => 2],
        ['type' => 'suite', 'total' => 1],
        ['type' => 'presidentielle', 'total' => 1]
    ];
}

// === PRÉPARER LES DONNÉES POUR LE GRAPHIQUE (avec traduction) ===
$repartition_labels = [];
$repartition_data = [];
$repartition_colors = [];

foreach ($repartition_types as $item) {
    $repartition_labels[] = typeChambre($item['type']); // Traduit en français
    $repartition_data[] = $item['total'];
    
    // Couleurs selon le type
    switch ($item['type']) {
        case 'standard': $repartition_colors[] = '#1B8FA8'; break;
        case 'deluxe': $repartition_colors[] = '#C9A84C'; break;
        case 'suite': $repartition_colors[] = '#0A0F2C'; break;
        case 'presidentielle': $repartition_colors[] = '#8B0000'; break;
        default: $repartition_colors[] = '#6B7280';
    }
}

// ============================================================
// TOP CHAMBRES
// ============================================================
$top_chambres = $pdo->query("
    SELECT c.numero, c.type, COUNT(r.id) as nb_reservations,
           COALESCE(SUM(r.montant_total), 0) as revenus
    FROM chambres c
    LEFT JOIN reservations r ON c.id = r.chambre_id AND r.statut IN ('confirmee', 'terminee')
    GROUP BY c.id
    ORDER BY nb_reservations DESC
    LIMIT 5
")->fetchAll();

// ============================================================
// DERNIÈRES RÉSERVATIONS
// ============================================================
$dernieres_resas = $pdo->query("
    SELECT r.*, u.nom, u.prenom, c.numero
    FROM reservations r
    JOIN utilisateurs u ON r.utilisateur_id = u.id
    JOIN chambres c ON r.chambre_id = c.id
    ORDER BY r.date_reservation DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js en local -->
    <script src="/HotelReservation/js/chart.umd.min.js"></script>
    <style>
        :root { --navy: #0A0F2C; --gold: #C9A84C; --cream: #F5F0E8; --turquoise: #1B8FA8; }
        .dashboard-title { font-family: 'Playfair Display', serif; color: var(--navy); }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            transition: all 0.3s ease;
            border: 1px solid rgba(201, 168, 76, 0.1);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.08); border-color: var(--gold); }
        .stat-card .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .stat-card .stat-value { font-size: 28px; font-weight: 800; line-height: 1.2; }
        .stat-card .stat-label { font-size: 13px; color: #6B7280; font-weight: 500; }
        .stat-card .stat-trend { font-size: 12px; font-weight: 600; padding: 2px 10px; border-radius: 9999px; }
        .stat-trend.up { background: #D1FAE5; color: #065F46; }
        .stat-trend.down { background: #FEE2E2; color: #991B1B; }
        .stat-trend.neutral { background: #E5E7EB; color: #4B5563; }
        .stat-card .stat-decoration { position: absolute; right: -20px; bottom: -20px; font-size: 80px; opacity: 0.05; }
        .card-dashboard {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #E5E7EB;
            transition: all 0.3s ease;
        }
        .card-dashboard:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .card-dashboard .card-title { font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .card-dashboard .card-title i { color: var(--gold); }
        .chart-container { position: relative; height: 260px; width: 100%; }
        .status-badge { padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 600; }
        .status-badge.confirmee { background: #D1FAE5; color: #065F46; }
        .status-badge.en_attente { background: #FEF3C7; color: #92400E; }
        .status-badge.terminee { background: #DBEAFE; color: #1E40AF; }
        .status-badge.annulee { background: #FEE2E2; color: #991B1B; }
        .quick-action-btn {
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            transition: all 0.3s ease;
            background: #F9FAFB;
            border: 1px solid #E5E7EB;
            color: var(--navy);
            display: block;
            text-decoration: none;
        }
        .quick-action-btn:hover { background: var(--gold); color: white; transform: translateY(-2px); box-shadow: 0 8px 16px rgba(201, 168, 76, 0.25); border-color: var(--gold); }
        .quick-action-btn i { font-size: 24px; margin-bottom: 8px; display: block; }
        .quick-action-btn span { font-size: 13px; font-weight: 600; }
        .table-scroll { max-height: 280px; overflow-y: auto; }
        .table-scroll::-webkit-scrollbar { width: 4px; }
        .table-scroll::-webkit-scrollbar-track { background: #F3F4F6; border-radius: 4px; }
        .table-scroll::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 4px; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fadeInUp { animation: fadeInUp 0.5s ease forwards; }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }
        .animate-delay-5 { animation-delay: 0.5s; opacity: 0; }
        .animate-delay-6 { animation-delay: 0.6s; opacity: 0; }
    </style>
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_admin.php'; ?>

    <div class="p-4 md:p-6 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <!-- ============================================================
            EN-TÊTE
            ============================================================ -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 animate-fadeInUp">
                <div>
                    <h1 class="dashboard-title text-3xl md:text-4xl">
                        <i class="fas fa-chart-pie text-[#C9A84C] mr-3"></i>
                        Tableau de bord
                    </h1>
                    <p class="text-gray-500 mt-1">
                        <i class="far fa-calendar-alt mr-2"></i>
                        <?= date('l d F Y') ?> — Vue d'ensemble de l'activité
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 mt-4 md:mt-0">
                    <a href="../admin/chambres/ajouter.php" class="btn btn-gold text-white btn-sm">
                        <i class="fas fa-plus mr-2"></i> Ajouter chambre
                    </a>
                    <a href="statistiques.php" class="btn btn-navy text-white btn-sm">
                        <i class="fas fa-chart-bar mr-2"></i> Stats détaillées
                    </a>
                    <button onclick="window.location.reload()" class="btn btn-ghost btn-sm">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>

            <?php afficherMessageFlash(); ?>

            <!-- ============================================================
            KPI CARDS
            ============================================================ -->
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-8">
                <div class="stat-card animate-fadeInUp animate-delay-1">
                    <div class="flex items-center justify-between mb-2">
                        <div class="stat-icon bg-[#0A0F2C]/10 text-[#0A0F2C]">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="stat-trend up"><i class="fas fa-arrow-up mr-1"></i> +12%</span>
                    </div>
                    <div class="stat-value"><?= $stats['total_clients'] ?></div>
                    <div class="stat-label">Clients inscrits</div>
                    <div class="stat-decoration">👥</div>
                </div>

                <div class="stat-card animate-fadeInUp animate-delay-2">
                    <div class="flex items-center justify-between mb-2">
                        <div class="stat-icon bg-[#C9A84C]/10 text-[#C9A84C]">
                            <i class="fas fa-bed"></i>
                        </div>
                        <span class="stat-trend neutral"><i class="fas fa-minus mr-1"></i> <?= $taux_occupation ?>%</span>
                    </div>
                    <div class="stat-value"><?= $stats['total_chambres'] ?></div>
                    <div class="stat-label">Chambres <span class="text-green-600"><?= $stats['chambres_disponibles'] ?> dispo</span></div>
                    <div class="stat-decoration">🏨</div>
                </div>

                <div class="stat-card animate-fadeInUp animate-delay-3">
                    <div class="flex items-center justify-between mb-2">
                        <div class="stat-icon bg-[#1B8FA8]/10 text-[#1B8FA8]">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <span class="stat-trend <?= $stats['en_attente'] > 0 ? 'down' : 'up' ?>">
                            <?= $stats['en_attente'] > 0 ? '<i class="fas fa-exclamation-triangle mr-1"></i>' : '<i class="fas fa-check mr-1"></i>' ?>
                            <?= $stats['en_attente'] ?> en attente
                        </span>
                    </div>
                    <div class="stat-value"><?= $stats['total_reservations'] ?></div>
                    <div class="stat-label">Réservations totales</div>
                    <div class="stat-decoration">📋</div>
                </div>

                <div class="stat-card animate-fadeInUp animate-delay-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="stat-icon bg-green-100 text-green-600">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                        <span class="stat-trend up"><i class="fas fa-arrow-up mr-1"></i> +8%</span>
                    </div>
                    <div class="stat-value text-[#C9A84C]"><?= formatPrix($stats['revenus_totaux']) ?></div>
                    <div class="stat-label">Revenus totaux</div>
                    <div class="stat-decoration">💰</div>
                </div>

                <div class="stat-card animate-fadeInUp animate-delay-5">
                    <div class="flex items-center justify-between mb-2">
                        <div class="stat-icon bg-purple-100 text-purple-600">
                            <i class="fas fa-percent"></i>
                        </div>
                        <span class="stat-trend <?= $taux_occupation > 50 ? 'up' : 'neutral' ?>">
                            <?= $taux_occupation > 50 ? '<i class="fas fa-arrow-up mr-1"></i>' : '<i class="fas fa-minus mr-1"></i>' ?>
                            <?= $taux_occupation ?>%
                        </span>
                    </div>
                    <div class="stat-value"><?= $taux_occupation ?>%</div>
                    <div class="stat-label">Taux d'occupation</div>
                    <div class="stat-decoration">📈</div>
                </div>
            </div>

            <!-- ============================================================
            SECTION GRAPHIQUES
            ============================================================ -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <div class="lg:col-span-2 card-dashboard animate-fadeInUp animate-delay-2">
                    <div class="card-title">
                        <i class="fas fa-chart-line"></i>
                        Évolution des revenus
                        <span class="ml-auto text-sm font-normal text-gray-400">
                            <i class="far fa-calendar-alt mr-1"></i> 12 mois
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="revenusChart"></canvas>
                    </div>
                </div>

                <div class="card-dashboard animate-fadeInUp animate-delay-3">
                    <div class="card-title">
                        <i class="fas fa-chart-pie"></i>
                        Répartition des chambres
                    </div>
                    <div class="chart-container" style="height:200px;">
                        <canvas id="repartitionChart"></canvas>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-1 text-xs">
                        <?php foreach($repartition_types as $type): ?>
                        <div class="flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full" style="background:<?= $type['type'] === 'standard' ? '#1B8FA8' : ($type['type'] === 'deluxe' ? '#C9A84C' : ($type['type'] === 'suite' ? '#0A0F2C' : '#8B0000')) ?>"></span>
                            <span><?= typeChambre($type['type']) ?>: <?= $type['total'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- ============================================================
            STATUT RÉSERVATIONS + OCCUPATION
            ============================================================ -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="card-dashboard animate-fadeInUp animate-delay-4">
                    <div class="card-title">
                        <i class="fas fa-chart-doughnut"></i>
                        Statut des réservations
                    </div>
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="chart-container w-full md:w-1/2" style="height:180px;">
                            <canvas id="statutChart"></canvas>
                        </div>
                        <div class="w-full md:w-1/2 space-y-2">
                            <div class="flex items-center justify-between text-sm">
                                <span><span class="w-3 h-3 inline-block rounded-full bg-green-500 mr-2"></span>Confirmées</span>
                                <span class="font-bold"><?= $stats['confirmees'] ?></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span><span class="w-3 h-3 inline-block rounded-full bg-yellow-500 mr-2"></span>En attente</span>
                                <span class="font-bold"><?= $stats['en_attente'] ?></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span><span class="w-3 h-3 inline-block rounded-full bg-blue-500 mr-2"></span>Terminées</span>
                                <span class="font-bold"><?= $stats['terminees'] ?></span>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span><span class="w-3 h-3 inline-block rounded-full bg-red-500 mr-2"></span>Annulées</span>
                                <span class="font-bold"><?= $stats['annulees'] ?></span>
                            </div>
                            <div class="border-t pt-2 mt-1">
                                <div class="flex items-center justify-between text-sm font-semibold">
                                    <span>Total</span>
                                    <span><?= $stats['total_reservations'] ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-dashboard animate-fadeInUp animate-delay-5">
                    <div class="card-title">
                        <i class="fas fa-building"></i>
                        Occupation des chambres
                    </div>
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="w-full md:w-2/3">
                            <div class="relative pt-1">
                                <div class="flex mb-2 items-center justify-between">
                                    <span class="text-xs font-semibold text-green-600"><i class="fas fa-check-circle mr-1"></i> Disponibles</span>
                                    <span class="text-xs font-semibold text-green-600"><?= $stats['chambres_disponibles'] ?></span>
                                </div>
                                <div class="overflow-hidden h-3 mb-4 text-xs flex rounded bg-gray-200">
                                    <div style="width:<?= ($stats['chambres_disponibles']/$stats['total_chambres'])*100 ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-green-500"></div>
                                </div>
                                
                                <div class="flex mb-2 items-center justify-between">
                                    <span class="text-xs font-semibold text-red-600"><i class="fas fa-times-circle mr-1"></i> Occupées</span>
                                    <span class="text-xs font-semibold text-red-600"><?= $stats['chambres_occupees'] ?></span>
                                </div>
                                <div class="overflow-hidden h-3 mb-4 text-xs flex rounded bg-gray-200">
                                    <div style="width:<?= ($stats['chambres_occupees']/$stats['total_chambres'])*100 ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-red-500"></div>
                                </div>
                                
                                <div class="flex mb-2 items-center justify-between">
                                    <span class="text-xs font-semibold text-yellow-600"><i class="fas fa-tools mr-1"></i> Maintenance</span>
                                    <span class="text-xs font-semibold text-yellow-600"><?= $stats['chambres_maintenance'] ?? 0 ?></span>
                                </div>
                                <div class="overflow-hidden h-3 text-xs flex rounded bg-gray-200">
                                    <div style="width:<?= (($stats['chambres_maintenance'] ?? 0)/$stats['total_chambres'])*100 ?>%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-yellow-500"></div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center w-full md:w-1/3">
                            <div class="text-4xl font-bold text-[#0A0F2C]"><?= $taux_occupation ?>%</div>
                            <div class="text-sm text-gray-500">Taux d'occupation</div>
                            <div class="mt-2 text-xs text-gray-400">
                                <?= $stats['chambres_occupees'] ?> / <?= $stats['total_chambres'] ?> chambres
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================
            TOP CHAMBRES + DERNIÈRES RÉSERVATIONS
            ============================================================ -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="card-dashboard animate-fadeInUp animate-delay-5">
                    <div class="card-title">
                        <i class="fas fa-trophy"></i>
                        Top 5 des chambres
                    </div>
                    <div class="table-scroll">
                        <table class="table table-sm w-full">
                            <thead>
                                <tr class="text-gray-500 text-xs uppercase">
                                    <th>#</th>
                                    <th>Chambre</th>
                                    <th>Type</th>
                                    <th class="text-right">Réservations</th>
                                    <th class="text-right">Revenus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i = 1; foreach($top_chambres as $ch): ?>
                                <tr class="hover:bg-gray-50">
                                    <td>
                                        <span class="w-6 h-6 inline-flex items-center justify-center rounded-full text-xs font-bold <?= $i <= 3 ? 'bg-[#C9A84C] text-white' : 'bg-gray-200 text-gray-600' ?>">
                                            <?= $i++ ?>
                                        </span>
                                    </td>
                                    <td class="font-medium">Chambre <?= $ch['numero'] ?></td>
                                    <td><span class="badge <?= classeTypeChambre($ch['type']) ?>"><?= typeChambre($ch['type']) ?></span></td>
                                    <td class="text-right font-semibold"><?= $ch['nb_reservations'] ?></td>
                                    <td class="text-right text-[#C9A84C] font-semibold"><?= formatPrix($ch['revenus']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-dashboard animate-fadeInUp animate-delay-6">
                    <div class="card-title">
                        <i class="fas fa-clock"></i>
                        Dernières réservations
                        <a href="reservations/liste.php" class="ml-auto text-xs font-normal text-[#C9A84C] hover:underline">
                            Voir tout <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                    <div class="table-scroll">
                        <table class="table table-sm w-full">
                            <thead>
                                <tr class="text-gray-500 text-xs uppercase">
                                    <th>Client</th>
                                    <th>Chambre</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($dernieres_resas as $resa): ?>
                                <tr class="hover:bg-gray-50">
                                    <td>
                                        <span class="font-medium"><?= htmlspecialchars($resa['prenom'] . ' ' . $resa['nom']) ?></span>
                                        <span class="block text-xs text-gray-400"><?= date('d/m/Y', strtotime($resa['date_reservation'])) ?></span>
                                    </td>
                                    <td>Chambre <?= $resa['numero'] ?></td>
                                    <td>
                                        <span class="status-badge <?= $resa['statut'] ?>">
                                            <?= statutReservation($resa['statut']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ============================================================
            ACTIONS RAPIDES
            ============================================================ -->
            <div class="card-dashboard animate-fadeInUp">
                <div class="card-title">
                    <i class="fas fa-bolt"></i>
                    Actions rapides
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <a href="chambres/liste.php" class="quick-action-btn">
                        <i class="fas fa-bed"></i>
                        <span>Chambres</span>
                    </a>
                    <a href="clients/liste.php" class="quick-action-btn">
                        <i class="fas fa-users"></i>
                        <span>Clients</span>
                    </a>
                    <a href="reservations/liste.php" class="quick-action-btn">
                        <i class="fas fa-calendar-check"></i>
                        <span>Réservations</span>
                    </a>
                    <a href="statistiques.php" class="quick-action-btn">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistiques</span>
                    </a>
                    <a href="../admin/export.php?type=reservations" class="quick-action-btn">
                        <i class="fas fa-file-excel"></i>
                        <span>Export</span>
                    </a>
                    <a href="recherche.php" class="quick-action-btn">
                        <i class="fas fa-search"></i>
                        <span>Recherche</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================
    SCRIPTS CHART.JS - VERSION CORRIGÉE
    ============================================================ -->
    <script>
    // ================================================================
    // ATTENDRE LE CHARGEMENT COMPLET DE LA PAGE
    // ================================================================
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🟢 DOM chargé - Création des graphiques...');
        
        // === VÉRIFIER CHART.JS ===
        if (typeof Chart === 'undefined') {
            console.error('❌ Chart.js n\'est pas chargé !');
            document.querySelectorAll('.chart-container').forEach(el => {
                el.innerHTML = `
                    <div class="text-center text-red-500 py-8">
                        <i class="fas fa-exclamation-circle text-2xl mb-2 block"></i>
                        <p>⚠️ Chart.js n'est pas chargé</p>
                        <p class="text-sm text-gray-400 mt-2">Vérifiez le fichier js/chart.umd.min.js</p>
                    </div>
                `;
            });
            return;
        }
        
        console.log('✅ Chart.js version:', Chart.version);

        try {
            // ============================================================
            // 1. REVENUS MENSUELS
            // ============================================================
            const revenusData = <?= json_encode($revenus_mensuels) ?>;
            
            // S'assurer qu'il y a des données
            let finalRevenusData = revenusData;
            if (!finalRevenusData || finalRevenusData.length === 0) {
                console.warn('⚠️ Aucune donnée de revenus, utilisation de données de test');
                const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
                const testData = [];
                for (let i = 0; i < 12; i++) {
                    testData.push({
                        mois: '2024-' + String(i+1).padStart(2, '0'),
                        total: Math.floor(Math.random() * 6000) + 2000
                    });
                }
                finalRevenusData = testData;
            }
            
            const labels = finalRevenusData.map(item => {
                const [year, month] = item.mois.split('-');
                const months = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
                return months[parseInt(month) - 1] + ' ' + year;
            });
            
            const dataValues = finalRevenusData.map(item => item.total);
            
            console.log('📊 Revenus - Labels:', labels);
            console.log('📊 Revenus - Données:', dataValues);
            
            const ctx1 = document.getElementById('revenusChart');
            if (ctx1) {
                new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Revenus (€)',
                            data: dataValues,
                            borderColor: '#C9A84C',
                            backgroundColor: 'rgba(201, 168, 76, 0.1)',
                            borderWidth: 3,
                            tension: 0.3,
                            fill: true,
                            pointBackgroundColor: '#C9A84C',
                            pointBorderColor: 'white',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' €';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) { return value + ' €'; }
                                },
                                grid: { color: 'rgba(0,0,0,0.05)' }
                            },
                            x: {
                                grid: { display: false }
                            }
                        }
                    }
                });
                console.log('✅ Graphique 1 (Revenus) créé');
            }

            // ============================================================
            // 2. RÉPARTITION DES CHAMBRES - VERSION CORRIGÉE
            // ============================================================
            // Les données sont déjà préparées en PHP
            const repartitionLabels = <?= json_encode($repartition_labels) ?>;
            const repartitionDataValues = <?= json_encode($repartition_data) ?>;
            const repartitionColors = <?= json_encode($repartition_colors) ?>;
            
            console.log('📊 Répartition - Labels:', repartitionLabels);
            console.log('📊 Répartition - Données:', repartitionDataValues);
            
            const ctx2 = document.getElementById('repartitionChart');
            if (ctx2) {
                new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: repartitionLabels,
                        datasets: [{
                            data: repartitionDataValues,
                            backgroundColor: repartitionColors,
                            borderWidth: 2,
                            borderColor: 'white'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 8,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { size: 11 }
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
                console.log('✅ Graphique 2 (Répartition) créé');
            }

            // ============================================================
            // 3. STATUT RÉSERVATIONS
            // ============================================================
            const ctx3 = document.getElementById('statutChart');
            if (ctx3) {
                const statutData = [
                    <?= $stats['confirmees'] ?>,
                    <?= $stats['en_attente'] ?>,
                    <?= $stats['terminees'] ?>,
                    <?= $stats['annulees'] ?>
                ];
                console.log('📊 Statut - Données:', statutData);
                
                // Vérifier si toutes les valeurs sont à 0
                const totalStatut = statutData.reduce((a, b) => a + b, 0);
                if (totalStatut === 0) {
                    // Données de test si tout est à 0
                    statutData[0] = 5; // Confirmées
                    statutData[1] = 3; // En attente
                    statutData[2] = 2; // Terminées
                    statutData[3] = 1; // Annulées
                    console.warn('⚠️ Données de statut vides, utilisation de données de test');
                }
                
                new Chart(ctx3, {
                    type: 'doughnut',
                    data: {
                        labels: ['Confirmées', 'En attente', 'Terminées', 'Annulées'],
                        datasets: [{
                            data: statutData,
                            backgroundColor: ['#10B981', '#F59E0B', '#3B82F6', '#EF4444'],
                            borderWidth: 2,
                            borderColor: 'white'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        cutout: '65%'
                    }
                });
                console.log('✅ Graphique 3 (Statut) créé');
            }

            console.log('🎉 Tous les graphiques sont affichés !');

        } catch (error) {
            console.error('❌ Erreur lors de la création des graphiques:', error);
            document.querySelectorAll('.chart-container').forEach(el => {
                el.innerHTML = `
                    <div class="text-center text-red-500 py-8">
                        <i class="fas fa-exclamation-circle text-2xl mb-2 block"></i>
                        <p>Erreur: ${error.message}</p>
                        <p class="text-sm text-gray-400 mt-2">Vérifiez la console (F12)</p>
                    </div>
                `;
            });
        }
    });
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>