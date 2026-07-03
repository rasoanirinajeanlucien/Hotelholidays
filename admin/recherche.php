<?php
// admin/recherche.php
// Page de recherche pour l'administrateur
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierAdmin();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche - Hotel Paradise</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.10/dist/full.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background: #F5F0E8; font-family: 'Inter', sans-serif; }
        .glass-card { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.3); box-shadow: 0 8px 32px rgba(10,15,44,0.08); }
        .btn-gold { background: linear-gradient(135deg, #C9A84C, #b8943a); color: white !important; border: none; }
        .btn-gold:hover { background: linear-gradient(135deg, #b8943a, #a07d2e); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(201,168,76,0.3); }
        .result-card { transition: all 0.3s ease; }
        .result-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <?php include '../includes/menu_admin.php'; ?>

    <div class="p-4 md:p-8 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            <div class="glass-card rounded-2xl p-6 md:p-8 mb-8">
                <h1 class="font-serif text-3xl text-[#0A0F2C] flex items-center gap-3">
                    <i class="fas fa-search text-[#C9A84C]"></i>
                    Recherche instantanée
                </h1>
                <p class="text-gray-500 mt-1">Recherchez dans les réservations, clients ou chambres</p>
            </div>

            <!-- Barre de recherche -->
            <div class="glass-card rounded-2xl p-6 mb-6">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" id="searchInput" 
                                   class="input input-bordered w-full pl-10 focus:border-[#C9A84C]" 
                                   placeholder="Rechercher par nom, email, chambre, ID..."
                                   autocomplete="off">
                            <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                            <div id="loadingSpinner" class="hidden absolute right-3 top-2.5">
                                <span class="loading loading-spinner loading-sm"></span>
                            </div>
                        </div>
                    </div>
                    <select id="searchType" class="select select-bordered w-full md:w-48 focus:border-[#C9A84C]">
                        <option value="reservations">Réservations</option>
                        <option value="clients">Clients</option>
                        <option value="chambres">Chambres</option>
                    </select>
                </div>
            </div>

            <!-- Résultats -->
            <div id="resultsContainer" class="glass-card rounded-2xl p-6 min-h-[200px]">
                <div class="text-center text-gray-500 py-12">
                    <i class="fas fa-search text-4xl mb-4"></i>
                    <p>Saisissez un terme pour lancer la recherche</p>
                </div>
            </div>

        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchType = document.getElementById('searchType');
        const resultsContainer = document.getElementById('resultsContainer');
        const loadingSpinner = document.getElementById('loadingSpinner');
        let timer;

        function performSearch() {
            const term = searchInput.value.trim();
            const type = searchType.value;

            if (term.length < 2) {
                resultsContainer.innerHTML = `
                    <div class="text-center text-gray-500 py-12">
                        <i class="fas fa-search text-4xl mb-4"></i>
                        <p>Veuillez saisir au moins 2 caractères</p>
                    </div>
                `;
                return;
            }

            loadingSpinner.classList.remove('hidden');

            fetch(`recherche_ajax.php?term=${encodeURIComponent(term)}&type=${type}`)
                .then(response => response.text())
                .then(data => {
                    resultsContainer.innerHTML = data;
                    loadingSpinner.classList.add('hidden');
                })
                .catch(error => {
                    resultsContainer.innerHTML = `
                        <div class="alert alert-error shadow-lg">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>Erreur lors de la recherche</span>
                        </div>
                    `;
                    loadingSpinner.classList.add('hidden');
                });
        }

        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(performSearch, 300);
        });

        searchType.addEventListener('change', function() {
            if (searchInput.value.trim().length >= 2) {
                performSearch();
            }
        });

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(timer);
                performSearch();
            }
        });
    });
    </script>

</body>
</html>