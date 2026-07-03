<?php
// public/contact.php
// Page de contact - Envoi réel via Gmail SMTP

require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

// Charger PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
require_once '../vendor/autoload.php';

$succes = '';
$erreur = '';
$nom = '';
$email = '';
$sujet = '';
$message = '';

// Pré-remplir si l'utilisateur est connecté
if (isset($_SESSION['utilisateur_id'])) {
    $user_id = $_SESSION['utilisateur_id'];
    $stmt = $pdo->prepare("SELECT nom, prenom, email FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    if ($user) {
        $nom = $user['prenom'] . ' ' . $user['nom'];
        $email = $user['email'];
    }
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = nettoyer($_POST['nom'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $sujet = nettoyer($_POST['sujet'] ?? '');
    $message = nettoyer($_POST['message'] ?? '');
    
    // Validation
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $erreur = 'Tous les champs sont obligatoires';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Veuillez saisir une adresse email valide';
    } else {
        $destinataire = 'rasoanirinajeanlucien@gmail.com';
        
        try {
            $mail = new PHPMailer(true);
            
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'rasoanirinajeanlucien@gmail.com';
            $mail->Password   = 'jeumqhkqfmnqshwt'; // Mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;
            $mail->Timeout    = 30;
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true
                ]
            ];
            
            $mail->setFrom($email, $nom);
            $mail->addAddress($destinataire, 'Hotel Paradise');
            $mail->addReplyTo($email, $nom);
            
            $mail->isHTML(false);
            $mail->Subject = '[Hotel Paradise] ' . $sujet;
            $mail->Body    = "Vous avez reçu un nouveau message depuis le site Hotel Paradise.\n\n"
                           . "--- Informations du contact ---\n"
                           . "Nom : " . $nom . "\n"
                           . "Email : " . $email . "\n"
                           . "Sujet : " . $sujet . "\n\n"
                           . "--- Message ---\n\n"
                           . $message . "\n\n"
                           . "---\n"
                           . "Répondre à : " . $email;
            
            $mail->send();
            $succes = '✅ Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.';
            
            if (!isset($_SESSION['utilisateur_id'])) {
                $nom = '';
                $email = '';
                $sujet = '';
                $message = '';
            }
            
        } catch (Exception $e) {
            $erreur = "❌ Erreur d'envoi : " . $mail->ErrorInfo;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php 
    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] === 'admin') {
            include '../includes/menu_admin.php';
        } else {
            include '../includes/menu_client.php';
        }
    } else {
        include '../includes/menu_visiteur.php';
    }
    ?>

    <div class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="text-4xl md:text-5xl font-serif text-[#0A0F2C] mb-2">Contactez-nous</h1>
                <div class="section-divider"></div>
                <p class="text-gray-600 mt-4">Nous sommes à votre écoute pour tout renseignement</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Informations de contact -->
                <div class="lg:col-span-1">
                    <div class="card bg-white shadow-xl rounded-2xl p-6">
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#C9A84C]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-[#C9A84C] text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#0A0F2C]">Adresse</h3>
                                    <p class="text-gray-600 text-sm">123 Avenue du Paradis<br>75001 Paris, France</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#1B8FA8]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-phone text-[#1B8FA8] text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#0A0F2C]">Téléphone</h3>
                                    <p class="text-gray-600 text-sm">+33 1 23 45 67 89</p>
                                    <p class="text-gray-500 text-xs">Du lundi au vendredi, 9h-18h</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#C9A84C]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-[#C9A84C] text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#0A0F2C]">Email</h3>
                                    <p class="text-gray-600 text-sm">rasoanirinajeanlucien@gmail.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-[#1B8FA8]/10 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-clock text-[#1B8FA8] text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#0A0F2C]">Horaires</h3>
                                    <p class="text-gray-600 text-sm">Accueil 24h/24, 7j/7</p>
                                </div>
                            </div>
                        </div>

                        <!-- ★★★ RÉSEAUX SOCIAUX ★★★ -->
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="font-semibold text-[#0A0F2C] mb-3 flex items-center gap-2">
                                <i class="fas fa-comment-dots text-[#C9A84C]"></i>
                                Contactez-nous sur Facebook
                            </p>
                            <div class="flex gap-3">
                                
                                <!-- Lien vers le profil -->
                                <a href="https://www.facebook.com/profile.php?id=61554160211606" 
                                   target="_blank" 
                                   class="w-10 h-10 bg-[#0A0F2C]/10 rounded-full flex items-center justify-center hover:bg-[#1877F2] hover:text-white transition-all duration-300"
                                   title="Voir notre profil Facebook">
                                    <i class="fab fa-facebook-f text-xl"></i>
                                </a>
                            </div>
                            <p class="text-xs text-gray-400 mt-2">
                                <i class="fas fa-info-circle text-[#C9A84C] mr-1"></i>
                                Cliquez sur l'icône 💬 pour nous envoyer un message directement sur Messenger.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Formulaire de contact -->
                <div class="lg:col-span-2">
                    <div class="card bg-white shadow-xl rounded-2xl p-8">
                        <h2 class="text-2xl font-serif text-[#0A0F2C] mb-6">
                            <i class="fas fa-paper-plane text-[#C9A84C] mr-2"></i> Envoyez-nous un message
                        </h2>
                        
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
                        
                        <form method="POST" action="">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-control">
                                    <label class="label font-semibold text-[#0A0F2C]">
                                        <i class="fas fa-user text-[#C9A84C] mr-2"></i> Nom complet
                                    </label>
                                    <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" 
                                           class="input input-bordered focus:border-[#C9A84C]" required>
                                </div>
                                <div class="form-control">
                                    <label class="label font-semibold text-[#0A0F2C]">
                                        <i class="fas fa-envelope text-[#C9A84C] mr-2"></i> Email
                                    </label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" 
                                           class="input input-bordered focus:border-[#C9A84C]" required>
                                </div>
                            </div>
                            
                            <div class="form-control mt-4">
                                <label class="label font-semibold text-[#0A0F2C]">
                                    <i class="fas fa-tag text-[#C9A84C] mr-2"></i> Sujet
                                </label>
                                <input type="text" name="sujet" value="<?= htmlspecialchars($sujet) ?>" 
                                       class="input input-bordered focus:border-[#C9A84C]" required>
                            </div>
                            
                            <div class="form-control mt-4">
                                <label class="label font-semibold text-[#0A0F2C]">
                                    <i class="fas fa-comment text-[#C9A84C] mr-2"></i> Message
                                </label>
                                <textarea name="message" rows="5" class="textarea textarea-bordered focus:border-[#C9A84C]" required><?= htmlspecialchars($message) ?></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-gold text-white w-full mt-6">
                                <i class="fas fa-paper-plane mr-2"></i> Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>