
<?php
// Inclusion des fichiers de base
require_once '../config/database.php';
require_once '../controller/LivreController.php';
require_once '../controller/EmpruntController.php';

// Connexion DB
$db = (new Database())->connect();

// Initialisation des contrôleurs
$livreController = new LivreController($db);
$empruntController = new EmpruntController($db);

// Récupération de la page (sécurisée)
$page = $_GET['page'] ?? 'home';

// router vers la page correspondante
switch ($page) {

    // gestion des livres
    case 'livres':
        $livres = $livreController->afficherLivres();
        include  '../views/livres.php';
        break;

    case 'ajouterLivre':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $livreController->ajouterLivre(
                $_POST['titre'],
                $_POST['auteur'],
                $_POST['quantite']
            );
        }

        header("Location: index.php?page=livres");
        break;

    // particulièrement pour les emprunts
    case 'emprunts':
        $emprunts = $empruntController->afficherEmprunts();
        include '../views/emprunts.php';
        break;

    case 'emprunter':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $empruntController->emprunterLivre(
                $_POST['livre_id'],
                $_POST['nom']
            );
        }
        header("Location: index.php?page=emprunts");
        break;

    case 'retourner':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $empruntController->retournerLivre(
                $_POST['id'],
                $_POST['livre_id']
            );
        }
        header("Location: index.php?page=emprunts");
        break;

        // affiche la page d'accueil par defaut
    default:
        echo "<h1>Bienvenue dans la bibliothèque</h1>";
        echo "<a href='?page=livres'>📚 Gérer les livres</a><br>";
        echo "<a href='?page=emprunts'>📖 Gérer les emprunts</a>";
        break;
}
?>
<link rel="stylesheet" href="../assets/style.css">