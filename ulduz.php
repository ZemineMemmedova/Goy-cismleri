<?php
include_once 'GoyCismi.php';

class Ulduz extends GoyCismi {
    private $temperatur;

    public function __construct($db_baglantisi, $cismin_adi, $cismin_kutlesi, $cismin_tempi) {

        parent::__construct($db_baglantisi, $cismin_adi, $cismin_kutlesi);
        
    
        $this->temperatur = $cismin_tempi;
    }

    public function yaddaSaxla() {
         
        $stmt = $this->db->prepare("CALL UlduzAlaveEt(?, ?, ?)");
        
        
        return $stmt->execute([
            $this->ad, 
            $this->kutle, 
            $this->temperatur
        ]);
    }
}