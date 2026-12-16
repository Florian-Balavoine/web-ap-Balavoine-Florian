<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$joueurs = [];

if (!empty($_GET['poste'])) {
    // À vérifier dans esport.sql : les noms joueur.equipe_id et equipe.id
    $sql = 'SELECT joueur.* FROM joueur
            INNER JOIN equipe ON joueur.equipe_id = equipe.id
            WHERE joueur.poste = :poste';
    $parametres = ['poste' => $_GET['poste']];

    // Condition facultative : on ajoute du SQL fixe, jamais la valeur saisie
    if (!empty($_GET['pays'])) {
        $sql .= ' AND equipe.pays = :pays';
        $parametres['pays'] = $_GET['pays'];
    }

    $requete = $pdo->prepare($sql);
    $requete->execute($parametres);
    $joueurs = $requete->fetchAll();
}

$lignesTableau = '';

foreach ($joueurs as $joueur) {
    $lignesTableau .= '<tr><td>' . htmlspecialchars($joueur['pseudo']) . '</td><td>' . htmlspecialchars($joueur['poste']) . '</td><td>' . $joueur['score_saison'] . '</td></tr>';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Recherche par poste</title>
</head>

<body>
    <h1>Rechercher par poste</h1>
    <form method="get" action="recherche-poste.php">
        <label for="poste">Poste :</label>
        <input type="text" id="poste" name="poste">
        <label for="pays">Pays (facultatif) :</label>
        <input type="text" id="pays" name="pays">
        <button type="submit">Rechercher</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Pseudo</th>
                <th>Poste</th>
                <th>Score</th>
            </tr>
        </thead>
        <tbody>
            <?php echo $lignesTableau; ?>
        </tbody>
    </table>
</body>

</html>
