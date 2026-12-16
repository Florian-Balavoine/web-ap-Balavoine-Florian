<?php
define('DOSSIER_LOGOS', '../../assets/images/logos/');

try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

// 1. Récupération des équipes AVEC logo
$equipesAvecLogo = $pdo->query('SELECT nom, logo FROM equipe WHERE logo IS NOT NULL ORDER BY nom')->fetchAll();

$itemsAvecLogo = '';
foreach ($equipesAvecLogo as $equipe) {
    $itemsAvecLogo .= '<li>'
        . '<img src="' . DOSSIER_LOGOS . htmlspecialchars($equipe['logo']) . '" alt="Logo de ' . htmlspecialchars($equipe['nom']) . '" class="logo-equipe"> '
        . htmlspecialchars($equipe['nom'])
        . '</li>';
}

// 2. Récupération des équipes SANS logo
$equipesSansLogo = $pdo->query('SELECT nom FROM equipe WHERE logo IS NULL ORDER BY nom')->fetchAll();

$itemsSansLogo = '';
foreach ($equipesSansLogo as $equipe) {
    $itemsSansLogo .= '<li>' . htmlspecialchars($equipe['nom']) . '</li>';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Logos des équipes</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
    <style>
        .cache {
            display: none;
        }
    </style>
</head>

<body>
    <h1>Logos des équipes</h1>

    <div>
        <button type="button" id="btn-avec-logo">Équipes avec logo</button>
        <button type="button" id="btn-sans-logo">Équipes sans logo</button>
    </div>

    <ul id="liste-avec-logo">
        <?php echo $itemsAvecLogo; ?>
    </ul>

    <ul id="liste-sans-logo" class="cache">
        <?php echo $itemsSansLogo; ?>
    </ul>

    <script>
        const btnAvecLogo = document.getElementById('btn-avec-logo');
        const btnSansLogo = document.getElementById('btn-sans-logo');
        const listeAvecLogo = document.getElementById('liste-avec-logo');
        const listeSansLogo = document.getElementById('liste-sans-logo');

        btnAvecLogo.addEventListener('click', () => {
            listeAvecLogo.classList.remove('cache');
            listeSansLogo.classList.add('cache');
        });

        btnSansLogo.addEventListener('click', () => {
            listeSansLogo.classList.remove('cache');
            listeAvecLogo.classList.add('cache');
        });
    </script>
</body>

</html>
