<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=esport;charset=utf8mb4', 'root', 'root');
} catch (PDOException $exception) {
    die('Connexion à la base impossible : ' . $exception->getMessage());
}

$idJoueur = trim($_GET['id'] ?? '');

$requeteJoueur = $pdo->prepare('SELECT * FROM joueur WHERE id_joueur = :id_joueur');
$requeteJoueur->execute(['id_joueur' => $idJoueur]);
$joueur = $requeteJoueur->fetch();

if ($joueur === false) {
    die('Aucun joueur ne correspond à cet identifiant.');
}

$messageErreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $scoreSaison = trim($_POST['score_saison'] ?? '');

    if ($pseudo === '' || $scoreSaison === '') {
        $messageErreur = 'Tous les champs sont obligatoires.';
    } else {
        $requeteModification = $pdo->prepare('UPDATE joueur SET pseudo = :pseudo, score_saison = :score_saison WHERE id_joueur = :id_joueur');
        $requeteModification->execute([
            'pseudo' => $pseudo,
            'score_saison' => $scoreSaison,
            'id_joueur' => $idJoueur,
        ]);

        header('Location: liste-joueurs.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un joueur</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Modifier un joueur</h1>
    <?php if ($messageErreur !== '') : ?>
        <p><?php echo htmlspecialchars($messageErreur); ?></p>
    <?php endif; ?>
    <form method="post" action="modifier-joueur.php?id=<?php echo $idJoueur; ?>">
        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" value="<?php echo htmlspecialchars($joueur['pseudo']); ?>" required>
        <label for="score_saison">Score de la saison :</label>
        <input type="number" id="score_saison" name="score_saison" value="<?php echo $joueur['score_saison']; ?>" min="0" required>
        <button type="submit">Enregistrer les modifications</button>
    </form>
</body>

</html>
