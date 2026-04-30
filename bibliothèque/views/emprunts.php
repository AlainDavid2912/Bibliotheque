<?php
require_once'../config/database.php';
require_once '../controller/EmpruntController.php';
require_once '../controller/LivreController.php';

$db = (new Database())->connect();
$controller = new EmpruntController($db);

$livreController = new LivreController($db);
$livres = $livreController->afficherLivres();

if (isset($_POST['emprunter'])) {
    $controller->emprunterLivre($_POST['livre_id'], $_POST['nom']);
}

if (isset($_POST['retourner'])) {
    $controller->retournerLivre($_POST['id'], $_POST['livre_id']);
}

$emprunts = $controller->afficherEmprunts();
?>
<link rel="stylesheet" href="../assets/style.css">
<h2>Emprunter un livre</h2>
<form method="POST" action="../index.php?page=emprunter">
    <select name="livre_id" required>
    <option value="">-- Choisir un livre --</option>
    <?php foreach ($livres as $livre): ?>
        <option value="<?= $livre['id'] ?>">
            <?= $livre['titre'] ?> (Stock: <?= $livre['quantite'] ?>)
        </option>
    <?php endforeach; ?>
</select>
    <input type="text" name="nom" placeholder="Nom" required>
    <button name="emprunter">Emprunter</button> <a href="../views/livres.php">livres</a>
</form>

<h2>Liste des emprunts</h2>
<table border="1">
<tr><th>ID</th><th>Livre</th><th>Nom</th><th>Date</th><th>Retour</th><th>Action</th></tr>

<?php foreach ($emprunts as $emp): ?>
<tr>
    <td><?= $emp['id'] ?></td>
    <td><?= $emp['titre'] ?></td>
    <td><?= $emp['nom_emprunteur'] ?></td>
    <td><?= $emp['date_emprunt'] ?></td>
    <td><?= $emp['date_retour'] ?></td>
    <td>
        <?php if (!$emp['date_retour']): ?>
        <form method="POST" action="../index.php?page=retourner">
            <input type="hidden" name="id" value="<?= $emp['id'] ?>">
            <input type="hidden" name="livre_id" value="<?= $emp['livre_id'] ?>">
            <button name="retourner">Retourner</button> 
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>