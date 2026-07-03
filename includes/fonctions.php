<?php
// ============================================================
// includes/fonctions.php
// Fichier des fonctions utilitaires pour Hotel Paradise
// ============================================================

// ============================================================
// 1. FONCTIONS DE GESTION DES SESSIONS ET AUTHENTIFICATION
// ============================================================

/**
 * Vérifie si l'utilisateur est connecté
 * @return bool True si connecté, False sinon
 */
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

/**
 * Vérifie si l'utilisateur est administrateur
 * @return bool True si admin, False sinon
 */
function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Vérifie si l'utilisateur est un client
 * @return bool True si client, False sinon
 */
function estClient() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'client';
}

/**
 * Redirige vers la page de connexion si l'utilisateur n'est pas connecté
 */
function verifierConnexion() {
    if(!estConnecte()) {
        header('Location: /HotelReservation/auth/login.php');
        exit();
    }
}

/**
 * Redirige vers la page d'accueil si l'utilisateur n'est pas admin
 * Vérifie d'abord si l'utilisateur est connecté
 */
function verifierAdmin() {
    verifierConnexion();
    if(!estAdmin()) {
        header('Location: /HotelReservation/public/index.php');
        exit();
    }
}

/**
 * Redirige vers la page d'accueil si l'utilisateur n'est pas client
 * Vérifie d'abord si l'utilisateur est connecté
 */
function verifierClient() {
    verifierConnexion();
    if(!estClient()) {
        header('Location: /HotelReservation/public/index.php');
        exit();
    }
}

// ============================================================
// 2. FONCTIONS DE NETTOYAGE ET FORMATAGE
// ============================================================

/**
 * Nettoie une variable pour éviter les injections XSS et autres
 * - Supprime les balises HTML
 * - Supprime les espaces en début et fin
 * - Convertit les caractères spéciaux en entités HTML
 * 
 * @param string $donnee La donnée à nettoyer
 * @return string La donnée nettoyée
 */
function nettoyer($donnee) {
    return htmlspecialchars(strip_tags(trim($donnee)));
}

/**
 * Calcule le nombre de nuits entre deux dates
 * 
 * @param string $debut Date de début (format YYYY-MM-DD)
 * @param string $fin Date de fin (format YYYY-MM-DD)
 * @return int Nombre de nuits
 */
function calculerNuits($debut, $fin) {
    $debut = new DateTime($debut);
    $fin = new DateTime($fin);
    $interval = $debut->diff($fin);
    return $interval->days;
}

/**
 * Formate un prix en euros avec séparateur
 * Exemple : 1500.50 -> 1 500,50 €
 * 
 * @param float $prix Le prix à formater
 * @return string Le prix formaté
 */
function formatPrix($prix) {
    return number_format($prix, 2, ',', ' ') . ' €';
}

// ============================================================
// 3. FONCTIONS DE TRADUCTION ET AFFICHAGE
// ============================================================

/**
 * Traduit le statut d'une réservation en français
 * 
 * @param string $statut Statut en anglais (en_attente, confirmee, etc.)
 * @return string Statut en français
 */
function statutReservation($statut) {
    $statuts = [
        'en_attente' => 'En attente',
        'confirmee' => 'Confirmée',
        'annulee' => 'Annulée',
        'terminee' => 'Terminée'
    ];
    return $statuts[$statut] ?? $statut;
}

/**
 * Traduit le type de chambre en français
 * 
 * @param string $type Type en anglais (standard, deluxe, etc.)
 * @return string Type en français
 */
function typeChambre($type) {
    $types = [
        'standard' => 'Standard',
        'deluxe' => 'Deluxe',
        'suite' => 'Suite',
        'presidentielle' => 'Présidentielle'
    ];
    return $types[$type] ?? $type;
}

// ============================================================
// 4. FONCTIONS DE CLASSES CSS (pour DaisyUI/Tailwind)
// ============================================================

/**
 * Génère une classe CSS DaisyUI pour le statut d'une réservation
 * 
 * @param string $statut Le statut de la réservation
 * @return string La classe CSS correspondante
 */
