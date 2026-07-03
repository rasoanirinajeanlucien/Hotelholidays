<?php
// admin/clients/liste.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

// Récupérer tous les clients
$clients = $pdo->query("SELECT * FROM utilisateurs WHERE role = 'client' ORDER BY date_inscription DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des clients - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_admin.php'; ?>

    <div class="p-6 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-users text-[#C9A84C] mr-2"></i> Gestion des clients
                    </h1>
                    <p class="text-gray-600">Liste de tous les clients inscrits</p>
                </div>
                <a href="ajouter.php" class="btn btn-gold text-white mt-4 md:mt-0">
                    <i class="fas fa-user-plus mr-2"></i> Ajouter un client
                </a>
            </div>

            <?php afficherMessageFlash(); ?>

            <div class="card bg-white shadow-xl rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead class="bg-[#0A0F2C] text-white">
                            <tr>
                                <th>#</th>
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
                            <?php foreach($clients as $client): ?>
                            <tr>
                                <td><?= $client['id'] ?></td>
                                <td><?= htmlspecialchars($client['nom']) ?></td>
                                <td><?= htmlspecialchars($client['prenom']) ?></td>
                                <td><?= htmlspecialchars($client['email']) ?></td>
                                <td><?= htmlspecialchars($client['telephone']) ?></td>
                                <td><?= date('d/m/Y', strtotime($client['date_inscription'])) ?></td>
                                <td>
                                    <span class="badge <?= $client['statut'] === 'actif' ? 'badge-success' : 'badge-error' ?>">
                                        <?= ucfirst($client['statut']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="modifier.php?id=<?= $client['id'] ?>" 
                                           class="btn btn-info btn-sm text-white">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="supprimer.php?id=<?= $client['id'] ?>" 
                                           class="btn btn-error btn-sm text-white confirm-delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>