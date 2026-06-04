<?php
// PASTIKAN NAMESPACE INI TERTULIS DENGAN BENAR
namespace App\Database;

use PDO;
use PDOException;

class Database {
    private $host = "localhost";
    private $port = "3306"; 
    private $db_name = "db_toko_sepatu"; // Database toko sepatu baru kamu
    private $username = "root"; 
    private $password = ""; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi database retail gagal: " . $exception->getMessage();
        }
        return $this->conn;
    }
}