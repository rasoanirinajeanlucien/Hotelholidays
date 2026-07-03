<?php
// admin/chambres/liste.php
// Gestion des chambres - Espace Administrateur
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

// Récupérer toutes les chambres
$chambres = $pdo->query("
    SELECT * FROM chambres 
    ORDER BY numero ASC
")->fetchAll();

// Statistiques des chambres
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN statut = 'disponible' THEN 1 ELSE 0 END) as disponibles,
        SUM(CASE WHEN statut = 'occupee' THEN 1 ELSE 0 END) as occupees,
        SUM(CASE WHEN statut = 'maintenance' THEN 1 ELSE 0 END) as maintenances,
        ROUND(AVG(prix_nuit), 2) as prix_moyen,
        MAX(prix_nuit) as prix_max,
        MIN(prix_nuit) as prix_min
    FROM chambres
")->fetch();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des chambres - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#0A0F2C',
                        gold: '#C9A84C',
                        cream: '#F5F0E8',
                        turquoise: '#1B8FA8',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            border: 1px solid rgba(201, 168, 76, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #C9A84C, #1B8FA8);
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .stat-card:hover::before {
            opacity: 1;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(10, 15, 44, 0.08);
            border-color: rgba(201, 168, 76, 0.3);
        }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            transition: all 0.4s ease;
        }
        .stat-card:hover .stat-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        .stat-card .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #0A0F2C;
        }
        .stat-card .stat-label {
            font-size: 13px;
            color: #6B7280;
            font-weight: 500;
        }
        .btn-gold {
            background: linear-gradient(135deg, #C9A84C, #b8943a);
            color: white !important;
            border: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #b8943a, #a07d2e);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(201, 168, 76, 0.3);
        }
        .btn-navy {
            background: linear-gradient(135deg, #0A0F2C, #1a1f4a);
            color: white !important;
            border: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-navy:hover {
            background: linear-gradient(135deg, #1a1f4a, #2a2f5a);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(10, 15, 44, 0.3);
        }
        .btn-excel {
            background: linear-gradient(135deg, #16A34A, #15803D);
            color: white !important;
            border: none;
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-excel:hover {
            background: linear-gradient(135deg, #15803D, #166534);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(22, 163, 74, 0.3);
        }
        .badge-statut {
            padding: 4px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.02em;
            display: inline-block;
        }
        .badge-statut.disponible {
            background: #D1FAE5;
            color: #065F46;
        }
        .badge-statut.occupee {
            background: #FEE2E2;
            color: #991B1B;
        }
        .badge-statut.maintenance {
            background: #FEF3C7;
            color: #92400E;
        }
        .badge-type {
            padding: 3px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-type.standard { background: #DBEAFE; color: #1E40AF; }
        .badge-type.deluxe { background: #D1FAE5; color: #065F46; }
        .badge-type.suite { background: #FEF3C7; color: #92400E; }
        .badge-type.presidentielle { background: #FCE4EC; color: #880E4F; }
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(201, 168, 76, 0.1);
        }
        .table-container thead {
            background: #0A0F2C;
        }
        .table-container thead th {
            color: white !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.05em;
            padding: 12px 16px;
        }
        .table-container tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(10, 15, 44, 0.05);
        }
        .table-container tbody tr:hover {
            background: rgba(201, 168, 76, 0.04);
        }
        .table-container tbody td {
            padding: 12px 16px;
            vertical-align: middle;
        }
        .filter-container {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            border: 1px solid rgba(201, 168, 76, 0.1);
        }
        .filter-container select,
        .filter-container input {
            border: 2px solid #E5E7EB;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .filter-container select:focus,
        .filter-container input:focus {
            border-color: #C9A84C;
            outline: none;
            box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.15);
        }
        .chambre-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid #C9A84C;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease forwards;
        }
        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #F5F0E8;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #C9A84C, #1B8FA8);
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <?php include '../../includes/menu_admin.php'; ?>

    <div class="p-4 md:p-8 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            <!-- ============================================================
            EN-TÊTE
            ============================================================ -->
            <div class="glass-card rounded-2xl p-6 md:p-8 mb-8 animate-fadeInUp">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="font-serif text-3xl md:text-4xl text-navy flex items-center gap-3">
                            <i class="fas fa-bed text-gold"></i>
                            Gestion des chambres
                        </h1>
                        <p class="text-gray-500 mt-1">
                            <i class="far fa-calendar-alt text-gold mr-2"></i>
                            <?= date('l d F Y') ?> — Liste de toutes les chambres
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="ajouter.php" class="btn-gold btn-sm">
                            <i class="fas fa-plus-circle"></i> Nouvelle chambre
                        </a>
                        <a href="../export.php?type=chambres" class="btn-excel btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============================================================
            STATISTIQUES
            ============================================================ -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                <div class="stat-card animate-fadeInUp animate-delay-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value"><?= $stats['total'] ?? 0 ?></div>
                            <div class="stat-label">Total chambres</div>
                        </div>
                        <div class="stat-icon bg-navy/10 text-navy">
                            <i class="fas fa-hotel"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-green-600"><?= $stats['disponibles'] ?? 0 ?></div>
                            <div class="stat-label">Disponibles</div>
                        </div>
                        <div class="stat-icon bg-green-500/10 text-green-600">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-red-600"><?= $stats['occupees'] ?? 0 ?></div>
                            <div class="stat-label">Occupées</div>
                        </div>
                        <div class="stat-icon bg-red-500/10 text-red-600">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-gold"><?= formatPrix($stats['prix_moyen'] ?? 0) ?></div>
                            <div class="stat-label">Prix moyen</div>
                        </div>
                        <div class="stat-icon bg-gold/10 text-gold">
                            <i class="fas fa-euro-sign"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============================================================
            FILTRES
            ============================================================ -->
            <div class="filter-container glass-card rounded-2xl p-6 mb-6 animate-fadeInUp animate-delay-1">
                <form method="GET" action="" class="flex flex-wrap gap-4 items-end">
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-navy">
                            <i class="fas fa-search text-gold mr-2"></i> Recherche
                        </label>
                        <input type="text" name="search" placeholder="Numéro, type, description..." 
                               class="input input-bordered input-sm w-48 focus:border-gold focus:ring-2 focus:ring-gold/20">
                    </div>
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-navy">
                            <i class="fas fa-filter text-gold mr-2"></i> Statut
                        </label>
                        <select name="statut" class="select select-bordered select-sm focus:border-gold focus:ring-2 focus:ring-gold/20">
                            <option value="">Tous</option>
                            <option value="disponible">Disponible</option>
                            <option value="occupee">Occupée</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-navy">
                            <i class="fas fa-tag text-gold mr-2"></i> Type
                        </label>
                        <select name="type" class="select select-bordered select-sm focus:border-gold focus:ring-2 focus:ring-gold/20">
                            <option value="">Tous</option>
                            <option value="standard">Standard</option>
                            <option value="deluxe">Deluxe</option>
                            <option value="suite">Suite</option>
                            <option value="presidentielle">Présidentielle</option>
                        </select>
                    </div>
                    <div class="form-control flex flex-row gap-2">
                        <button type="submit" class="btn-gold btn-sm gap-2">
                            <i class="fas fa-filter"></i> Filtrer
                        </button>
                        <a href="liste.php" class="btn-navy btn-sm gap-2">
                            <i class="fas fa-undo"></i>
                        </a>
                    </div>
                </form>
            </div>

            <!-- ============================================================
            TABLEAU DES CHAMBRES
            ============================================================ -->
            <?php afficherMessageFlash(); ?>

            <div class="table-container glass-card rounded-2xl overflow-hidden animate-fadeInUp animate-delay-2">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Numéro</th>
                                <th>Type</th>
                                <th>Prix/nuit</th>
                                <th>Capacité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($chambres) > 0): ?>
                                <?php foreach($chambres as $chambre): ?>
                                <tr class="hover:bg-gold/5 transition-all">
                                    <td class="font-semibold text-navy"><?= $chambre['id'] ?></td>
                                    <td>
                                        <?php 
                                        $image = !empty($chambre['image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $chambre['image']);
                                        if($image): ?>
                                        <img src="<?= $chambre['image'] ?>" alt="Chambre <?= $chambre['numero'] ?>" class="chambre-image">
                                        <?php else: ?>
                                        <div class="w-16 h-16 bg-gold/10 rounded-xl flex items-center justify-center border-2 border-gold/30">
                                            <i class="fas fa-bed text-gold text-2xl"></i>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-medium text-navy"><?= $chambre['numero'] ?></td>
                                    <td>
                                        <span class="badge-type <?= $chambre['type'] ?>">
                                            <?= typeChambre($chambre['type']) ?>
                                        </span>
                                    </td>
                                    <td class="font-bold text-gold"><?= formatPrix($chambre['prix_nuit']) ?></td>
                                    <td>
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 rounded-full text-sm">
                                            <i class="fas fa-user text-gold"></i> <?= $chambre['capacite'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-statut <?= $chambre['statut'] ?>">
                                            <?= ucfirst($chambre['statut']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex gap-2">
                                            <a href="modifier.php?id=<?= $chambre['id'] ?>" 
                                               class="btn btn-info btn-sm btn-square text-white"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="supprimer.php?id=<?= $chambre['id'] ?>" 
                                               class="btn btn-error btn-sm btn-square text-white confirm-delete"
                                               title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-12">
                                        <i class="fas fa-bed text-5xl mb-4 block text-gray-300"></i>
                                        <p class="text-lg font-serif text-navy">Aucune chambre trouvée</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- ============================================================
            PIED DE TABLEAU
            ============================================================ -->
            <?php if(count($chambres) > 0): ?>
            <div class="mt-6 flex flex-wrap justify-between items-center gap-4 text-sm text-gray-500">
                <div>
                    <i class="fas fa-info-circle text-gold mr-2"></i>
                    <span><?= count($chambres) ?> chambre(s) affichée(s)</span>
                </div>
                <div class="flex gap-4">
                    <span><span class="w-3 h-3 rounded-full bg-green-500 inline-block mr-1"></span> Disponibles: <?= $stats['disponibles'] ?? 0 ?></span>
                    <span><span class="w-3 h-3 rounded-full bg-red-500 inline-block mr-1"></span> Occupées: <?= $stats['occupees'] ?? 0 ?></span>
                    <span><span class="w-3 h-3 rounded-full bg-yellow-500 inline-block mr-1"></span> Maintenance: <?= $stats['maintenances'] ?? 0 ?></span>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>

    <script>
    document.querySelectorAll('.confirm-delete').forEach(el => {
        el.addEventListener('click', function(e) {
            if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cette chambre ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    </script>

</body>
</html>