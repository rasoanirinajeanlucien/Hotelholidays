<!-- includes/menu_client.php -->
<nav class="navbar bg-[#0A0F2C] text-white fixed top-0 left-0 right-0 z-50 shadow-lg">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-[#0A0F2C] rounded-box w-52">
                <li><a href="/HotelReservation/client/dashboard.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="/HotelReservation/client/reservations/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-calendar-check"></i> Mes réservations</a></li>
                <li><a href="/HotelReservation/client/reservations/ajouter.php" class="hover:text-[#C9A84C]"><i class="fas fa-plus-circle"></i> Nouvelle réservation</a></li>
                <li><a href="/HotelReservation/client/profil/modifier.php" class="hover:text-[#C9A84C]"><i class="fas fa-user-cog"></i> Mon profil</a></li>
                <li><a href="/HotelReservation/auth/logout.php" class="hover:text-red-400"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </div>
        <a href="/HotelReservation/client/dashboard.php" class="flex items-center gap-2">
            <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-12 h-12 object-contain">
            <span class="text-xl font-serif text-[#C9A84C]">Hotel Paradise</span>
        </a>
    </div>
    
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1 gap-2">
            <li><a href="/HotelReservation/client/dashboard.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-pie mr-1"></i> Dashboard</a></li>
            <li><a href="/HotelReservation/client/reservations/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-calendar-check mr-1"></i> Mes réservations</a></li>
            <li><a href="/HotelReservation/client/reservations/ajouter.php" class="hover:text-[#C9A84C]"><i class="fas fa-plus-circle mr-1"></i> Réserver</a></li>
        </ul>
    </div>
    
    <div class="navbar-end gap-3">
        <!-- Photo de profil avec nom -->
        <div class="flex items-center gap-3">
            <?php
            // === Récupérer la photo de profil du client ===
            $photo_profil = '/images/default-avatar.png';
            $photo_existe = false;
            
            if (isset($_SESSION['utilisateur_id'])) {
                // Récupérer la photo depuis la session ou la base de données
                if (isset($_SESSION['photo']) && !empty($_SESSION['photo'])) {
                    $chemin_photo = $_SESSION['photo'];
                    // Vérifier si le fichier existe
                    if (file_exists($_SERVER['DOCUMENT_ROOT'] . $chemin_photo)) {
                        $photo_profil = $chemin_photo;
                        $photo_existe = true;
                    }
                }
                
                // Si pas en session, chercher dans la BDD
                if (!$photo_existe && isset($_SESSION['utilisateur_id'])) {
                    require_once __DIR__ . '/connexion.php';
                    $stmt = $pdo->prepare("SELECT photo FROM utilisateurs WHERE id = ?");
                    $stmt->execute([$_SESSION['utilisateur_id']]);
                    $user_data = $stmt->fetch();
                    
                    if ($user_data && !empty($user_data['photo'])) {
                        // Vérifier plusieurs chemins possibles
                        $chemins_a_tester = [
                            $_SERVER['DOCUMENT_ROOT'] . $user_data['photo'],
                            $_SERVER['DOCUMENT_ROOT'] . '/HotelReservation' . $user_data['photo'],
                            $_SERVER['DOCUMENT_ROOT'] . '/uploads/clients/' . basename($user_data['photo'])
                        ];
                        
                        foreach ($chemins_a_tester as $chemin_test) {
                            if (file_exists($chemin_test)) {
                                $photo_profil = $user_data['photo'];
                                $photo_existe = true;
                                // Mettre en session pour éviter de recharger
                                $_SESSION['photo'] = $photo_profil;
                                break;
                            }
                        }
                        
                        // Si le chemin commence par /uploads/clients/ mais que l'image est dans /HotelReservation/uploads/clients/
                        if (!$photo_existe && strpos($user_data['photo'], '/uploads/clients/') === 0) {
                            $nom_fichier = basename($user_data['photo']);
                            $chemin_alternatif = '/HotelReservation/uploads/clients/' . $nom_fichier;
                            if (file_exists($_SERVER['DOCUMENT_ROOT'] . $chemin_alternatif)) {
                                $photo_profil = $chemin_alternatif;
                                $photo_existe = true;
                                $_SESSION['photo'] = $photo_profil;
                            }
                        }
                    }
                }
            }
            ?>
            
            <!-- Avatar ou photo -->
            <?php if($photo_existe): ?>
            <div class="avatar online">
                <div class="w-10 h-10 rounded-full ring-2 ring-[#C9A84C] ring-offset-2 ring-offset-[#0A0F2C]">
                    <img src="<?= $photo_profil ?>" 
                         alt="Photo de profil" 
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.src='/images/default-avatar.png'">
                </div>
            </div>
            <?php else: ?>
            <div class="avatar online">
                <div class="w-10 h-10 rounded-full bg-[#C9A84C]/20 flex items-center justify-center ring-2 ring-[#C9A84C] ring-offset-2 ring-offset-[#0A0F2C]">
                    <i class="fas fa-user text-[#C9A84C] text-lg"></i>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Nom du client -->
            <span class="text-sm hidden sm:inline font-medium text-white">
                <?= htmlspecialchars($_SESSION['prenom'] ?? 'Client') ?>
            </span>
        </div>
        
        <!-- Menu déroulant du profil -->
        <div class="dropdown dropdown-end">
            <label tabindex="0" class="btn btn-ghost btn-sm btn-circle">
                <i class="fas fa-chevron-down text-[#C9A84C]"></i>
            </label>
            <ul tabindex="0" class="dropdown-content z-[1] menu p-2 shadow bg-[#0A0F2C] rounded-box w-52 border border-[#C9A84C]/20">
                <li class="menu-title text-[#C9A84C]">
                    <span><?= htmlspecialchars($_SESSION['prenom'] ?? 'Client') ?> <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></span>
                </li>
                <li><a href="/HotelReservation/client/profil/modifier.php" class="hover:text-[#C9A84C]">
                    <i class="fas fa-user-cog mr-2"></i> Mon profil
                </a></li>
                <li><a href="/HotelReservation/client/reservations/liste.php" class="hover:text-[#C9A84C]">
                    <i class="fas fa-calendar-check mr-2"></i> Mes réservations
                </a></li>
                <li><div class="divider my-1"></div></li>
                <li><a href="/HotelReservation/auth/logout.php" class="hover:text-red-400">
                    <i class="fas fa-sign-out-alt mr-2"></i> Déconnexion
                </a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Espace pour le menu fixe -->
<div class="h-16"></div>