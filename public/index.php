<?php
// public/index.php
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';

// Récupérer les chambres disponibles
$query = $pdo->query("SELECT * FROM chambres WHERE statut = 'disponible' ORDER BY id LIMIT 6");
$chambres = $query->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Paradise - Séjour de Luxe</title>
    <!-- TailwindCSS + DaisyUI -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
</head>
<body class="font-sans">
    <?php include '../includes/menu_visiteur.php'; ?>

    <!-- ===== HERO SECTION ===== -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden" 
             style="background: linear-gradient(135deg, #0A0F2C 0%, #1B8FA8 100%);">
        <div class="absolute inset-0 bg-[url('/HotelReservation/images/hero-bg.jpg')] bg-cover bg-center opacity-20"></div>
        <div class="hero-overlay-custom absolute inset-0"></div>
        
        <div class="relative z-10 text-center text-white px-4 max-w-6xl mx-auto">
            <div class="animate-float">
                <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-32 md:w-48 mx-auto mb-6">
            </div>
            
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-serif font-bold text-[#C9A84C] mb-4 animate-fadeInUp">
                Hotel Paradise
            </h1>
            <p class="text-xl md:text-2xl text-[#F5F0E8] mb-8 animate-fadeInUp" style="animation-delay: 0.2s;">
                Découvrez l'excellence du luxe et du confort
            </p>
            
            <!-- Barre de recherche -->
            <div class="glass p-6 rounded-2xl shadow-2xl max-w-4xl mx-auto animate-fadeInUp" style="animation-delay: 0.4s;">
                <form action="chambres.php" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="form-control">
                        <label class="label text-white font-semibold">
                            <i class="fas fa-calendar-alt mr-2 text-[#C9A84C]"></i> Arrivée
                        </label>
                        <input type="date" name="date_debut" class="input input-bordered bg-white/20 text-white border-white/30 focus:border-[#C9A84C]" required>
                    </div>
                    <div class="form-control">
                        <label class="label text-white font-semibold">
                            <i class="fas fa-calendar-alt mr-2 text-[#C9A84C]"></i> Départ
                        </label>
                        <input type="date" name="date_fin" class="input input-bordered bg-white/20 text-white border-white/30 focus:border-[#C9A84C]" required>
                    </div>
                    <div class="form-control">
                        <label class="label text-white font-semibold">
                            <i class="fas fa-users mr-2 text-[#C9A84C]"></i> Personnes
                        </label>
                        <input type="number" name="nb_personnes" min="1" max="4" value="2" class="input input-bordered bg-white/20 text-white border-white/30 focus:border-[#C9A84C]">
                    </div>
                    <div class="form-control self-end">
                        <button type="submit" class="btn btn-gold w-full text-white font-semibold">
                            <i class="fas fa-search mr-2"></i> Rechercher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ===== CHAMBRES SECTION ===== -->
    <section class="py-20 bg-[#F5F0E8]">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-serif text-[#0A0F2C] mb-2">Nos Chambres</h2>
                <div class="section-divider"></div>
                <p class="text-gray-600 mt-4">Des chambres d'exception pour un séjour inoubliable</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach($chambres as $chambre): ?>
                <div class="card bg-white shadow-xl card-hover rounded-2xl overflow-hidden">
                    <figure class="relative h-64">
                        <img src="<?= $chambre['image'] ?: '/HotelReservation/images/chambres/default.jpg' ?>" 
                             alt="Chambre <?= $chambre['numero'] ?>" 
                             class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4">
                            <span class="badge-gold text-sm">
                                <?= typeChambre($chambre['type']) ?>
                            </span>
                        </div>
                    </figure>
                    <div class="card-body">
                        <h3 class="card-title text-[#0A0F2C] text-xl">
                            Chambre <?= $chambre['numero'] ?>
                        </h3>
                        <p class="text-gray-600"><?= htmlspecialchars($chambre['description']) ?></p>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-2xl font-bold text-[#C9A84C]">
                                <?= formatPrix($chambre['prix_nuit']) ?>
                            </span>
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-user text-[#C9A84C]"></i> <?= $chambre['capacite'] ?> pers.
                            </span>
                        </div>
                        <div class="flex gap-2 mt-4">
                            <span class="badge <?= classeStatutChambre($chambre['statut']) ?>">
                                <?= ucfirst($chambre['statut']) ?>
                            </span>
                        </div>
                        <div class="card-actions justify-end mt-4">
                            <a href="/HotelReservation/auth/login.php" class="btn btn-gold text-white">
                                <i class="fas fa-calendar-plus mr-2"></i> Réserver
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-12">
                <a href="chambres.php" class="btn btn-outline-gold btn-wide">
                    <i class="fas fa-bed mr-2"></i> Voir toutes les chambres
                </a>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl md:text-5xl font-serif text-[#0A0F2C] mb-2">Nos Services</h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-20 h-20 bg-[#C9A84C]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-wifi text-3xl text-[#C9A84C]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-[#0A0F2C] mb-2">Wi-Fi Haut Débit</h3>
                    <p class="text-gray-600">Connexion internet ultra-rapide dans tout l'établissement</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-20 h-20 bg-[#1B8FA8]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-swimming-pool text-3xl text-[#1B8FA8]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-[#0A0F2C] mb-2">Piscine</h3>
                    <p class="text-gray-600">Piscine chauffée avec vue panoramique</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-20 h-20 bg-[#C9A84C]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-spa text-3xl text-[#C9A84C]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-[#0A0F2C] mb-2">Spa & Bien-être</h3>
                    <p class="text-gray-600">Soins et massages pour une détente absolue</p>
                </div>
                
                <div class="text-center p-6 rounded-2xl hover:shadow-xl transition-shadow">
                    <div class="w-20 h-20 bg-[#1B8FA8]/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-utensils text-3xl text-[#1B8FA8]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-[#0A0F2C] mb-2">Restaurant Gastronomique</h3>
                    <p class="text-gray-600">Cuisine raffinée aux saveurs du monde</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CONTACT CTA ===== -->
    <section class="py-20" style="background: linear-gradient(135deg, #0A0F2C 0%, #1B8FA8 100%);">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-4xl font-serif text-[#C9A84C] mb-4">Prêt à vivre une expérience unique ?</h2>
                <p class="text-[#F5F0E8] text-lg mb-8">Réservez votre séjour dès maintenant et profitez de nos offres exclusives</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/HotelReservation/auth/register.php" class="btn btn-gold text-white px-8 py-3 text-lg">
                        <i class="fas fa-user-plus mr-2"></i> Créer un compte
                    </a>
                    <a href="/HotelReservation/public/contact.php" class="btn btn-outline text-white border-white hover:bg-white/10 px-8 py-3 text-lg">
                        <i class="fas fa-envelope mr-2"></i> Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>
    
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>