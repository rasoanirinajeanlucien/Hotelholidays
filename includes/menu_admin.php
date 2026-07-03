<!-- includes/menu_admin.php -->
<nav class="navbar bg-[#0A0F2C] text-white fixed top-0 left-0 right-0 z-50 shadow-lg">
    <div class="navbar-start">
        <div class="dropdown">
            <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-[#0A0F2C] rounded-box w-52">
                <li><a href="/HotelReservation/admin/dashboard.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="/HotelReservation/admin/chambres/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-bed"></i> Chambres</a></li>
                <li><a href="/HotelReservation/admin/clients/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-users"></i> Clients</a></li>
                <li><a href="/HotelReservation/admin/reservations/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-calendar-check"></i> Réservations</a></li>
                <li><a href="/HotelReservation/admin/statistiques.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-bar"></i> Statistiques</a></li>
                <!-- ★★★ LIEN RECHERCHE AJOUTÉ ★★★ -->
                <li><a href="/HotelReservation/admin/recherche.php" class="hover:text-[#C9A84C]"><i class="fas fa-search"></i> Recherche</a></li>
                <li><a href="/HotelReservation/auth/logout.php" class="hover:text-red-400"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
            </ul>
        </div>
        <a href="/HotelReservation/admin/dashboard.php" class="flex items-center gap-2">
            <img src="/HotelReservation/images/logo_hotel.png" alt="Hotel Paradise" class="w-12 h-12 object-contain">
            <span class="text-xl font-serif text-[#C9A84C]">Hotel Paradise</span>
        </a>
    </div>
    
    <div class="navbar-center hidden lg:flex">
        <ul class="menu menu-horizontal px-1 gap-2">
            <li><a href="/HotelReservation/admin/dashboard.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-pie mr-1"></i> Dashboard</a></li>
            <li><a href="/HotelReservation/admin/chambres/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-bed mr-1"></i> Chambres</a></li>
            <li><a href="/HotelReservation/admin/clients/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-users mr-1"></i> Clients</a></li>
            <li><a href="/HotelReservation/admin/reservations/liste.php" class="hover:text-[#C9A84C]"><i class="fas fa-calendar-check mr-1"></i> Réservations</a></li>
            <li><a href="/HotelReservation/admin/statistiques.php" class="hover:text-[#C9A84C]"><i class="fas fa-chart-bar mr-1"></i> Statistiques</a></li>
            <!-- ★★★ LIEN RECHERCHE AJOUTÉ ★★★ -->
            <li><a href="/HotelReservation/admin/recherche.php" class="hover:text-[#C9A84C]"><i class="fas fa-search mr-1"></i> Recherche</a></li>
        </ul>
    </div>
    
    <div class="navbar-end gap-2">
        <span class="text-sm hidden sm:inline">
            <i class="fas fa-user-shield text-[#C9A84C]"></i>
            Admin
        </span>
        <a href="/HotelReservation/auth/logout.php" class="btn btn-error btn-sm">
            <i class="fas fa-sign-out-alt"></i>
        </a>
    </div>
</nav>

<!-- Espace pour le menu fixe -->
<div class="h-16"></div>