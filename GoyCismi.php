<?php
abstract class GoyCismi {
    protected $ad;
    protected $kutle;
    protected $db;

    public function __construct($db_baglantisi, $cismin_adi, $cismin_kutlesi) {
        $this->db = $db_baglantisi;
        
        
        if(empty($cismin_adi)) {
            die("Xəta: Cismin adı boş ola bilməz.");
        }

        $this->ad = $cismin_adi;
        $this->setKutle($cismin_kutlesi);
    }

 
    public function setKutle($deyer) {
        if($deyer <= 0) {
            die("Xəta: Kütlə sıfır və ya mənfi olamaz.");
        }
        $this->kutle = $deyer;  
    }

    abstract public function yaddaSaxla();
}