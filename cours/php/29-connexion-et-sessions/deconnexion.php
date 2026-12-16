<?php
session_start();

unset($_SESSION['id_utilisateur']);
unset($_SESSION['nom_affiche']);

header('Location: connexion.php');
exit;
