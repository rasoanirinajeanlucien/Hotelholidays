<!-- includes/menu_visiteur.php -->
<nav class="navbar bg-[#0A0F2C] text-white fixed top-0 left-0 right-0 z-50 shadow-lg">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-[#0A0F2C] rounded-box w-52">
                <li><a href="/HotelReservation/public/index.php" class="hover:text-[#C9A84C]"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="/HotelReservation/public/chambres.php" class="hover:text-[#C9A84C]"><i class="fas fa-bed"></i> Chambres</a></li>
                <li><a href="/HotelReservation/public/contact.php" class="hover:text-[#C9A84C]"><i class="fas fa-envelope"></i> Contact</a></li>
                <li><a href="/HotelReservation/auth/login.php" class="hover:text-[#C9A84C]"><i class="fas fa-sign-in-alt"></i> Connexion</a></li>
            </ul>
        </div>
        <a href="/HotelReservation/public/index.php" class="flex items-center gap-2">
            <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-12 h-12 object-contain">
            <span class="text-xl font-serif text-[#C9A84C]">Hotel Paradise</span>
        </a>
    </div>
    
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1 gap-2">
            <li><a href="/HotelReservation/public/index.php" class="hover:text-[#C9A84C]"><i class="fas fa-home mr-1"></i> Accueil</a></li>
            <li><a href="/HotelReservation/public/chambres.php" class="hover:text-[#C9A84C]"><i class="fas fa-bed mr-1"></i> Chambres</a></li>
            <li><a href="/HotelReservation/public/contact.php" class="hover:text-[#C9A84C]"><i class="fas fa-envelope mr-1"></i> Contact</a></li>
        </ul>
    </div>
    
    <div class="navbar-end">
        <a href="/HotelReservation/auth/login.php" class="btn btn-gold btn-sm">
            <i class="fas fa-sign-in-alt mr-2"></i> Connexion
        </a>
        <a href="/HotelReservation/auth/register.php" class="btn btn-outline-gold btn-sm ml-2">
            <i class="fas fa-user-plus mr-2"></i> Inscription
        </a>
    </div>
</nav>

<!-- Espace pour le menu fixe -->
<div class="h-16"></div>