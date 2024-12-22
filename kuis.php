<?php
$title = "BFS - Kuis"; 
include 'config.php';

if (!isset($_SESSION['nama'])) {
    header("Location: loginpage.php");
    exit();
}

// Ambil data pertanyaan dari database
$sql = "SELECT id, ilustrasi_soal, pertanyaan, tipe_soal, pilihan_a, pilihan_b, pilihan_c, pilihan_d 
        FROM pertanyaan ORDER BY id";
$result = $conn->query($sql);

$questions = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}

$totalQuestions = count($questions);

// Ambil parameter `page` dari URL
$step = isset($_GET['page']) ? (int)$_GET['page'] : 0;

if (!isset($_SESSION['answers'])) {
    $_SESSION['answers'] = array_fill(0, $totalQuestions, '');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['answer'])) {
        // Simpan jawaban untuk pertanyaan saat ini
        $_SESSION['answers'][$step - 1] = $_POST['answer'];
    }

    if (isset($_POST['next'])) {
        // Pindah ke pertanyaan berikutnya
        header("Location: kuis.php?page=" . ($step + 1));
        exit();
    } elseif (isset($_POST['prev'])) {
        // Kembali ke pertanyaan sebelumnya
        header("Location: kuis.php?page=" . ($step - 1));
        exit();
    } elseif (isset($_POST['submit'])) {
        // Persiapkan data untuk penyimpanan
        $answers = $_SESSION['answers']; // Semua jawaban pengguna
        $id_user = $_SESSION['id_user']; // Ambil ID pengguna dari sesi
        $nama_user = $_SESSION['nama']; // Nama pengguna

        // Persiapkan query untuk menyimpan semua jawaban dalam satu baris
        $stmt = $conn->prepare("INSERT INTO jawaban 
            (id_user, nama, jawaban1, jawaban2, jawaban3, jawaban4, jawaban5, jawaban6, jawaban7, jawaban8, jawaban9, jawaban10) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Bind parameter untuk setiap jawaban
        $stmt->bind_param(
            "isssssssssss", 
            $id_user, 
            $nama_user, 
            $answers[0], $answers[1], $answers[2], $answers[3], $answers[4], 
            $answers[5], $answers[6], $answers[7], $answers[8], $answers[9]
        );

        // Eksekusi pernyataan
        if ($stmt->execute()) {
            // Jika berhasil, hapus sesi jawaban
            unset($_SESSION['answers']);
            header("Location: index.php"); // Redirect ke halaman selesai
            exit();
        } else {
            // Jika gagal, tampilkan error
            echo "Terjadi kesalahan: " . $stmt->error;
        }

        $stmt->close(); // Tutup statement
    }
}


include 'header.php';
?>

<section class="questioner pv">
    <div class="questioner-wrap container">
        <form class="quiz-content" method="post" action="">
            <div class="quiz-content-wrap">
                <?php if ($step == 0) : ?>
                    <div class="container fade-in top">
                        <p class="quiz-text">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>! Klik "Selanjutnya" untuk memulai kuis.</p>
                    </div>
                <?php elseif ($step > 0 && $step <= $totalQuestions) : ?>
                    <?php
                    $currentQuestion = $questions[$step - 1];
                    ?>
                    <p class="quiz-text fade-in bottom"><?php echo ($step) . ". " . htmlspecialchars($currentQuestion['pertanyaan']); ?></p>
                    
                    <?php if (!empty($currentQuestion['ilustrasi_soal'])) : ?>
    <div class="ilustrasisoal-wrap">
        <img class="ilustrasisoal fade-in bottom" src="<?php echo htmlspecialchars($currentQuestion['ilustrasi_soal']); ?>" alt="Ilustrasi Soal">
    </div>
<?php endif; ?>


                    <?php if ($currentQuestion['tipe_soal'] == 'pilihan_ganda') : ?>
                        <!-- pilihan ganda -->
                        <div class="container answer fade-in bottom">
                            <?php foreach (['a', 'b', 'c', 'd'] as $option) : ?>
                                <label class="fade-in bottom">
                                    <input type="radio" name="answer" value="<?php echo strtoupper($option); ?>" required <?php echo isset($_SESSION['answers'][$step - 1]) && $_SESSION['answers'][$step - 1] == strtoupper($option) ? 'checked' : ''; ?>>
                                    <?php echo htmlspecialchars($currentQuestion['pilihan_' . $option]); ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php elseif ($currentQuestion['tipe_soal'] == 'essay') : ?>
                        <!-- soal essay -->
                        <textarea name="answer" rows="5" class="quiz-input fade-in bottom" placeholder="Tuliskan jawaban Anda di sini..." required><?php echo htmlspecialchars($_SESSION['answers'][$step - 1] ?? ''); ?></textarea>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- progress button -->
                <div class="quiz-btn">
                    <?php if ($step > 0) : ?>
                        <button type="submit" class="btn fade-in bottom" name="prev">Sebelumnya</button>
                    <?php endif; ?>

                    <?php if ($step < $totalQuestions) : ?>
                        <button type="submit" class="btn fade-in bottom" name="next">Selanjutnya</button>
                    <?php else : ?>
                        <button type="submit" class="btn fade-in bottom" name="submit">Kirim</button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>
