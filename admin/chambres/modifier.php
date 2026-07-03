<?php
// admin/chambres/modifier.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierAdmin();

$id = (int)($_GET['id'] ?? 0);
$erreur = '';
$succes = '';

// Récupérer la chambre
$stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
$stmt->execute([$id]);
$chambre = $stmt->fetch();

if(!$chambre) {
    header('Location: liste.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero = nettoyer($_POST['numero']);
    $type = $_POST['type'];
    $prix_nuit = (float)$_POST['prix_nuit'];
    $capacite = (int)$_POST['capacite'];
    $description = nettoyer($_POST['description']);
    $statut = $_POST['statut'];
    $image = nettoyer($_POST['image'] ?? '');
    
    // Vérifier si le numéro existe déjà (sauf pour cette chambre)
    $stmt = $pdo->prepare("SELECT id FROM chambres WHERE numero = ? AND id != ?");
    $stmt->execute([$numero, $id]);
    if($stmt->fetch()) {
        $erreur = 'Ce numéro de chambre existe déjà';
    } else {
        $stmt = $pdo->prepare("
            UPDATE chambres 
            SET numero = ?, type = ?, prix_nuit = ?, capacite = ?, description = ?, statut = ?, image = ?
            WHERE id = ?
        ");
        $stmt->execute([$numero, $type, $prix_nuit, $capacite, $description, $statut, $image, $id]);
        $succes = 'Chambre modifiée avec succès !';
        
        // Recharger les données
        $stmt = $pdo->prepare("SELECT * FROM chambres WHERE id = ?");
        $stmt->execute([$id]);
        $chambre = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la chambre - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_admin.php'; ?>

    <div class="p-6 min-h-screen">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center mb-8">
                <a href="liste.php" class="btn btn-ghost btn-sm mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-edit text-[#C9A84C] mr-2"></i> Modifier la chambre
                    </h1>
                    <p class="text-gray-600">Chambre <?= $chambre['numero'] ?></p>
                </div>
            </div>

            <?php if($succes): ?>
            <div class="alert alert-success shadow-lg mb-6">
                <i class="fas fa-check-circle"></i>
                <span><?= $succes ?></span>
            </div>
            <?php endif; ?>

            <?php if($erreur): ?>
            <div class="alert alert-error shadow-lg mb-6">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $erreur ?></span>
            </div>
            <?php endif; ?>

            <div class="card bg-white shadow-xl rounded-2xl p-8">
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-hashtag text-[#C9A84C] mr-2"></i> Numéro de chambre
                            </label>
                            <input type="text" name="numero" value="<?= htmlspecialchars($chambre['numero']) ?>" 
                                   class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-tag text-[#C9A84C] mr-2"></i> Type
                            </label>
                            <select name="type" class="select select-bordered focus:border-[#C9A84C]" required>
                                <option value="standard" <?= $chambre['type'] === 'standard' ? 'selected' : '' ?>>Standard</option>
                                <option value="deluxe" <?= $chambre['type'] === 'deluxe' ? 'selected' : '' ?>>Deluxe</option>
                                <option value="suite" <?= $chambre['type'] === 'suite' ? 'selected' : '' ?>>Suite</option>
                                <option value="presidentielle" <?= $chambre['type'] === 'presidentielle' ? 'selected' : '' ?>>Présidentielle</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-euro-sign text-[#C9A84C] mr-2"></i> Prix par nuit
                            </label>
                            <input type="number" name="prix_nuit" step="0.01" min="0" 
                                   value="<?= $chambre['prix_nuit'] ?>" 
                                   class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-users text-[#C9A84C] mr-2"></i> Capacité
                            </label>
                            <input type="number" name="capacite" min="1" max="10" 
                                   value="<?= $chambre['capacite'] ?>" 
                                   class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                    </div>

                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-align-left text-[#C9A84C] mr-2"></i> Description
                        </label>
                        <textarea name="description" rows="3" class="textarea textarea-bordered focus:border-[#C9A84C]"><?= htmlspecialchars($chambre['description']) ?></textarea>
                    </div>

                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-image text-[#C9A84C] mr-2"></i> Image (URL)
                        </label>
                        <input type="text" name="image" value="<?= htmlspecialchars($chambre['image']) ?>" 
                               class="input input-bordered focus:border-[#C9A84C]" placeholder="/images/chambres/chambre.jpg">
                    </div>

                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-circle text-[#C9A84C] mr-2"></i> Statut
                        </label>
                        <select name="statut" class="select select-bordered focus:border-[#C9A84C]">
                            <option value="disponible" <?= $chambre['statut'] === 'disponible' ? 'selected' : '' ?>>Disponible</option>
                            <option value="occupee" <?= $chambre['statut'] === 'occupee' ? 'selected' : '' ?>>Occupée</option>
                            <option value="maintenance" <?= $chambre['statut'] === 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-gold text-white w-full mt-6">
                        <i class="fas fa-save mr-2"></i> Mettre à jour
                    </button>
                </form>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>