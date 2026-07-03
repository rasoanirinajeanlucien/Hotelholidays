<?php
// admin/reservations/liste.php
// Gestion des réservations - Espace Administrateur
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

// Récupérer toutes les réservations
$reservations = $pdo->query("
    SELECT 
        r.*, 
        u.nom, 
        u.prenom, 
        u.email, 
        c.numero, 
        c.type
    FROM reservations r
    JOIN utilisateurs u ON r.utilisateur_id = u.id
    JOIN chambres c ON r.chambre_id = c.id
    ORDER BY r.date_reservation DESC
")->fetchAll();

// Statistiques
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
        SUM(CASE WHEN statut = 'confirmee' THEN 1 ELSE 0 END) as confirmees,
        SUM(CASE WHEN statut = 'terminee' THEN 1 ELSE 0 END) as terminees,
        SUM(CASE WHEN statut = 'annulee' THEN 1 ELSE 0 END) as annulees,
        SUM(montant_total) as total_revenus
    FROM reservations
")->fetch();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des réservations - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #F5F0E8;
            font-family: 'Inter', sans-serif;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(10, 15, 44, 0.08);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            box-shadow: 0 12px 48px rgba(10, 15, 44, 0.15);
        }
        .btn-pdf {
            background: linear-gradient(135deg, #DC2626, #B91C1C);
            color: white !important;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-pdf:hover {
            background: linear-gradient(135deg, #B91C1C, #991B1B);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }
        .btn-excel {
            background: linear-gradient(135deg, #16A34A, #15803D);
            color: white !important;
            border: none;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .btn-excel:hover {
            background: linear-gradient(135deg, #15803D, #166534);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);
        }
        .badge-statut {
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-statut.en_attente { background: #FEF3C7; color: #92400E; }
        .badge-statut.confirmee { background: #D1FAE5; color: #065F46; }
        .badge-statut.terminee { background: #DBEAFE; color: #1E40AF; }
        .badge-statut.annulee { background: #FEE2E2; color: #991B1B; }
        
        /* Animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease forwards;
        }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }
        .animate-delay-5 { animation-delay: 0.5s; opacity: 0; }
    </style>
</head>
<body>
    <?php include '../../includes/menu_admin.php'; ?>

    <div class="p-4 md:p-8 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            <!-- EN-TÊTE -->
            <div class="glass-card rounded-2xl p-6 md:p-8 mb-8 animate-fadeInUp">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="font-serif text-3xl md:text-4xl text-[#0A0F2C] flex items-center gap-3">
                            <i class="fas fa-calendar-check text-[#C9A84C]"></i>
                            Gestion des réservations
                        </h1>
                        <p class="text-gray-500 mt-1">
                            <i class="far fa-calendar-alt text-[#C9A84C] mr-2"></i>
                            <?= date('l d F Y') ?> — Vue d'ensemble
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="../dashboard.php" class="btn btn-warning btn-sm gap-2 text-white">
                            <i class="fas fa-chart-pie"></i> Dashboard
                        </a>
                        <!-- ★★★ EXPORT EXCEL GLOBAL ★★★ -->
                        <a href="../export.php?type=reservations" class="btn btn-excel btn-sm gap-2">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>
            </div>

            <!-- STATISTIQUES -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="stat bg-white rounded-2xl shadow-sm border border-[#C9A84C]/10 animate-fadeInUp animate-delay-1">
                    <div class="stat-figure text-[#0A0F2C]"><i class="fas fa-list text-2xl opacity-30"></i></div>
                    <div class="stat-title text-gray-500 text-sm">Total</div>
                    <div class="stat-value text-[#0A0F2C] font-serif text-2xl"><?= $stats['total'] ?? 0 ?></div>
                </div>
                <div class="stat bg-white rounded-2xl shadow-sm border border-yellow-200 animate-fadeInUp animate-delay-2">
                    <div class="stat-figure text-yellow-600"><i class="fas fa-clock text-2xl opacity-30"></i></div>
                    <div class="stat-title text-gray-500 text-sm">En attente</div>
                    <div class="stat-value text-yellow-600 font-serif text-2xl"><?= $stats['en_attente'] ?? 0 ?></div>
                </div>
                <div class="stat bg-white rounded-2xl shadow-sm border border-green-200 animate-fadeInUp animate-delay-3">
                    <div class="stat-figure text-green-600"><i class="fas fa-check-circle text-2xl opacity-30"></i></div>
                    <div class="stat-title text-gray-500 text-sm">Confirmées</div>
                    <div class="stat-value text-green-600 font-serif text-2xl"><?= $stats['confirmees'] ?? 0 ?></div>
                </div>
                <div class="stat bg-white rounded-2xl shadow-sm border border-blue-200 animate-fadeInUp animate-delay-4">
                    <div class="stat-figure text-blue-600"><i class="fas fa-flag-checkered text-2xl opacity-30"></i></div>
                    <div class="stat-title text-gray-500 text-sm">Terminées</div>
                    <div class="stat-value text-blue-600 font-serif text-2xl"><?= $stats['terminees'] ?? 0 ?></div>
                </div>
                <div class="stat bg-white rounded-2xl shadow-sm border border-[#C9A84C]/20 animate-fadeInUp animate-delay-5">
                    <div class="stat-figure text-[#C9A84C]"><i class="fas fa-euro-sign text-2xl opacity-30"></i></div>
                    <div class="stat-title text-gray-500 text-sm">Revenus</div>
                    <div class="stat-value text-[#C9A84C] font-serif text-2xl"><?= formatPrix($stats['total_revenus'] ?? 0) ?></div>
                </div>
            </div>

            <!-- FILTRES -->
            <div class="glass-card rounded-2xl p-6 mb-6 animate-fadeInUp animate-delay-1">
                <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-[#0A0F2C]">Statut</label>
                        <select name="statut" class="select select-bordered select-sm focus:border-[#C9A84C]">
                            <option value="">Tous</option>
                            <option value="en_attente">En attente</option>
                            <option value="confirmee">Confirmée</option>
                            <option value="terminee">Terminée</option>
                            <option value="annulee">Annulée</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-[#0A0F2C]">Date début</label>
                        <input type="date" name="date_debut" class="input input-bordered input-sm focus:border-[#C9A84C]">
                    </div>
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-[#0A0F2C]">Date fin</label>
                        <input type="date" name="date_fin" class="input input-bordered input-sm focus:border-[#C9A84C]">
                    </div>
                    <div class="form-control flex flex-row gap-2">
                        <button type="submit" class="btn btn-warning btn-sm text-white gap-2">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                        <a href="liste.php" class="btn btn-ghost btn-sm">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- TABLEAU -->
            <?php afficherMessageFlash(); ?>

            <div class="glass-card rounded-2xl overflow-hidden animate-fadeInUp animate-delay-2">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-[#0A0F2C] text-white">
                            <tr>
                                <th>#</th>
                                <th>Client</th>
                                <th>Chambre</th>
                                <th>Dates</th>
                                <th class="text-center">Pers.</th>
                                <th class="text-right">Montant</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($reservations) > 0): ?>
                                <?php foreach($reservations as $resa): ?>
                                <tr class="hover:bg-[#C9A84C]/5 transition-all">
                                    <td class="font-semibold text-[#0A0F2C]">#<?= str_pad($resa['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                    <td>
                                        <div class="flex flex-col">
                                            <span class="font-medium"><?= htmlspecialchars($resa['prenom'] . ' ' . $resa['nom']) ?></span>
                                            <span class="text-xs text-gray-400"><?= htmlspecialchars($resa['email']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex flex-col">
                                            <span class="font-medium">Chambre <?= $resa['numero'] ?></span>
                                            <span class="text-xs text-gray-400"><?= typeChambre($resa['type']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex flex-col">
                                            <span class="text-sm"><?= date('d/m/Y', strtotime($resa['date_debut'])) ?></span>
                                            <span class="text-xs text-gray-400">→ <?= date('d/m/Y', strtotime($resa['date_fin'])) ?></span>
                                            <span class="text-xs text-[#C9A84C]">
                                                <i class="fas fa-moon mr-1"></i> <?= calculerNuits($resa['date_debut'], $resa['date_fin']) ?> nuits
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-ghost gap-1">
                                            <i class="fas fa-user text-[#C9A84C]"></i> <?= $resa['nb_personnes'] ?>
                                        </span>
                                    </td>
                                    <td class="text-right font-bold text-[#C9A84C]"><?= formatPrix($resa['montant_total']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-statut <?= $resa['statut'] ?>">
                                            <?= statutReservation($resa['statut']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex flex-wrap gap-2 justify-center">
                                            
                                            <!-- ★★★ CONFIRMER ★★★ -->
                                            <?php if($resa['statut'] === 'en_attente'): ?>
                                            <a href="confirmer.php?id=<?= $resa['id'] ?>" 
                                               class="btn btn-success btn-sm btn-square"
                                               title="Confirmer">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <?php endif; ?>
                                            
                                            <!-- ★★★ ANNULER ★★★ -->
                                            <?php if($resa['statut'] !== 'annulee' && $resa['statut'] !== 'terminee'): ?>
                                            <a href="annuler.php?id=<?= $resa['id'] ?>" 
                                               class="btn btn-error btn-sm btn-square confirm-delete"
                                               title="Annuler">
                                                <i class="fas fa-times"></i>
                                            </a>
                                            <?php endif; ?>
                                            
                                            <!-- ★★★ FACTURE PDF ★★★ -->
                                            <?php if($resa['statut'] === 'confirmee' || $resa['statut'] === 'terminee'): ?>
                                            <a href="/HotelReservation/client/reservations/facture_dompdf.php?id=<?= $resa['id'] ?>" 
                                               class="btn-pdf"
                                               target="_blank"
                                               title="Facture PDF">
                                                <i class="fas fa-file-pdf"></i> PDF
                                            </a>
                                            <?php endif; ?>
                                            
                                            <!-- ★★★ EXPORT EXCEL INDIVIDUEL ★★★ -->
                                            <button onclick="exportReservation(<?= $resa['id'] ?>)" 
                                                    class="btn-excel"
                                                    title="Exporter en Excel">
                                                <i class="fas fa-file-excel"></i>
                                            </button>
                                            
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-12">
                                        <i class="fas fa-calendar-times text-5xl mb-4 block text-gray-300"></i>
                                        <p class="text-lg font-serif text-[#0A0F2C]">Aucune réservation trouvée</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PIED DE TABLEAU -->
            <?php if(count($reservations) > 0): ?>
            <div class="mt-6 flex flex-wrap justify-between items-center gap-4 text-sm text-gray-500">
                <div>
                    <i class="fas fa-info-circle text-[#C9A84C] mr-2"></i>
                    <span><?= count($reservations) ?> réservation(s) affichée(s)</span>
                </div>
                <div class="flex flex-wrap gap-4">
                    <span><span class="w-3 h-3 rounded-full bg-green-500 inline-block mr-1"></span> Confirmées: <?= $stats['confirmees'] ?? 0 ?></span>
                    <span><span class="w-3 h-3 rounded-full bg-yellow-500 inline-block mr-1"></span> En attente: <?= $stats['en_attente'] ?? 0 ?></span>
                    <span><span class="w-3 h-3 rounded-full bg-red-500 inline-block mr-1"></span> Annulées: <?= $stats['annulees'] ?? 0 ?></span>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>

    <script>
    // ★★★ FONCTION POUR EXPORT EXCEL INDIVIDUEL ★★★
    function exportReservation(id) {
        // Utiliser le chemin absolu
        window.location.href = '/HotelReservation/client/reservations/export_excel.php?action=single&id=' + id;
    }

    // ★★★ CONFIRMATION DE SUPPRESSION ★★★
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