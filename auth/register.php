<?php
// auth/register.php
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

$erreur = '';
$succes = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = nettoyer($_POST['nom']);
    $prenom = nettoyer($_POST['prenom']);
    $email = nettoyer($_POST['email']);
    $telephone = nettoyer($_POST['telephone']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];
    
    // Validation
    if(empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
        $erreur = 'Tous les champs obligatoires doivent être remplis';
    } elseif($mot_de_passe !== $confirmation) {
        $erreur = 'Les mots de passe ne correspondent pas';
    } elseif(strlen($mot_de_passe) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères';
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()) {
            $erreur = 'Cet email est déjà utilisé';
        } else {
            // Hash du mot de passe
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            
            // Insertion
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, telephone, mot_de_passe) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $telephone, $hash]);
            
            $succes = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_visiteur.php'; ?>

    <div class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="card w-full max-w-lg bg-white shadow-2xl rounded-2xl">
            <div class="card-body p-8">
                <div class="text-center mb-6">
                    <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-24 mx-auto mb-4">
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">Inscription</h1>
                    <p class="text-gray-600">Créez votre compte Hotel Paradise</p>
                </div>

                <?php if($erreur): ?>
                <div class="alert alert-error shadow-lg">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= $erreur ?></span>
                </div>
                <?php endif; ?>

                <?php if($succes): ?>
                <div class="alert alert-success shadow-lg">
                    <i class="fas fa-check-circle"></i>
                    <span><?= $succes ?></span>
                </div>
                <div class="text-center mt-4">
                    <a href="login.php" class="btn btn-gold text-white">
                        <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                    </a>
                </div>
                <?php else: ?>

                <form method="POST" action="">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-user text-[#C9A84C] mr-2"></i> Nom
                            </label>
                            <input type="text" name="nom" class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-user text-[#C9A84C] mr-2"></i> Prénom
                            </label>
                            <input type="text" name="prenom" class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                    </div>
                    
                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-envelope text-[#C9A84C] mr-2"></i> Email
                        </label>
                        <input type="email" name="email" class="input input-bordered focus:border-[#C9A84C]" required>
                    </div>
                    
                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-phone text-[#C9A84C] mr-2"></i> Téléphone
                        </label>
                        <input type="tel" name="telephone" class="input input-bordered focus:border-[#C9A84C]">
                    </div>
                    
                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-lock text-[#C9A84C] mr-2"></i> Mot de passe
                        </label>
                        <div class="relative">
                            <input type="password" name="mot_de_passe" id="mot_de_passe" class="input input-bordered w-full focus:border-[#C9A84C]" required>
                            <button type="button" class="absolute right-3 top-3 text-gray-500 hover:text-[#C9A84C] toggle-password">
                                <i class="fas fa-eye"></i>
                                <i class="fas fa-eye-slash hidden"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <div id="password-strength" class="password-strength"></div>
                            <p id="password-strength-text" class="text-sm mt-1"></p>
                        </div>
                    </div>
                    
                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-check-circle text-[#C9A84C] mr-2"></i> Confirmer le mot de passe
                        </label>
                        <input type="password" name="confirmation" class="input input-bordered focus:border-[#C9A84C]" required>
                    </div>
                    
                    <button type="submit" class="btn btn-gold w-full text-white font-semibold text-lg mt-6">
                        <i class="fas fa-user-plus mr-2"></i> S'inscrire
                    </button>
                </form>

                <p class="text-center mt-6 text-sm text-gray-600">
                    Déjà un compte ? 
                    <a href="login.php" class="text-[#C9A84C] hover:underline font-semibold">
                        <i class="fas fa-sign-in-alt mr-1"></i> Connectez-vous
                    </a>
                </p>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>