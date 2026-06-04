<?php
namespace App\Controllers;

use PDO;
use PDOException;
use App\Models\SepatuSport;
use App\Models\SepatuCasual;

class SepatuController {
    private $db;

    public function __construct($databaseConnection) {
        $this->db = $databaseConnection;
    }

    // ==========================================
    // 1. CREATE: TAMBAH SEPATU SPORT
    // ==========================================
    public function tambahSepatuSport($merk, $model, $harga, $stok, $olahraga, $sol) {
        try {
            $this->db->beginTransaction();
            $query = "INSERT INTO sepatu (merk, nama_model, harga, stok, tipe_sepatu) VALUES (:merk, :model, :harga, :stok, 'sport')";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':merk' => $merk, ':model' => $model, ':harga' => $harga, ':stok' => $stok]);

            $id = $this->db->lastInsertId();
            $querySport = "INSERT INTO sepatu_sport (id_sepatu, jenis_olahraga, teknologi_sol) VALUES (:id, :olahraga, :sol)";
            $stmtSport = $this->db->prepare($querySport);
            $stmtSport->execute([':id' => $id, ':olahraga' => $olahraga, ':sol' => $sol]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // ==========================================
    // 2. CREATE: TAMBAH SEPATU CASUAL
    // ==========================================
    public function tambahSepatuCasual($merk, $model, $harga, $stok, $bahan, $tali) {
        try {
            $this->db->beginTransaction();
            $query = "INSERT INTO sepatu (merk, nama_model, harga, stok, tipe_sepatu) VALUES (:merk, :model, :harga, :stok, 'casual')";
            $stmt = $this->db->prepare($query);
            $stmt->execute([':merk' => $merk, ':model' => $model, ':harga' => $harga, ':stok' => $stok]);

            $id = $this->db->lastInsertId();
            $queryCasual = "INSERT INTO sepatu_casual (id_sepatu, bahan_utama, tipe_tali) VALUES (:id, :bahan, :tali)";
            $stmtCasual = $this->db->prepare($queryCasual);
            $stmtCasual->execute([':id' => $id, ':bahan' => $bahan, ':tali' => $tali]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            $this->db->rollBack();
            return false;
        }
    }

    // ==========================================
    // 3. READ: AMBIL SEPATU SPORT + FITUR CARI
    // ==========================================
    public function ambilSemuaSepatuSport($keyword = null) {
        $data = [];
        try {
            $query = "SELECT * FROM sepatu s INNER JOIN sepatu_sport sp ON s.id = sp.id_sepatu";
            if ($keyword) {
                $query .= " WHERE s.merk LIKE :keyword OR s.nama_model LIKE :keyword";
            }
            $stmt = $this->db->prepare($query);
            if ($keyword) {
                $stmt->execute([':keyword' => '%' . $keyword . '%']);
            } else {
                $stmt->execute();
            }
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data[] = new SepatuSport($row['id'], $row['merk'], $row['nama_model'], $row['harga'], $row['stok'], $row['jenis_olahraga'], $row['teknologi_sol']);
            }
        } catch (PDOException $e) {
            echo "Gagal mengambil data: " . $e->getMessage();
        }
        return $data;
    }

    // ==========================================
    // 4. READ: AMBIL SEPATU CASUAL + FITUR CARI
    // ==========================================
    public function ambilSemuaSepatuCasual($keyword = null) {
        $data = [];
        try {
            $query = "SELECT * FROM sepatu s INNER JOIN sepatu_casual sc ON s.id = sc.id_sepatu";
            if ($keyword) {
                $query .= " WHERE s.merk LIKE :keyword OR s.nama_model LIKE :keyword";
            }
            $stmt = $this->db->prepare($query);
            if ($keyword) {
                $stmt->execute([':keyword' => '%' . $keyword . '%']);
            } else {
                $stmt->execute();
            }
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $data[] = new SepatuCasual($row['id'], $row['merk'], $row['nama_model'], $row['harga'], $row['stok'], $row['bahan_utama'], $row['tipe_tali']);
            }
        } catch (PDOException $e) {
            echo "Gagal mengambil data: " . $e->getMessage();
        }
        return $data;
    }

    // ==========================================
    // 5. DELETE: HAPUS PRODUK SEPATU
    // ==========================================
    public function hapusSepatu($id) {
        $query = "DELETE FROM sepatu WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    // 6. TRANSACTION: CUSTOMER BELI SEPATU
    // ==========================================
    public function buatPesanan($idUser, $idSepatu) {
        try {
            $query = "INSERT INTO pesanan (id_user, id_sepatu) VALUES (:id_user, :id_sepatu)";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([':id_user' => $idUser, ':id_sepatu' => $idSepatu]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // ==========================================
    // 7. READ: ADMIN MELIHAT LOG TRANSAKSI
    // ==========================================
    public function ambilSemuaPesanan() {
        try {
            $query = "SELECT p.id as id_order, u.username, s.merk, s.nama_model, s.harga, p.tanggal_order, p.status_order 
                      FROM pesanan p
                      INNER JOIN users u ON p.id_user = u.id
                      INNER JOIN sepatu s ON p.id_sepatu = s.id
                      ORDER BY p.tanggal_order DESC";
            $stmt = $this->db->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}