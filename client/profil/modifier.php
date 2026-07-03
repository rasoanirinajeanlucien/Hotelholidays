<?php
// client/profil/modifier.php - VERSION CORRIGÉE
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierClient();

$user_id = $_SESSION['utilisateur_id'];
$erreur = '';
$succes = '';

// Récupérer les données actuelles
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les valeurs avec vérification
    $nom = isset($_POST['nom']) ? nettoyer($_POST['nom']) : $user['nom'];
    $prenom = isset($_POST['prenom']) ? nettoyer($_POST['prenom']) : $user['prenom'];
    $telephone = isset($_POST['telephone']) ? nettoyer($_POST['telephone']) : $user['telephone'];
    $adresse = isset($_POST['adresse']) ? nettoyer($_POST['adresse']) : $user['adresse'];
    $email = isset($_POST['email']) ? nettoyer($_POST['email']) : $user['email'];
    
    // Vérifier l'email
    if ($email !== $user['email']) {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            $erreur = 'Cet email est déjà utilisé';
        }
    }
    
    if (empty($erreur)) {
        // Mettre à jour les informations
        $stmt = $pdo->prepare("
            UPDATE utilisateurs 
            SET nom = ?, prenom = ?, email = ?, telephone = ?, adresse = ? 
            WHERE id = ?
        ");
        $stmt->execute([$nom, $prenom, $email, $telephone, $adresse, $user_id]);
        
        // Traiter la photo
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            // Supprimer l'ancienne photo
            if (!empty($user['photo']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $user['photo'])) {
                unlink($_SERVER['DOCUMENT_ROOT'] . $user['photo']);
            }
            
            // Uploader la nouvelle
            $result = uploadPhotoClient($_FILES['photo'], $user_id);
            if ($result['success']) {
                $stmt = $pdo->prepare("UPDATE utilisateurs SET photo = ? WHERE id = ?");
                $stmt->execute([$result['filename'], $user_id]);
                $_SESSION['photo'] = $result['filename'];
                $succes = 'Profil et photo mis à jour avec succès !';
            } else {
                $erreur = $result['message'];
            }
        }
        
        if (empty($erreur) && empty($succes)) {
            $succes = 'Profil mis à jour avec succès !';
        }
        
        // Mettre à jour la session
        $_SESSION['nom'] = $nom;
        $_SESSION['prenom'] = $prenom;
        $_SESSION['email'] = $email;
        
        // Recharger les données
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../../includes/menu_client.php'; ?>

    <div class="p-6 min-h-screen">
        <div class="max-w-4xl mx-auto">
            <div class="flex items-center mb-8">
                <a href="/HotelReservation/client/dashboard.php" class="btn btn-ghost btn-sm mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-user-cog text-[#C9A84C] mr-2"></i> Mon profil
                    </h1>
                    <p class="text-gray-600">Gérez vos informations personnelles</p>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Photo de profil -->
                <div class="lg:col-span-1">
                    <div class="card bg-white shadow-xl rounded-2xl p-6 text-center">
                        <div class="relative w-32 h-32 mx-auto mb-4">
                            <?php 
                            // === VÉRIFICATION DE LA PHOTO ===
                            $photo_existe = false;
                            $photo_url = '/images/default-avatar.png';
                            
                            if (!empty($user['photo'])) {
                                // Vérifier plusieurs chemins possibles
                                $chemins_a_tester = [
                                    $_SERVER['DOCUMENT_ROOT'] . $user['photo'],
                                    $_SERVER['DOCUMENT_ROOT'] . '/HotelReservation' . $user['photo'],
                                    $_SERVER['DOCUMENT_ROOT'] . '/uploads/clients/' . basename($user['photo'])
                                ];
                                
                                foreach ($chemins_a_tester as $chemin_test) {
                                    if (file_exists($chemin_test)) {
                                        $photo_existe = true;
                                        $photo_url = $user['photo'];
                                        break;
                                    }
                                }
                                
                                // Si le chemin commence par /uploads/clients/ mais que l'image est dans /HotelReservation/uploads/clients/
                                if (!$photo_existe && strpos($user['photo'], '/uploads/clients/') === 0) {
                                    $nom_fichier = basename($user['photo']);
                                    $chemin_alternatif = '/HotelReservation/uploads/clients/' . $nom_fichier;
                                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $chemin_alternatif)) {
                                        $photo_existe = true;
                                        $photo_url = $chemin_alternatif;
                                    }
                                }
                            }
                            ?>
                            
                            <?php if($photo_existe): ?>
                            <img src="<?= $photo_url ?>" 
                                 alt="Photo de profil" 
                                 class="w-32 h-32 rounded-full object-cover border-4 border-[#C9A84C]">
                            <?php else: ?>
                            <div class="w-32 h-32 bg-[#C9A84C]/20 rounded-full flex items-center justify-center border-4 border-[#C9A84C]">
                                <i class="fas fa-user text-5xl text-[#C9A84C]"></i>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Bouton d'upload -->
                            <form method="POST" enctype="multipart/form-data" action="" id="photoForm">
                                <label for="photo_upload" class="absolute bottom-0 right-0 btn btn-gold btn-sm btn-circle text-white cursor-pointer">
                                    <i class="fas fa-camera"></i>
                                </label>
                                <input type="file" name="photo" id="photo_upload" accept="image/*" class="hidden" 
                                       onchange="document.getElementById('photoForm').submit();">
                            </form>
                        </div>
                        
                        <h3 class="text-xl font-bold text-[#0A0F2C]">
                            <?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?>
                        </h3>
                        <p class="text-gray-500"><?= htmlspecialchars($user['email']) ?></p>
                        <div class="mt-4">
                            <span class="badge badge-gold">Client</span>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500">
                                <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i>
                                Membre depuis le <?= date('d/m/Y', strtotime($user['date_inscription'])) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Formulaire -->
                <div class="lg:col-span-2">
                    <div class="card bg-white shadow-xl rounded-2xl p-8">
                        <form method="POST" action="" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-control">
                                    <label class="label font-semibold text-[#0A0F2C]">
                                        <i class="fas fa-user text-[#C9A84C] mr-2"></i> Nom
                                    </label>
                                    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" 
                                           class="input input-bordered focus:border-[#C9A84C]" required>
                                </div>
                                <div class="form-control">
                                    <label class="label font-semibold text-[#0A0F2C]">
                                        <i class="fas fa-user text-[#C9A84C] mr-2"></i> Prénom
                                    </label>
                                    <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" 
                                           class="input input-bordered focus:border-[#C9A84C]" required>
                                </div>
                            </div>

                            <div class="form-control mt-4">
                                <label class="label font-semibold text-[#0A0F2C]">
                                    <i class="fas fa-envelope text-[#C9A84C] mr-2"></i> Email
                                </label>
                                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" 
                                       class="input input-bordered focus:border-[#C9A84C]" required>
                            </div>

                            <div class="form-control mt-4">
                                <label class="label font-semibold text-[#0A0F2C]">
                                    <i class="fas fa-phone text-[#C9A84C] mr-2"></i> Téléphone
                                </label>
                                <input type="tel" name="telephone" value="<?= htmlspecialchars($user['telephone']) ?>" 
                                       class="input input-bordered focus:border-[#C9A84C]">
                            </div>

                            <div class="form-control mt-4">
                                <label class="label font-semibold text-[#0A0F2C]">
                                    <i class="fas fa-address-book text-[#C9A84C] mr-2"></i> Adresse
                                </label>
                                <textarea name="adresse" rows="3" class="textarea textarea-bordered focus:border-[#C9A84C]"><?= htmlspecialchars($user['adresse']) ?></textarea>
                            </div>

                            <div class="flex gap-4 mt-6">
                                <button type="submit" class="btn btn-gold text-white flex-1">
                                    <i class="fas fa-save mr-2"></i> Mettre à jour
                                </button>
                                <button type="reset" class="btn btn-ghost flex-1">
                                    <i class="fas fa-undo mr-2"></i> Réinitialiser
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>