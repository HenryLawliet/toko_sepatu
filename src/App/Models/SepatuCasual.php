<?php
namespace App\Models;

class SepatuCasual extends Sepatu {
    private $bahanUtama;
    private $tipeTali;

    public function __construct($id, $merk, $namaModel, $harga, $stok, $bahanUtama, $tipeTali) {
        parent::__construct($id, $merk, $namaModel, $harga, $stok);
        $this->bahanUtama = $bahanUtama;
        $this->tipeTali = $tipeTali;
    }

    // Metode Getter Enkapsulasi
    public function getBahanUtama() { return $this->bahanUtama; }
    public function getTipeTali() { return $this->tipeTali; }
}