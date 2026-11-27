<?php
require 'Hewan.php';
 
class Anjing extends Hewan
{
    public function __construct($nama, $umur)
    {
        $this->setNama($nama);
        $this->setUmur($umur);
    }
 
    public function getJenis()
    {
        return "Anjing";
    }
 
    public function getSuara()
    {
        return "Guk guk";
    }
}
 