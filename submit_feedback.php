<?php
include 'config.php';

try {
    // Koneksi ke database menggunakan PDO
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Ambil data dari form
        $nama = $_POST['nama'];
        $pesan = $_POST['pesan'];
        $rating = $_POST['rating'];

        // Validasi sederhana
        if (!empty($nama) && !empty($pesan) && !empty($rating)) {
            // Query untuk menyimpan data
            $sql = "INSERT INTO feedback (nama, pesan, rating) VALUES (:nama, :pesan, :rating)";
            $stmt = $pdo->prepare($sql);

            // Bind parameter
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':pesan', $pesan);
            $stmt->bindParam(':rating', $rating);

            // Eksekusi query
            $stmt->execute();

            header('Location: index.php');
        } else {
            echo "Semua field harus diisi!";
        }
    }
} catch (PDOException $e) {
    die("Koneksi atau query gagal: " . $e->getMessage());
}
?>