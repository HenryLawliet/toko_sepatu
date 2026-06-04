<?php
namespace App\Models;

class Sepatu {
    protected $id;
    protected $merk;
    protected $namaModel;
    protected $harga;
    protected $stok;

    public function __construct($id, $merk, $namaModel, $harga, $stok) {
        $this->id = $id;
        $this->merk = $merk;
        $this->namaModel = $namaModel;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function getId() { return $this->id; }
    public function getMerk() { return $this->merk; }
    public function getNamaModel() { return $this->namaModel; }
    public function getHarga() { return $this->harga; }
    public function getStok() { return $this->stok; }
}