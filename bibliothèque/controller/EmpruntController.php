<?php
require_once('../model/Emprunt.php');
require_once('../model/Livre.php');

class EmpruntController {
    private $model;
    private $livreModel;

    public function __construct($db) {
        $this->model = new emprunt($db);
        $this->livreModel = new Livre($db);
    }

    public function emprunterLivre($livre_id, $nom) {
        $this->livreModel->diminuerStock($livre_id);
        $this->model->emprunter($livre_id, $nom);
        header("Location: ../views/emprunts.php");
    }

    public function retournerLivre($id, $livre_id) {
        $this->model->retourner($id);
        $this->livreModel->augmenterStock($livre_id);
        header("Location: ../views/emprunts.php");
    }

    public function afficherEmprunts() {
        return $this->model->lire();
    }
}