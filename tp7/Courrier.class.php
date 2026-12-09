<?php
class Courrier {
       public $nomDestinataire;
       public $adresse;
      public $ville;
      public $codePostal;
      public $recommande; 
      public $prixInitial = 0.5; 

    public function __construct($nom, $adr, $ville, $cp, $rec) {
        $this->nomDestinataire = $nom;
        $this->adresse = $adr;
        $this->ville = $ville;
        $this->codePostal = $cp;
        $this->recommande = $rec;
    }

    public function prix() {
        $p = $this->prixInitial;
        if ($this->recommande) {
            $p += 2; 
        }
        return $p;
    }
}
?>