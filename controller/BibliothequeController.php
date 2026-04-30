<?php
require_once('../model/Livre.php');
require_once('../model/Emprunt.php');

class BibliothequeController {
    private $livre;
    private $emprunt;

    public function __construct($db) {
        $this->livre = new Livre($db);
        $this->emprunt = new Emprunt($db);
    }

    public function livres() {
        return $this->livre->getAll();
    }

    public function emprunts() {
        return $this->emprunt->enCours();
    }

    public function ajouterLivre($data) {
        $this->livre->ajouter($data['titre'], $data['auteur'], $data['quantite']);
    }

    public function emprunter($data) {
        $this->livre->diminuer($data['livre_id']);
        $this->emprunt->emprunter($data['livre_id'], $data['nom']);
    }

    public function retourner($data) {
        $this->emprunt->retourner($data['emprunt_id']);
        $this->livre->augmenter($data['livre_id']);
    }
}