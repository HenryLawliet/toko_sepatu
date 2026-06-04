<?php
// 1. Kunci utamanya: Wajib ada 's' di belakang kata Models
namespace App\Models;

// 2. Karena ini PBO, kita turunkan sifat dari parent class Sepatu
class SepatuSport extends Sepatu {
    private $jenisOlahraga;
    private $teknologiSol;

    public function __construct($id, $merk, $namaModel, $harga, $stok, $jenisOlahraga, $teknologiSol) {
        // Melemparkan data ke constructor milik Sepatu.php
        parent::__construct($id, $merk, $namaModel, $harga, $stok);
        $this->jenisOlahraga = $jenisOlahraga;
        $this->teknologiSol = $teknologiSol;
    }

    // Metode Getter Enkapsulasi
    public function getJenisOlahraga() { return $this->jenisOlahraga; }
    public function getTeknologiSol() { return $this->teknologiSol; }
}