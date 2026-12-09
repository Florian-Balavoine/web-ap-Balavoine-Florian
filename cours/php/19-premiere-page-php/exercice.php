<?php

$prenomJoueur = "Quill";
$scoreSaison = 1870;


$nombreDeMatchs = 10;
$scoreMoyen = $scoreSaison / $nombreDeMatchs;

// 2. Message selon le score
if ($scoreSaison > 3000) {
    $messageScore = "Saison au-dessus de la moyenne";
} else {
    $messageScore = "Saison en dessous de la moyenne";
}


$formateurDate = new IntlDateFormatter(
    'fr_FR',
    IntlDateFormatter::FULL,
    IntlDateFormatter::NONE
);
$dateDuJour = $formateurDate->format(new DateTime());
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Compétition e-sport</title>
</head>

<body>
    <h1>Score du joueur</h1>
    <p>Pseudo : <?php echo $prenomJoueur; ?></p>
    <p>Score moyen par match : <?php echo $scoreMoyen; ?></p>
    <p><?php echo $messageScore; ?></p>
    <p>Date du jour : <?php echo $dateDuJour; ?></p>
</body>

</html>