function classeStatut($statut) {
    $classes = [
        'en_attente' => 'badge-warning',
        'confirmee' => 'badge-success',
        'annulee' => 'badge-error',
        'terminee' => 'badge-info'
    ];
    return $classes[$statut] ?? 'badge-ghost';
}

/**
 * Génère une classe CSS DaisyUI pour le type de chambre
 * 
 * @param string $type Le type de chambre
 * @return string La classe CSS correspondante
 */
function classeTypeChambre($type) {
    $classes = [
        'standard' => 'badge-info',
        'deluxe' => 'badge-success',
        'suite' => 'badge-warning',
        'presidentielle' => 'badge-error'
    ];
    return $classes[$type] ?? 'badge-ghost';
}

/**
 * Génère une classe CSS DaisyUI pour le statut d'une chambre
 * 
 * @param string $statut Le statut de la chambre (disponible, occupee, etc.)
 * @return string La classe CSS correspondante
 */
function classeStatutChambre($statut) {
    $classes = [
        'disponible' => 'badge-success',
        'occupee' => 'badge-error',
        'maintenance' => 'badge-warning'
    ];
    return $classes[$statut] ?? 'badge-ghost';
}

// ============================================================
// 5. FONCTIONS DE DATE ET HEURE
// ============================================================

/**
 * Vérifie si une date est dans le passé
 * 
 * @param string $date La date à vérifier
 * @return bool True si dans le passé, False sinon
 */
function estDatePassee($date) {
    $today = new DateTime();
    $dateObj = new DateTime($date);
    return $dateObj < $today;
}

/**
 * Formate une date en français
 * 
 * @param string $date La date à formater
 * @param string $format Le format de sortie (par défaut: d/m/Y)
 * @return string La date formatée
 */
function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

/**
 * Formate une date et heure en français
 * 
 * @param string $datetime Le datetime à formater
 * @param string $format Le format de sortie (par défaut: d/m/Y H:i)
 * @return string Le datetime formaté
 */
function formatDateTime($datetime, $format = 'd/m/Y H:i') {
    return date($format, strtotime($datetime));
}

/**
 * Obtient le nom du jour en français
 * 
 * @param string $date La date
 * @return string Le nom du jour
 */
function nomJour($date) {
    $jours = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
    return $jours[date('w', strtotime($date))];
}

/**
 * Obtient le nom du mois en français
 * 
 * @param string $date La date
 * @return string Le nom du mois
 */
function nomMois($date) {
    $mois = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    return $mois[date('n', strtotime($date)) - 1];
}

// ============================================================
// 6. FONCTIONS DE SÉCURITÉ (CSRF, Mots de passe, etc.)
// ============================================================

/**
 * Génère un token CSRF pour sécuriser les formulaires
 * 
 * @return string Le token CSRF
 */
