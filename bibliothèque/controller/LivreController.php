<?php
require_once('../model/Livre.php');

class LivreController {
    private $model;

    public function __construct($db) {
        $this->model = new livre($db);
    }

    public function ajouterLivre($titre, $auteur, $quantite) {
        $this->model->ajouter($titre, $auteur, $quantite);
        header("Location: ../views/livres.php");
    }

    public function afficherLivres() {
        return $this->model->lire();
    }
}