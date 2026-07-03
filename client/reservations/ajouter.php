<?php
// client/reservations/ajouter.php
require_once '../../includes/connexion.php';
require_once '../../includes/fonctions.php';
verifierClient();

$user_id = $_SESSION['utilisateur_id'];
$erreur = '';
$succes = '';

// Récupérer les chambres disponibles
$chambres = $pdo->query("SELECT * FROM chambres WHERE statut = 'disponible' ORDER BY prix_nuit ASC")->fetchAll();

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chambre_id = (int)$_POST['chambre_id'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $nb_personnes = (int)$_POST['nb_personnes'];
    $observations = nettoyer($_POST['observations'] ?? '');
    
    // Vérifications
    $stmt = $pdo->prepare("SELECT prix_nuit, capacite FROM chambres WHERE id = ?");
    $stmt->execute([$chambre_id]);
    $chambre = $stmt->fetch();
    
    if(!$chambre) {
        $erreur = 'Chambre invalide';
    } elseif($nb_personnes > $chambre['capacite']) {
        $erreur = 'Nombre de personnes dépasse la capacité de la chambre';
    } else {
        $nuits = calculerNuits($date_debut, $date_fin);
        if($nuits <= 0) {
            $erreur = 'La date de fin doit être après la date de début';
        } else {
            $montant_total = $nuits * $chambre['prix_nuit'];
            
            // Vérifier si la chambre est disponible pour ces dates
            $stmt = $pdo->prepare("
                SELECT COUNT(*) FROM reservations 
                WHERE chambre_id = ? 
                AND statut IN ('confirmee', 'en_attente')
                AND ((date_debut <= ? AND date_fin >= ?) OR (date_debut <= ? AND date_fin >= ?))
            ");
            $stmt->execute([$chambre_id, $date_fin, $date_debut, $date_debut, $date_fin]);
            $conflit = $stmt->fetchColumn();
            
            if($conflit > 0) {
                $erreur = 'Cette chambre n\'est pas disponible pour ces dates';
            } else {
                // Créer la réservation
                $stmt = $pdo->prepare("
                    INSERT INTO reservations (utilisateur_id, chambre_id, date_debut, date_fin, nb_personnes, montant_total, observations)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$user_id, $chambre_id, $date_debut, $date_fin, $nb_personnes, $montant_total, $observations]);
                
                $succes = 'Votre réservation a été effectuée avec succès ! Elle est en attente de confirmation.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle réservation - Hotel Paradise</title>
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
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl font-serif text-[#0A0F2C]">
                        <i class="fas fa-plus-circle text-[#C9A84C] mr-2"></i> Nouvelle réservation
                    </h1>
                    <p class="text-gray-600">Réservez votre chambre en quelques clics</p>
                </div>
                <a href="liste.php" class="btn btn-ghost mt-4 md:mt-0">
                    <i class="fas fa-arrow-left mr-2"></i> Retour
                </a>
            </div>

            <?php if($succes): ?>
            <div class="alert alert-success shadow-lg mb-6">
                <i class="fas fa-check-circle"></i>
                <span><?= $succes ?></span>
            </div>
            <div class="text-center mt-4">
                <a href="liste.php" class="btn btn-gold text-white">
                    <i class="fas fa-calendar-check mr-2"></i> Voir mes réservations
                </a>
            </div>
            <?php else: ?>

            <?php if($erreur): ?>
            <div class="alert alert-error shadow-lg mb-6">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= $erreur ?></span>
            </div>
            <?php endif; ?>

            <div class="card bg-white shadow-xl rounded-2xl p-8">
                <form method="POST" action="">
                    <div class="form-control">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-bed text-[#C9A84C] mr-2"></i> Chambre
                        </label>
                        <select name="chambre_id" class="select select-bordered w-full focus:border-[#C9A84C]" required>
                            <option value="">Sélectionnez une chambre</option>
                            <?php foreach($chambres as $chambre): ?>
                            <option value="<?= $chambre['id'] ?>" data-prix="<?= $chambre['prix_nuit'] ?>">
                                Chambre <?= $chambre['numero'] ?> - <?= typeChambre($chambre['type']) ?> 
                                (<?= formatPrix($chambre['prix_nuit']) ?>/nuit)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i> Date d'arrivée
                            </label>
                            <input type="date" name="date_debut" id="date_debut" class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-calendar-alt text-[#C9A84C] mr-2"></i> Date de départ
                            </label>
                            <input type="date" name="date_fin" id="date_fin" class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-users text-[#C9A84C] mr-2"></i> Nombre de personnes
                            </label>
                            <input type="number" name="nb_personnes" min="1" max="4" value="2" class="input input-bordered focus:border-[#C9A84C]" required>
                        </div>
                        <div class="form-control">
                            <label class="label font-semibold text-[#0A0F2C]">
                                <i class="fas fa-euro-sign text-[#C9A84C] mr-2"></i> Total estimé
                            </label>
                            <div class="text-3xl font-bold text-[#C9A84C] p-2">
                                <span id="total_estime">0,00 €</span>
                            </div>
                            <input type="hidden" id="prix_nuit" value="0">
                            <p class="text-sm text-gray-500"><span id="nb_nuits">0</span> nuit(s)</p>
                        </div>
                    </div>

                    <div class="form-control mt-4">
                        <label class="label font-semibold text-[#0A0F2C]">
                            <i class="fas fa-comment text-[#C9A84C] mr-2"></i> Observations (optionnel)
                        </label>
                        <textarea name="observations" rows="3" class="textarea textarea-bordered focus:border-[#C9A84C]" placeholder="Demandes particulières..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-gold text-white w-full mt-6">
                        <i class="fas fa-check-circle mr-2"></i> Confirmer la réservation
                    </button>
                </form>
            </div>

            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-2xl p-4">
                <p class="text-sm text-blue-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    Une fois votre réservation confirmée, vous recevrez un email de confirmation.
                    Les réservations sont soumises à validation par l'administration.
                </p>
            </div>

            <?php endif; ?>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mettre à jour le prix quand la chambre change
        const chambreSelect = document.querySelector('select[name="chambre_id"]');
        const prixNuitInput = document.getElementById('prix_nuit');
        
        chambreSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const prix = selected.dataset.prix || 0;
            prixNuitInput.value = prix;
            calculatePrice();
        });
    });
    </script>

    <?php include '../../includes/footer.php'; ?>
    <script src="/HotelReservation/js/script.js"></script>
</body>
</html>