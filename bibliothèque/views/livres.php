<?php
require_once '../config/database.php';
require_once '../controller/LivreController.php';

$db = (new Database())->connect();
$controller = new LivreController($db);

if (isset($_POST['ajouter'])) {
    $controller->ajouterLivre($_POST['titre'], $_POST['auteur'], $_POST['quantite']);
}

$livres = $controller->afficherLivres();
?>
<link rel="stylesheet" href="../assets/style.css">
<h2>Ajouter un livre</h2>
<form method="POST" action="../index.php?page=ajouterLivre">
    <input type="text" name="titre" placeholder="Titre" required>
    <input type="text" name="auteur" placeholder="Auteur" required>
    <input type="number" name="quantite" placeholder="Quantité" required>
    <button name="ajouter">Ajouter</button> <a href="../views/emprunts.php">emprunts</a>
</form>

<h2>Liste des livres</h2>
<table border="1">
<tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Stock</th></tr>

<?php foreach ($livres as $livre): ?>
<tr>
    <td><?= $livre['id'] ?></td>
    <td><?= $livre['titre'] ?></td>
    <td><?= $livre['auteur'] ?></td>
    <td><?= $livre['quantite'] ?></td>
</tr>
<?php endforeach; ?>

</table>