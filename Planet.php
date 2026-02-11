<?php
include_once 'GoyCismi.php';

class Planet extends GoyCismi {
    private $heyat_varmi;

    public function __construct($db, $ad, $kutle, $heyat) {
        parent::__construct($db, $ad, $kutle);
     
        $this->heyat_varmi = $heyat;
    }

    public function yaddaSaxla() {
        $stmt = $this->db->prepare("CALL PlanetAlaveEt(?, ?, ?)");
        
        return $stmt->execute([
            $this->ad, 
            $this->kutle, 
            $this->heyat_varmi
        ]);
    }
}