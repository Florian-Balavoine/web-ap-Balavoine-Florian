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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requeteSuppression = $pdo->prepare('DELETE FROM joueur WHERE id_joueur = :id_joueur');
    $requeteSuppression->execute(['id_joueur' => $idJoueur]);

    header('Location: liste-joueurs.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Supprimer un joueur</title>
    <link rel="stylesheet" href="../../assets/styles/style.css">
</head>

<body>
    <h1>Supprimer un joueur</h1>
    <p>Confirmer la suppression du joueur « <?php echo htmlspecialchars($joueur['pseudo']); ?> » ? Cette action est définitive.</p>
    <form method="post" action="supprimer-joueur.php?id=<?php echo $idJoueur; ?>">
        <button type="submit" class="danger">Supprimer définitivement</button>
    </form>
</body>

</html>
