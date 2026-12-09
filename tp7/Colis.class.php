<?php
require_once 'Courrier.class.php';

class Colis extends Courrier {
    public $poids;

    public function __construct($nom, $adr, $ville, $cp, $rec, $poids) {
        parent::__construct($nom, $adr, $ville, $cp, $rec);
        $this->poids = $poids;
    }

    public function prix() {
        $p = parent::prix();
        if ($this->poids <= 2) {
            $p += 4.3;
        } else {
        
            $p += 4.3 + (($this->poids - 2) * 0.3);
        }
        return $p;
    }
}
?>