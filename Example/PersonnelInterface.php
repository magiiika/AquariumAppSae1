<?php

interface PersonnelInterface {
    
    const ANCIENNETE_MIN =5;
    const ANCIENNETE_MAX =20;

    public function getNom();
    public function getAnciennete();
    public function getIndice();
    public function calculerSalaire();

}

interface FonctionnaireInterface {

    public function passerExamen();

}


class Professeur implements PersonnelInterface, FonctionnaireInterface {

    private string $nom;
    private int $anciennete;
    private int $indice;



public function _construct (string $nom, int $anciennete,int $indice)  {

$this -> nom = $nom;
$this-> anciennete = $anciennete;
$this-> indice = $indice;

}



public function getNom () {

return $this ->nom;


}

public function getAnciennete () {

return $this ->anciennete;


}


public function getIndice () {

return $this ->indice;


}

public function setNom (string $nom) {

$this nom -> nom = $nom;


}

public function setAnciennete (int $anciennete) {

$this anciennete -> anciennete = $anciennete;

}

public function setIndice (int $indice) {

$this indice -> indice = $indice;

}

public function calculerSalaire () {

    return 100 * (1 + $this -> getIndice() +$this->getAnciennete());

}

public function passerExamen () {

echo "Je suis fonctionnaire et j'ai passé un examen!";

}

}