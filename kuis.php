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
        $_SESSION['answers'][$step - 1] = $_POST['answer'];
    }

    if (isset($_POST['next'])) {
        header("Location: kuis.php?page=" . ($step + 1));
        exit();
    } elseif (isset($_POST['prev'])) {
        header("Location: kuis.php?page=" . ($step - 1));
        exit();
    } elseif (isset($_POST['submit'])) {
        // Simpan jawaban ke database
        $id_user = $_SESSION['id_user']; // ID pengguna yang login
        $answers = $_SESSION['answers'];

        foreach ($questions as $index => $question) {
            $id_soal = $question['id'];
            $jawaban = $answers[$index];

            $stmt = $conn->prepare("INSERT INTO jawaban (id_user, id_soal, jawaban) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $id_user, $id_soal, $jawaban);
            $stmt->execute();
        }

        unset($_SESSION['answers']);
        header("Location: index.php");
        exit();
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
