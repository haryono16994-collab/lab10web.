<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }
    }

    /* ---------- Helper umum (prepared statement) ---------- */

    // Query mentah, hanya untuk SQL tanpa input pengguna.
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function fetchAll($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function fetchOne($sql, $types = "", $params = [])
    {
        $rows = $this->fetchAll($sql, $types, $params);
        return $rows[0] ?? null;
    }

    public function execute($sql, $types = "", $params = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($types !== "") $stmt->bind_param($types, ...$params);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /* ---------- Users (contoh dari modul) ---------- */

    public function getAllUsers()
    {
        return $this->fetchAll("SELECT id, nama, email FROM users ORDER BY id");
    }

    public function insertUser($nama, $email)
    {
        return $this->execute(
            "INSERT INTO users (nama, email) VALUES (?, ?)", "ss", [$nama, $email]
        );
    }

    public function deleteUser($id)
    {
        return $this->execute("DELETE FROM users WHERE id = ?", "i", [$id]);
    }

    /* ---------- Kategori ---------- */

    public function getAllKategori()
    {
        return $this->fetchAll("SELECT id, nama FROM kategori ORDER BY nama");
    }

    public function getKategori($id)
    {
        return $this->fetchOne("SELECT id, nama FROM kategori WHERE id = ?", "i", [$id]);
    }

    public function insertKategori($nama)
    {
        return $this->execute("INSERT INTO kategori (nama) VALUES (?)", "s", [$nama]);
    }

    public function updateKategori($id, $nama)
    {
        return $this->execute("UPDATE kategori SET nama = ? WHERE id = ?", "si", [$nama, $id]);
    }

    public function deleteKategori($id)
    {
        return $this->execute("DELETE FROM kategori WHERE id = ?", "i", [$id]);
    }

    /* ---------- Artikel ---------- */

    public function getAllArtikel()
    {
        return $this->fetchAll(
            "SELECT a.id, a.judul, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON k.id = a.kategori_id
             ORDER BY a.id DESC"
        );
    }

    public function getArtikel($id)
    {
        return $this->fetchOne(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?",
            "i", [$id]
        );
    }

    public function insertArtikel($judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)",
            "sisss", [$judul, $kategoriId, $status, $tag, $isi]
        );
    }

    public function updateArtikel($id, $judul, $kategoriId, $status, $tag, $isi)
    {
        return $this->execute(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?",
            "sisssi", [$judul, $kategoriId, $status, $tag, $isi, $id]
        );
    }

    public function deleteArtikel($id)
    {
        return $this->execute("DELETE FROM artikel WHERE id = ?", "i", [$id]);
    }

    public function close()
    {
        $this->conn->close();
    }
}
