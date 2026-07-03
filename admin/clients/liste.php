<?php
// admin/clients/liste.php
// Gestion des clients - Espace Administrateur
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

// Récupérer tous les clients
$clients = $pdo->query("
    SELECT * FROM utilisateurs 
    WHERE role = 'client' 
    ORDER BY date_inscription DESC
")->fetchAll();

// Statistiques des clients
$stats = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN statut = 'actif' THEN 1 ELSE 0 END) as actifs,
        SUM(CASE WHEN statut = 'inactif' THEN 1 ELSE 0 END) as inactifs,
        COUNT(DISTINCT DATE(date_inscription)) as jours_activite,
        COUNT(CASE WHEN date_inscription >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as nouveaux
    FROM utilisateurs
    WHERE role = 'client'
")->fetch();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des clients - Hotel Paradise</title>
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
            cursor: pointer;
        }
        .btn-excel:hover {
            background: linear-gradient(135deg, #15803D, #166534);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(22, 163, 74, 0.3);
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
        .photo-client {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #C9A84C;
        }
        .badge-statut {
            padding: 4px 14px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.02em;
            display: inline-block;
        }
        .badge-statut.actif {
            background: #D1FAE5;
            color: #065F46;
        }
        .badge-statut.inactif {
            background: #FEE2E2;
            color: #991B1B;
        }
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
                            <i class="fas fa-users text-gold"></i>
                            Gestion des clients
                        </h1>
                        <p class="text-gray-500 mt-1">
                            <i class="far fa-calendar-alt text-gold mr-2"></i>
                            <?= date('l d F Y') ?> — Liste de tous les clients
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="../dashboard.php" class="btn-gold btn-sm">
                            <i class="fas fa-chart-pie"></i> Dashboard
                        </a>
                        <a href="../export.php?type=clients" class="btn-excel btn-sm">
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
                            <div class="stat-label">Total clients</div>
                        </div>
                        <div class="stat-icon bg-navy/10 text-navy">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-green-600"><?= $stats['actifs'] ?? 0 ?></div>
                            <div class="stat-label">Actifs</div>
                        </div>
                        <div class="stat-icon bg-green-500/10 text-green-600">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-red-600"><?= $stats['inactifs'] ?? 0 ?></div>
                            <div class="stat-label">Inactifs</div>
                        </div>
                        <div class="stat-icon bg-red-500/10 text-red-600">
                            <i class="fas fa-times-circle"></i>
                        </div>
                    </div>
                </div>
                <div class="stat-card animate-fadeInUp animate-delay-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="stat-value text-turquoise"><?= $stats['nouveaux'] ?? 0 ?></div>
                            <div class="stat-label">Nouveaux (7j)</div>
                        </div>
                        <div class="stat-icon bg-turquoise/10 text-turquoise">
                            <i class="fas fa-star"></i>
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
                        <input type="text" name="search" placeholder="Nom, prénom, email..." 
                               class="input input-bordered input-sm w-48 focus:border-gold focus:ring-2 focus:ring-gold/20">
                    </div>
                    <div class="form-control">
                        <label class="label text-sm font-semibold text-navy">
                            <i class="fas fa-filter text-gold mr-2"></i> Statut
                        </label>
                        <select name="statut" class="select select-bordered select-sm focus:border-gold focus:ring-2 focus:ring-gold/20">
                            <option value="">Tous</option>
                            <option value="actif">Actif</option>
                            <option value="inactif">Inactif</option>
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
            TABLEAU DES CLIENTS
            ============================================================ -->
            <?php afficherMessageFlash(); ?>

            <div class="table-container glass-card rounded-2xl overflow-hidden animate-fadeInUp animate-delay-2">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Photo</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Inscription</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($clients) > 0): ?>
                                <?php foreach($clients as $client): ?>
                                <tr class="hover:bg-gold/5 transition-all">
                                    <td class="font-semibold text-navy"><?= $client['id'] ?></td>
                                    <td>
                                        <?php 
                                        $photo = !empty($client['photo']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $client['photo']);
                                        if($photo): ?>
                                        <img src="<?= $client['photo'] ?>" alt="Photo" class="photo-client">
                                        <?php else: ?>
                                        <div class="w-10 h-10 bg-gold/20 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-gold"></i>
                                        </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-medium text-navy"><?= htmlspecialchars($client['nom']) ?></td>
                                    <td><?= htmlspecialchars($client['prenom']) ?></td>
                                    <td class="text-sm"><?= htmlspecialchars($client['email']) ?></td>
                                    <td><?= htmlspecialchars($client['telephone']) ?></td>
                                    <td class="text-sm">
                                        <span class="block"><?= date('d/m/Y', strtotime($client['date_inscription'])) ?></span>
                                        <span class="text-xs text-gray-400"><?= date('H:i', strtotime($client['date_inscription'])) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge-statut <?= $client['statut'] ?>">
                                            <?= ucfirst($client['statut']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="flex gap-2">
                                            <a href="modifier.php?id=<?= $client['id'] ?>" 
                                               class="btn btn-info btn-sm btn-square text-white"
                                               title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="supprimer.php?id=<?= $client['id'] ?>" 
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
                                    <td colspan="9" class="text-center py-12">
                                        <i class="fas fa-users-slash text-5xl mb-4 block text-gray-300"></i>
                                        <p class="text-lg font-serif text-navy">Aucun client trouvé</p>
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
            <?php if(count($clients) > 0): ?>
            <div class="mt-6 flex flex-wrap justify-between items-center gap-4 text-sm text-gray-500">
                <div>
                    <i class="fas fa-info-circle text-gold mr-2"></i>
                    <span><?= count($clients) ?> client(s) affiché(s)</span>
                </div>
                <div class="flex gap-4">
                    <span><span class="w-3 h-3 rounded-full bg-green-500 inline-block mr-1"></span> Actifs: <?= $stats['actifs'] ?? 0 ?></span>
                    <span><span class="w-3 h-3 rounded-full bg-red-500 inline-block mr-1"></span> Inactifs: <?= $stats['inactifs'] ?? 0 ?></span>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>

    <script>
    document.querySelectorAll('.confirm-delete').forEach(el => {
        el.addEventListener('click', function(e) {
            if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });
    </script>

</body>
</html>