function genererTokenCSRF() {
    if(empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie la validité d'un token CSRF
 * 
 * @param string $token Le token à vérifier
 * @return bool True si valide, sinon arrête le script
 */
function verifierTokenCSRF($token) {
    if(empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        die('Erreur de sécurité CSRF');
    }
    return true;
}

/**
 * Génère un mot de passe sécurisé aléatoire
 * 
 * @param int $longueur Longueur du mot de passe (défaut: 12)
 * @return string Le mot de passe généré
 */
function genererMotDePasse($longueur = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()';
    $password = '';
    for ($i = 0; $i < $longueur; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

/**
 * Évalue la force d'un mot de passe
 * 
 * @param string $password Le mot de passe à évaluer
 * @return array Score, niveau et couleur associée
 */
function forceMotDePasse($password) {
    $score = 0;
    if (strlen($password) >= 8) $score++;
    if (preg_match('/[a-z]/', $password)) $score++;
    if (preg_match('/[A-Z]/', $password)) $score++;
    if (preg_match('/[0-9]/', $password)) $score++;
    if (preg_match('/[!@#$%^&*()]/', $password)) $score++;
    
    $levels = ['Très faible', 'Faible', 'Moyen', 'Fort', 'Très fort'];
    $colors = ['red-500', 'orange-500', 'yellow-500', 'blue-500', 'green-500'];
    
    return [
        'score' => $score,
        'level' => $levels[$score] ?? 'Très faible',
        'color' => $colors[$score] ?? 'red-500'
    ];
}

// ============================================================
// 7. FONCTIONS DE MESSAGES FLASH (Notifications)
// ============================================================

/**
 * Redirige vers une URL avec un message flash
 * 
 * @param string $url L'URL de redirection
 * @param string $message Le message à afficher
 * @param string $type Le type de message (success, error, warning, info)
 */
function redirigerAvecMessage($url, $message, $type = 'success') {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header('Location: ' . $url);
    exit();
}

/**
 * Affiche le message flash stocké en session
 * Utilise DaisyUI pour le style
 */
function afficherMessageFlash() {
    if(isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'success';
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
        
        $icons = [
            'success' => 'fa-check-circle',
            'error' => 'fa-exclamation-circle',
            'warning' => 'fa-exclamation-triangle',
            'info' => 'fa-info-circle'
        ];
        
        echo '<div class="alert alert-' . $type . ' shadow-lg animate-slideInRight">';
        echo '  <div class="flex items-center gap-3">';
        echo '    <i class="fas ' . ($icons[$type] ?? 'fa-info-circle') . '"></i>';
        echo '    <span>' . htmlspecialchars($message) . '</span>';
        echo '  </div>';
        echo '  <button onclick="this.parentElement.remove()" class="btn btn-ghost btn-sm">✕</button>';
        echo '</div>';
    }
}

// ============================================================
// 8. FONCTIONS DE TEXTE
// ============================================================

/**
 * Tronque un texte à une longueur donnée
 * 
 * @param string $texte Le texte à tronquer
 * @param int $longueur La longueur maximale (défaut: 100)
 * @return string Le texte tronqué avec "..."
 */
function tronquerTexte($texte, $longueur = 100) {
    if(strlen($texte) <= $longueur) return $texte;
    return substr($texte, 0, $longueur) . '...';
}

// ============================================================
// 9. FONCTIONS DE GESTION DES IMAGES ET UPLOAD
// ============================================================

/**
 * Vérifie si l'extension GD est disponible pour le traitement d'images
 * 
 * @return bool True si GD est disponible
 */
function gdDisponible() {
    return extension_loaded('gd') && function_exists('imagecreatefromstring');
}

/**
 * Upload de la photo du client - Version complète et robuste
 * 
 * Cette fonction :
 * 1. Vérifie les erreurs d'upload
 * 2. Vérifie le type MIME réel du fichier
 * 3. Vérifie la taille (max 5MB)
 * 4. Génère un nom unique
 * 5. Redimensionne l'image à 300x300 max si GD est disponible
 * 6. Sauvegarde le fichier dans le bon dossier
 * 7. Retourne le chemin pour la base de données
 * 
 * @param array $file Le fichier uploadé ($_FILES['photo'])
 * @param int $user_id L'ID de l'utilisateur
 * @return array ['success' => bool, 'filename' => string, 'message' => string]
 */
function uploadPhotoClient($file, $user_id) {
    // === 1. Configuration des dossiers ===
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/HotelReservation/uploads/clients/';
    $url_base = '/HotelReservation/uploads/clients/';
    
    // Créer le dossier s'il n'existe pas
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // === 2. Vérification des erreurs d'upload ===
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $messages = [
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée par PHP',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale autorisée par le formulaire',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement téléchargé',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléchargé',
            UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire est manquant',
            UPLOAD_ERR_CANT_WRITE => 'Impossible d\'écrire le fichier sur le disque',
            UPLOAD_ERR_EXTENSION => 'Une extension PHP a arrêté l\'upload'
        ];
        return ['success' => false, 'message' => $messages[$file['error']] ?? 'Erreur inconnue lors de l\'upload'];
    }
    
    // === 3. Vérification du type MIME réel ===
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Format non autorisé. Utilisez JPG, PNG, GIF ou WEBP'];
    }
    
    // === 4. Vérification de la taille (max 5MB) ===
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'L\'image est trop volumineuse (max 5MB)'];
    }
    
    // === 5. Génération d'un nom unique ===
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nouveau_nom = 'client_' . $user_id . '_' . time() . '.' . $extension;
    $target_file = $upload_dir . $nouveau_nom;
    
    // === 6. Traitement de l'image (redimensionnement si possible) ===
    $upload_success = false;
    
    if (gdDisponible()) {
        // GD est disponible, on redimensionne l'image
        $image_info = @getimagesize($file['tmp_name']);
        if ($image_info !== false) {
            // Dimensions max 300x300 pixels
            $max_width = 300;
            $max_height = 300;
            
            list($width, $height) = $image_info;
            $ratio = min($max_width/$width, $max_height/$height);
            $new_width = max(1, $width * $ratio);
            $new_height = max(1, $height * $ratio);
            
            // Créer une nouvelle image redimensionnée
            $src = @imagecreatefromstring(file_get_contents($file['tmp_name']));
            if ($src !== false) {
                $dst = imagecreatetruecolor($new_width, $new_height);
                
                // Gérer la transparence pour PNG et GIF
                if ($mime_type === 'image/png' || $mime_type === 'image/gif') {
                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }
                
                // Redimensionner
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                
                // Sauvegarder selon le type
                switch ($mime_type) {
                    case 'image/jpeg':
                        imagejpeg($dst, $target_file, 85);
                        break;
                    case 'image/png':
                        imagepng($dst, $target_file, 8);
                        break;
                    case 'image/gif':
                        imagegif($dst, $target_file);
                        break;
                    case 'image/webp':
                        imagewebp($dst, $target_file, 85);
                        break;
                    default:
                        imagejpeg($dst, $target_file, 85);
                }
                
                imagedestroy($src);
                imagedestroy($dst);
                $upload_success = true;
            }
        }
    }
    
    // === 7. Fallback : Si GD n'est pas disponible ou a échoué ===
    if (!$upload_success) {
        // Déplacer le fichier original sans redimensionnement
        $upload_success = move_uploaded_file($file['tmp_name'], $target_file);
    }
    
    // === 8. Vérification finale ===
    if (!$upload_success || !file_exists($target_file)) {
        return ['success' => false, 'message' => 'Erreur lors de l\'enregistrement du fichier'];
    }
    
    // === 9. Retour du résultat ===
    return [
        'success' => true,
        'filename' => $url_base . $nouveau_nom,
        'message' => 'Photo uploadée avec succès'
    ];
}

