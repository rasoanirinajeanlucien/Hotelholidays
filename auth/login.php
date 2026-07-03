<?php
// auth/login.php
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

$erreur = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = nettoyer($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];
    
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND statut = 'actif'");
    $stmt->execute([$email]);
    $utilisateur = $stmt->fetch();
    
    if($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
        $_SESSION['utilisateur_id'] = $utilisateur['id'];
        $_SESSION['nom'] = $utilisateur['nom'];
        $_SESSION['prenom'] = $utilisateur['prenom'];
        $_SESSION['role'] = $utilisateur['role'];
        $_SESSION['email'] = $utilisateur['email'];
        
        if($utilisateur['role'] === 'admin') {
            header('Location: /HotelReservation/admin/dashboard.php');
        } else {
            header('Location: /HotelReservation/client/dashboard.php');
        }
        exit();
    } else {
        $erreur = 'Email ou mot de passe incorrect';
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_visiteur.php'; ?>

    <div class="min-h-screen flex items-center justify-center px-4 py-20">
        <div class="card w-full max-w-md bg-white shadow-2xl rounded-2xl">
            <div class="card-body p-8">
                <div class="text-center mb-6">
                    <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-24 mx-auto mb-4">
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">Connexion</h1>
                    <p class="text-gray-600">Bienvenue à Hotel Paradise</p>
                </div>

                <?php if($erreur): ?>
                <div class="alert alert-error shadow-lg">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= $erreur ?></span>
                </div>
                <?php endif; ?>

                <?php afficherMessageFlash(); ?>

                <form method="POST" action="">
                    <div class="form-control mb-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-envelope text-[#C9A84C] mr-2"></i> Email
                        </label>
                        <input type="email" name="email" class="input input-bordered focus:border-[#C9A84C] focus:outline-none" required>
                    </div>
                    
                    <div class="form-control mb-6">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-lock text-[#C9A84C] mr-2"></i> Mot de passe
                        </label>
                        <div class="relative">
                            <input type="password" name="mot_de_passe" class="input input-bordered w-full focus:border-[#C9A84C]" required>
                            <button type="button" class="absolute right-3 top-3 text-gray-500 hover:text-[#C9A84C] toggle-password">
                                <i class="fas fa-eye"></i>
                                <i class="fas fa-eye-slash hidden"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-gold w-full text-white font-semibold text-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                    </button>
                </form>

                <div class="divider text-gray-400">OU</div>
                
                <div class="flex flex-col gap-3">
                    <a href="/HotelReservation/client/dashboard.php" class="btn btn-outline btn-sm border-[#1B8FA8] text-[#1B8FA8] hover:bg-[#1B8FA8] hover:text-white">
                        <i class="fas fa-user mr-2"></i> Accès client (démo)
                    </a>
                    <a href="/HotelReservation/admin/dashboard.php" class="btn btn-outline btn-sm border-[#C9A84C] text-[#C9A84C] hover:bg-[#C9A84C] hover:text-white">
                        <i class="fas fa-user-shield mr-2"></i> Accès admin (démo)
                    </a>
                </div>

                <p class="text-center mt-6 text-sm text-gray-600">
                    Pas encore de compte ? 
                    <a href="register.php" class="text-[#C9A84C] hover:underline font-semibold">
                        <i class="fas fa-user-plus mr-1"></i> Inscrivez-vous
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>