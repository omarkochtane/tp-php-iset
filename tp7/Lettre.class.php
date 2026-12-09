<?php
require_once 'Courrier.class.php';

class Lettre extends Courrier {
    public $accuse;

    public function __construct($nom, $adr, $ville, $cp, $rec, $acc) {
        parent::__construct($nom, $adr, $ville, $cp, $rec);
        $this->accuse = $acc;
    }

    public function prix() {
        $p = parent::prix();
        if ($this->accuse) {
            $p += 2.4;
        }
        return $p;
    }
}
?>