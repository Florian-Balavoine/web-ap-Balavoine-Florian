<?php
// Traitement du formulaire
if (
    isset($_POST['pseudo']) && !empty($_POST['pseudo']) &&
    isset($_POST['equipe']) && !empty($_POST['equipe'])
) {
    $pseudoSaisi = htmlspecialchars($_POST['pseudo']);
    $equipeSaisie = htmlspecialchars($_POST['equipe']);
    $messageAccueil = '<p>Bienvenue, ' . $pseudoSaisi . ' de l\'équipe ' . $equipeSaisie . ' !</p>';
} else {
    $messageAccueil = '';
}

// Lecture du paramètre GET
$poste = htmlspecialchars($_GET['poste'] ?? 'Aucun poste sélectionné');
$messagePoste = '<p>Poste consulté : ' . $poste . '</p>';

// Variables pour l'en-tête
$titrePage = "Rejoindre la compétition";
$pageActive = "Exercice"; // Variable facultative demandée à l'étape 3

include 'entete.php';
?>

<h1>Rejoindre la compétition</h1>

<?php echo $messageAccueil; ?>
<?php echo $messagePoste; ?>

<form method="post" action="exercice.php">
    <label for="pseudo">Choisir un pseudo :</label>
    <input type="text" id="pseudo" name="pseudo" required>

    <label for="equipe">Nom de l'équipe :</label>
    <input type="text" id="equipe" name="equipe" required>

    <button type="submit">Valider</button>
</form>

<h2>Consulter un poste</h2>
<ul>
    <li><a href="exercice.php?poste=Duelliste">Duelliste</a></li>
    <li><a href="exercice.php?poste=Support">Support</a></li>
    <li><a href="exercice.php?poste=Sentinelle">Sentinelle</a></li>
</ul>

<?php
include 'pied.php';
?>