/**
 * Upload d'une image de chambre locale
 *
 * @param array $file Le fichier uploadé ($_FILES['image'])
 * @return array ['success' => bool, 'filename' => string, 'message' => string]
 */
function uploadImageChambre($file) {
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/HotelReservation/uploads/chambres/';
    $url_base = '/HotelReservation/uploads/chambres/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $messages = [
            UPLOAD_ERR_INI_SIZE => 'Le fichier dépasse la taille maximale autorisée par PHP',
            UPLOAD_ERR_FORM_SIZE => 'Le fichier dépasse la taille maximale autorisée par le formulaire',
            UPLOAD_ERR_PARTIAL => 'Le fichier n\'a été que partiellement téléchargé',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier n\'a été téléchargé',
            UPLOAD_ERR_NO_TMP_DIR => 'Le dossier temporaire est manquant',
            UPLOAD_ERR_CANT_WRITE => 'Impossible d\'écrire le fichier sur le disque',
            UPLOAD_ERR_EXTENSION => 'Une extension PHP a arrêté l\'upload'
        ];
        return ['success' => false, 'message' => $messages[$file['error']] ?? 'Erreur inconnue lors de l\'upload'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mime_type, $allowed_types)) {
        return ['success' => false, 'message' => 'Format non autorisé. Utilisez JPG, PNG, GIF ou WEBP'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'L\'image est trop volumineuse (max 5MB)'];
    }

    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $nouveau_nom = 'chambre_' . time() . '.' . $extension;
    $target_file = $upload_dir . $nouveau_nom;

    $upload_success = false;
    if (gdDisponible()) {
        $image_info = @getimagesize($file['tmp_name']);
        if ($image_info !== false) {
            $max_width = 1200;
            $max_height = 900;
            list($width, $height) = $image_info;
            $ratio = min($max_width / $width, $max_height / $height, 1);
            $new_width = max(1, (int)($width * $ratio));
            $new_height = max(1, (int)($height * $ratio));

            $src = @imagecreatefromstring(file_get_contents($file['tmp_name']));
            if ($src !== false) {
                $dst = imagecreatetruecolor($new_width, $new_height);
                if ($mime_type === 'image/png' || $mime_type === 'image/gif') {
                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
                switch ($mime_type) {
                    case 'image/jpeg':
                        imagejpeg($dst, $target_file, 85);
                        break;
                    case 'image/png':
                        imagepng($dst, $target_file, 8);
                        break;
                    case 'image/gif':
                        imagegif($dst, $target_file);
                        break;
                    case 'image/webp':
                        imagewebp($dst, $target_file, 85);
                        break;
                    default:
                        imagejpeg($dst, $target_file, 85);
                }
                imagedestroy($src);
                imagedestroy($dst);
                $upload_success = true;
            }
        }
    }

    if (!$upload_success) {
        $upload_success = move_uploaded_file($file['tmp_name'], $target_file);
    }

    if (!$upload_success || !file_exists($target_file)) {
        return ['success' => false, 'message' => 'Erreur lors de l\'enregistrement du fichier'];
    }

    return ['success' => true, 'filename' => $url_base . $nouveau_nom, 'message' => 'Image de chambre uploadée avec succès'];
}

