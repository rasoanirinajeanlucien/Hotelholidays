<?php
// auth/logout.php
require_once '../includes/connexion.php';

// Détruire la session
$_SESSION = array();
session_destroy();

// Rediriger vers l'accueil
header('Location: /HotelReservation/public/index.php');
exit();
?>