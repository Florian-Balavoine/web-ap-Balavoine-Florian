<?php
// Connexion Docker. Sous WAMP / XAMPP, reprendre la ligne de l'onglet correspondant.
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

// Équipes triées de la plus ancienne à la plus récente
$requete = $pdo->query('SELECT * FROM equipe ORDER BY annee_creation ASC');
$equipes = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des équipes</title>
</head>

<body>
    <h1>Liste des équipes</h1>

    <?php if (empty($equipes)) : ?>
        <p>Aucune équipe ne correspond à cette recherche.</p>
    <?php else : ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Pays</th>
                    <th>Année de création</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($equipes as $equipe) : ?>
                    <tr>
                        <td><?= htmlspecialchars($equipe['nom']) ?></td>
                        <td><?= htmlspecialchars($equipe['pays']) ?></td>
                        <td><?= htmlspecialchars($equipe['annee_creation']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>

</html>