/**
 * Supprime la photo d'un client
 * 
 * @param string $photo_path Le chemin de la photo à supprimer
 * @return bool True si supprimé, False sinon
 */
function supprimerPhotoClient($photo_path) {
    if (!empty($photo_path)) {
        $full_path = $_SERVER['DOCUMENT_ROOT'] . $photo_path;
        if (file_exists($full_path)) {
            return unlink($full_path);
        }
    }
    return false;
}

// ============================================================
// 10. FONCTIONS DE GESTION DES IMAGES (Affichage, etc.)
// ============================================================

/**
 * Vérifie si une image existe physiquement
 * 
 * @param string $image_path Le chemin de l'image
 * @return bool True si l'image existe
 */
function imageExiste($image_path) {
    if (empty($image_path)) return false;
    $full_path = $_SERVER['DOCUMENT_ROOT'] . $image_path;
    return file_exists($full_path);
}

/**
 * Génère une URL d'image avec fallback si l'image n'existe pas
 * 
 * @param string $image_path Le chemin de l'image
 * @param string $default L'image par défaut (défaut: /images/chambres/default.jpg)
 * @return string L'URL de l'image à utiliser
 */
function getImageUrl($image_path, $default = '/HotelReservation/images/chambres/default.jpg') {
    if (!empty($image_path) && imageExiste($image_path)) {
        return $image_path;
    }
    return $default;
}

/**
 * Obtient la taille d'une image en format lisible (B, KB, MB, GB)
 * 
 * @param string $image_path Le chemin de l'image
 * @return string La taille formatée
 */
function getImageSizeFormatted($image_path) {
    $full_path = $_SERVER['DOCUMENT_ROOT'] . $image_path;
    if (file_exists($full_path)) {
        $size = filesize($full_path);
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        return round($size, 2) . ' ' . $units[$i];
    }
    return '0 B';
}

/**
 * Vérifie si l'extension GD est activée - Fonction d'aide pour le debug
 * 
 * @return array Statut et message
 */
function verifierGD() {
    if (gdDisponible()) {
        return ['status' => true, 'message' => '✅ GD est activé'];
    } else {
        return ['status' => false, 'message' => '❌ GD n\'est pas activé. Le redimensionnement sera désactivé.'];
    }
}

