<?php
require 'Hewan.php';
 
class Kucing extends Hewan
{
    public function __construct($nama, $umur)
    {
        $this->setNama($nama);
        $this->setUmur($umur);
    }
 
    public function getJenis()
    {
        return "Kucing";
    }
 
    public function getSuara()
    {
        return "Meong";
    }
}
 