<?php
// client/recherche.php
// Page de recherche pour les clients
require_once '../includes/connexion.php';
require_once '../includes/fonctions.php';
verifierClient();

$user_id = $_SESSION['utilisateur_id'];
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
    <link rel="stylesheet" href="/HotelReservation/css/style.css">
    <style>
        .search-container {
            background: linear-gradient(135deg, #0A0F2C, #1a1f4a);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid rgba(201, 168, 76, 0.2);
        }
        .result-card {
            transition: all 0.3s ease;
        }
        .result-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        .badge-available {
            background: #10B981;
            color: white;
        }
        .badge-occupied {
            background: #EF4444;
            color: white;
        }
        .badge-maintenance {
            background: #F59E0B;
            color: white;
        }
    </style>
</head>
<body class="bg-[#F5F0E8] font-sans">
    <?php include '../includes/menu_client.php'; ?>

    <div class="p-6 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <!-- En-tête -->
            <div class="flex items-center mb-8">
                <a href="dashboard.php" class="btn btn-ghost btn-sm mr-4">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-search text-[#C9A84C] mr-2"></i> Rechercher une chambre
                    </h1>
                    <p class="text-gray-600">Trouvez la chambre idéale pour votre séjour</p>
                </div>
            </div>

            <!-- Barre de recherche -->
            <div class="search-container">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text" 
                                   id="searchInput" 
                                   class="input input-bordered w-full pl-10 focus:border-[#C9A84C] bg-white/10 text-white placeholder-gray-400" 
                                   placeholder="Rechercher par numéro, type, description..."
                                   autocomplete="off">
                            <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                            <div id="loadingSpinner" class="hidden absolute right-3 top-2.5">
                                <div class="spinner w-6 h-6"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="flex flex-wrap gap-4 mt-4">
                    <div class="form-control">
                        <label class="label text-sm text-gray-400">Type de chambre</label>
                        <select id="filterType" class="select select-bordered select-sm focus:border-[#C9A84C] bg-white/10 text-white">
                            <option value="" class="text-black">Tous les types</option>
                            <option value="standard" class="text-black">Standard</option>
                            <option value="deluxe" class="text-black">Deluxe</option>
                            <option value="suite" class="text-black">Suite</option>
                            <option value="presidentielle" class="text-black">Présidentielle</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label text-sm text-gray-400">Prix max</label>
                        <select id="filterPrice" class="select select-bordered select-sm focus:border-[#C9A84C] bg-white/10 text-white">
                            <option value="" class="text-black">Tous les prix</option>
                            <option value="150" class="text-black">Moins de 150 €</option>
                            <option value="250" class="text-black">Moins de 250 €</option>
                            <option value="400" class="text-black">Moins de 400 €</option>
                            <option value="800" class="text-black">Moins de 800 €</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label text-sm text-gray-400">Capacité</label>
                        <select id="filterCapacity" class="select select-bordered select-sm focus:border-[#C9A84C] bg-white/10 text-white">
                            <option value="" class="text-black">Toutes</option>
                            <option value="1" class="text-black">1 personne</option>
                            <option value="2" class="text-black">2 personnes</option>
                            <option value="3" class="text-black">3 personnes</option>
                            <option value="4" class="text-black">4 personnes</option>
                        </select>
                    </div>
                    <div class="form-control flex items-end">
                        <button onclick="resetFilters()" class="btn btn-ghost btn-sm text-white hover:text-[#C9A84C]">
                            <i class="fas fa-undo"></i> Réinitialiser
                        </button>
                    </div>
                </div>
            </div>

            <!-- Résultats -->
            <div id="resultsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="col-span-full text-center text-gray-500 py-12">
                    <i class="fas fa-search text-4xl mb-4"></i>
                    <p>Saisissez un terme pour lancer la recherche</p>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const filterType = document.getElementById('filterType');
        const filterPrice = document.getElementById('filterPrice');
        const filterCapacity = document.getElementById('filterCapacity');
        const resultsContainer = document.getElementById('resultsContainer');
        const loadingSpinner = document.getElementById('loadingSpinner');
        let timer;

        function performSearch() {
            const term = searchInput.value.trim();
            const fType = filterType.value;
            const fPrice = filterPrice.value;
            const fCapacity = filterCapacity.value;

            // Si pas de terme et pas de filtres
            if (term.length < 2 && !fType && !fPrice && !fCapacity) {
                resultsContainer.innerHTML = `
                    <div class="col-span-full text-center text-gray-500 py-12">
                        <i class="fas fa-search text-4xl mb-4"></i>
                        <p>Saisissez au moins 2 caractères ou utilisez les filtres</p>
                    </div>
                `;
                return;
            }

            // Afficher le spinner
            loadingSpinner.classList.remove('hidden');

            // Construire l'URL
            let url = `recherche_ajax.php?term=${encodeURIComponent(term)}`;
            if (fType) url += `&f_type=${encodeURIComponent(fType)}`;
            if (fPrice) url += `&f_price=${encodeURIComponent(fPrice)}`;
            if (fCapacity) url += `&f_capacity=${encodeURIComponent(fCapacity)}`;

            // Requête AJAX
            fetch(url)
                .then(response => response.text())
                .then(data => {
                    resultsContainer.innerHTML = data;
                    loadingSpinner.classList.add('hidden');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    resultsContainer.innerHTML = `
                        <div class="col-span-full">
                            <div class="alert alert-error shadow-lg">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>Erreur lors de la recherche</span>
                            </div>
                        </div>
                    `;
                    loadingSpinner.classList.add('hidden');
                });
        }

        // Événements de recherche
        searchInput.addEventListener('input', function() {
            clearTimeout(timer);
            timer = setTimeout(performSearch, 300);
        });

        filterType.addEventListener('change', performSearch);
        filterPrice.addEventListener('change', performSearch);
        filterCapacity.addEventListener('change', performSearch);

        // Recherche avec Entrée
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(timer);
                performSearch();
            }
        });
    });

    function resetFilters() {
        document.getElementById('filterType').value = '';
        document.getElementById('filterPrice').value = '';
        document.getElementById('filterCapacity').value = '';
        document.getElementById('searchInput').value = '';
        document.getElementById('resultsContainer').innerHTML = `
            <div class="col-span-full text-center text-gray-500 py-12">
                <i class="fas fa-search text-4xl mb-4"></i>
                <p>Saisissez un terme pour lancer la recherche</p>
            </div>
        `;
    }
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>