// ============================================================
// 11. FONCTIONS D'EXPORT (Excel, CSV, PDF)
// ============================================================

/**
 * Exporte les données au format CSV
 * 
 * @param array $data Les données à exporter (tableau associatif)
 * @param string $filename Le nom du fichier (défaut: export.csv)
 */
function exportToCSV($data, $filename = 'export.csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    // Ajouter BOM pour UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    if (!empty($data)) {
        // En-têtes
        fputcsv($output, array_keys($data[0]));
        
        // Données
        foreach ($data as $row) {
            fputcsv($output, $row);
        }
    }
    
    fclose($output);
    exit();
}

/**
 * Exporte les données au format Excel (HTML table)
 * 
 * @param array $data Les données à exporter
 * @param string $title Le titre du document
 * @param string $filename Le nom du fichier (défaut: export.xls)
 */
function exportToExcel($data, $title = 'Export', $filename = 'export.xls') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    echo '<html><head><meta charset="UTF-8"></head><body>';
    echo '<h2>' . htmlspecialchars($title) . '</h2>';
    echo '<p>Exporté le ' . date('d/m/Y H:i') . '</p>';
    echo '<table border="1" cellpadding="5">';
    
    if (!empty($data)) {
        // En-têtes
        echo '<tr style="background-color:#0A0F2C;color:#FFFFFF;font-weight:bold;">';
        foreach (array_keys($data[0]) as $key) {
            echo '<th>' . htmlspecialchars($key) . '</th>';
        }
        echo '</tr>';
        
        // Données
        foreach ($data as $row) {
            echo '<tr>';
            foreach ($row as $value) {
                echo '<td>' . htmlspecialchars($value) . '</td>';
            }
            echo '</tr>';
        }
    }
    
    echo '</table>';
    echo '<p style="margin-top:20px;color:#666;font-size:12px;">© Hotel Paradise - Facture générée automatiquement</p>';
    echo '</body></html>';
    exit();
}

// ============================================================
// 12. FONCTIONS STATISTIQUES
// ============================================================

/**
 * Calcule le taux d'occupation d'une chambre
 * 
 * @param int $chambre_id L'ID de la chambre
 * @param PDO $pdo La connexion PDO
 * @return float Le taux d'occupation en pourcentage
 */
function calculerTauxOccupation($chambre_id, $pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_reservations,
            DATEDIFF(CURDATE(), MIN(date_creation)) as jours_actif
        FROM chambres c
        LEFT JOIN reservations r ON c.id = r.chambre_id 
            AND r.statut IN ('confirmee', 'terminee')
        WHERE c.id = ?
    ");
    $stmt->execute([$chambre_id]);
    $result = $stmt->fetch();
    
    if ($result['jours_actif'] > 0) {
        return round(($result['total_reservations'] / $result['jours_actif']) * 100, 1);
    }
    return 0;
}

/**
 * Calcule le revenu total d'une chambre
 * 
 * @param int $chambre_id L'ID de la chambre
 * @param PDO $pdo La connexion PDO
 * @return float Le revenu total
 */
function calculerRevenuChambre($chambre_id, $pdo) {
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(montant_total), 0) as total
        FROM reservations
        WHERE chambre_id = ? AND statut IN ('confirmee', 'terminee')
    ");
    $stmt->execute([$chambre_id]);
    $result = $stmt->fetch();
    return $result['total'];
}

// ============================================================
// 13. FONCTIONS DE LOG (Pour le débogage)
// ============================================================

/**
 * Écrit un message dans un fichier de log
 * 
 * @param string $message Le message à logger
 * @param string $level Le niveau de log (info, warning, error)
 */
function writeLog($message, $level = 'info') {
    $log_dir = $_SERVER['DOCUMENT_ROOT'] . '/HotelReservation/logs/';
    
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0777, true);
    }
    
    $log_file = $log_dir . 'app.log';
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[$timestamp] [$level] $message" . PHP_EOL;
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

// ============================================================
// FIN DU FICHIER functions.php
// ============================================================
?>