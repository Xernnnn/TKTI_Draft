<?php

// Wajib ditaruh paling atas buat memulai sesi sistem
session_start();

// Proteksi halaman: Kalau belum login, tendang balik ke login.php!
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Aksi Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

>>>>>>> a48e53cf527a515e1239b07d21f7631190b8a7b4
// ==========================================
// BACKEND: CORE MACHINE LEARNING LOGIC (PHP)
// ==========================================

if (isset($_GET['reset'])) {

    unset($_SESSION['hasil_rekomendasi']);
    unset($_SESSION['preferensi_user']);
    unset($_SESSION['sudah_submit']);

    header("Location: index.php");
    exit;
}


function hitung_cosine_similarity($vektorA, $vektorB) {
    $dot_product = 0;
    $magA = 0;
    $magB = 0;

    for ($i = 0; $i < count($vektorA); $i++) {
        $dot_product += $vektorA[$i] * $vektorB[$i];
        $magA += pow($vektorA[$i], 2);
        $magB += pow($vektorB[$i], 2);
    }

    $magA = sqrt($magA);
    $magB = sqrt($magB);

    if ($magA * $magB == 0) {
        return 0;
    }

    return $dot_product / ($magA * $magB);
}

$hasil_rekomendasi = $_SESSION['hasil_rekomendasi'] ?? [];
$preferensi_user = $_SESSION['preferensi_user'] ?? [];
$sudah_submit = $_SESSION['sudah_submit'] ?? false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // RESET HASIL LAMA AGAR TIDAK MENUMPUK
    $hasil_rekomendasi = [];

    $sudah_submit = true;

    $pref_pantai = isset($_POST['pantai']) ? 1 : 0;
    $pref_alam = isset($_POST['alam']) ? 1 : 0;
    $pref_budaya = isset($_POST['budaya']) ? 1 : 0;
    $pref_pegunungan = isset($_POST['pegunungan']) ? 1 : 0;

    $vektor_user = [
        $pref_pantai,
        $pref_alam,
        $pref_budaya,
        $pref_pegunungan
    ];

    $preferensi_user = $vektor_user;

    try {

        $db = new PDO('sqlite:wisata.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $db->query("SELECT * FROM destinasi");
        $semua_destinasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($semua_destinasi as $destinasi) {

            $vektor_destinasi = [
                $destinasi['is_pantai'],
                $destinasi['is_alam'],
                $destinasi['is_budaya'],
                $destinasi['is_pegunungan']
            ];

            $nilai_similarity = hitung_cosine_similarity(
                $vektor_user,
                $vektor_destinasi
            );

            if ($nilai_similarity > 0) {

                $badges = [];

                if ($destinasi['is_pantai']) {
                    $badges[] = 'Pantai';
                }

                if ($destinasi['is_alam']) {
                    $badges[] = 'Alam';
                }

                if ($destinasi['is_budaya']) {
                    $badges[] = 'Budaya';
                }

                if ($destinasi['is_pegunungan']) {
                    $badges[] = 'Pegunungan';
                }

                $hasil_rekomendasi[] = [
                    'id' => $destinasi['id'],
                    'nama_tempat' => $destinasi['nama_tempat'],
                    'lokasi' => $destinasi['lokasi'],
                    'deskripsi' => $destinasi['deskripsi'],
                    'detail' => $destinasi['detail'] ?? '',
                    'foto' => $destinasi['foto'] ?? '',
                    'google_maps' => $destinasi['google_maps'] ?? '',
                    'badges' => $badges,
                    'skor' => round($nilai_similarity * 100, 1)
                ];
            }
        }

        // Urutkan skor tertinggi
        usort($hasil_rekomendasi, function($a, $b) {
            return $b['skor'] <=> $a['skor'];
        });

        // Simpan ke Session agar tetap ada saat kembali dari detail.php
        $_SESSION['hasil_rekomendasi'] = $hasil_rekomendasi;
        $_SESSION['preferensi_user'] = $preferensi_user;
        $_SESSION['sudah_submit'] = true;

        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SulutTour - AI Recommender System</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<header>
    <h1>SulutTour - Smart Recommender</h1>
    <p>Sistem Rekomendasi Destinasi Wisata Sulawesi Utara Berbasis Kecerdasan Buatan</p>
    <div class="badge-system">Algoritma: Content-Based Filtering & Cosine Similarity Vektor</div>
    
    <div style="margin-top: 20px; display: flex; justify-content: center; gap: 15px; align-items: center;">
        <span style="color: #93c5fd; font-size: 0.9rem;">Masuk sebagai: <strong><?= ucfirst(htmlspecialchars($_SESSION['user_role'])) ?></strong></span>
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
            <a href="admin.php" style="color: white; background: var(--accent); padding: 6px 12px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; font-weight: bold;">⚙️ Dashboard Admin</a>
        <?php endif; ?>
        <a href="index.php?action=logout" style="color: white; background: #e74c3c; padding: 6px 12px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; font-weight: bold;" onclick="return confirm('Yakin ingin logout?')">🚪 Logout</a>
    </div>
</header>

<main>
    <section class="panel-sidebar">
        <div class="panel-title">🎯 Parameter Minat</div>
        <form method="POST" action="">
            <div class="checkbox-group">
                <label class="checkbox-card">
                    <input type="checkbox" name="pantai" value="1" <?= isset($_POST['pantai']) ? 'checked' : '' ?>>
                    <span>🌊 Pantai / Wisata Bahari</span>
                </label>
                <label class="checkbox-card">
                    <input type="checkbox" name="alam" value="1" <?= isset($_POST['alam']) ? 'checked' : '' ?>>
                    <span>🍃 Alam Terbuka / Asri</span>
                </label>
                <label class="checkbox-card">
                    <input type="checkbox" name="budaya" value="1" <?= isset($_POST['budaya']) ? 'checked' : '' ?>>
                    <span>🗿 Sejarah & Kebudayaan</span>
                </label>
                <label class="checkbox-card">
                    <input type="checkbox" name="pegunungan" value="1" <?= isset($_POST['pegunungan']) ? 'checked' : '' ?>>
                    <span>⛰️ Dataran Tinggi / Gunung</span>
                </label>
            </div>
            <button type="submit" class="btn-submit">Hitung Vektor Kemiripan</button>
            <a href="index.php?reset=1" class="btn-reset">
            🔄 Reset Pencarian
            </a>
        </form>
    </section>

    <section class="dashboard-results">
        <?php if ($sudah_submit): ?>
            <?php if (empty(array_filter($preferensi_user))): ?>
                <div class="empty-state">
                    <div style="font-size:3rem; margin-bottom:10px;">⚠️</div>
                    <h3>Gagal Memproses Vektor</h3>
                    <p style="margin-top:8px;">Lu harus memilih minimal satu preferensi minat di panel sebelah kiri untuk memicu perkalian matriks.</p>
                </div>
            <?php elseif (count($hasil_rekomendasi) > 0): ?>
                

<?php

$daftar_kota = [];

foreach ($hasil_rekomendasi as $item) {

    $kota = trim($item['lokasi']);

    if (!empty($kota)) {
        $daftar_kota[] = $kota;
    }
}

$daftar_kota = array_unique($daftar_kota);
sort($daftar_kota);

?>

                <div class="search-filter-wrapper">

    <span style="font-size:1.1rem;">🔍</span>

    <input type="text"
           id="liveSearch"
           class="search-input"
           placeholder="Cari nama wisata...">

    <select id="filterKota" class="search-input">

        <option value="">Semua Kota</option>

        <?php foreach($daftar_kota as $kota): ?>

            <option value="<?= strtolower($kota) ?>">
                <?= htmlspecialchars($kota) ?>
            </option>

        <?php endforeach; ?>

    </select>

    <span id="cardCounter"
          style="font-size:0.85rem;font-weight:700;background:var(--primary);color:white;padding:4px 10px;border-radius:20px;">
        <?= count($hasil_rekomendasi) ?> Ditemukan
    </span>

</div>

                <div class="grid-cards" id="wisataGrid">
                    <?php foreach ($hasil_rekomendasi as $item): ?>

<div class="card-wisata"
     data-nama="<?= strtolower($item['nama_tempat']) ?>"
     data-lokasi="<?= strtolower($item['lokasi']) ?>"
     data-kota="<?= strtolower($item['lokasi']) ?>">

    <?php if(!empty($item['foto'])): ?>
        <img src="<?= htmlspecialchars($item['foto']) ?>"
             alt="<?= htmlspecialchars($item['nama_tempat']) ?>"
             class="wisata-image">
    <?php else: ?>
        <img src="https://via.placeholder.com/500x300?text=No+Image"
             class="wisata-image">
    <?php endif; ?>

    <div class="card-content">

        <div class="card-header">

            <div class="card-title">
                <?= htmlspecialchars($item['nama_tempat']) ?>
            </div>

            <?php
            $score_class = 'score-low';

            if ($item['skor'] >= 80) {
                $score_class = 'score-high';
            } elseif ($item['skor'] >= 50) {
                $score_class = 'score-medium';
            }
            ?>

            <div class="score-badge <?= $score_class ?>">
                ⚡ Sim: <?= $item['skor'] ?>%
            </div>

        </div>

        <div class="card-meta">
            📍 <?= htmlspecialchars($item['lokasi']) ?>
        </div>

        <p class="card-desc">
            <?= htmlspecialchars($item['deskripsi']) ?>
        </p>

        <div class="tag-container">

            <?php foreach ($item['badges'] as $badge): ?>
                <span class="tag">#<?= $badge ?></span>
            <?php endforeach; ?>

        </div>

        <div class="card-actions">

            <a href="detail.php?id=<?= $item['id'] ?>"
               class="btn-detail">
                👁 Lihat Detail
            </a>

        </div>

    </div>

</div>

<?php endforeach; ?>
=======
                        <div class="card-wisata" data-nama="<?= strtolower($item['nama_tempat']) ?>" data-lokasi="<?= strtolower($item['lokasi']) ?>">
                            <div>
                                <div class="card-header">
                                    <div class="card-title"><?= htmlspecialchars($item['nama_tempat']) ?></div>
                                    <?php 
                                    $score_class = 'score-low';
                                    if ($item['skor'] >= 80) {
                                        $score_class = 'score-high';
                                    } elseif ($item['skor'] >= 50) {
                                        $score_class = 'score-medium';
                                    }
                                    ?>
                                    <div class="score-badge <?= $score_class ?>">
                                        ⚡ Sim: <?= $item['skor'] ?>%
                                    </div>
                                </div>
                                <div class="card-meta">📍 Kab/Kota: <?= htmlspecialchars($item['lokasi']) ?></div>
                                <p class="card-desc"><?= htmlspecialchars($item['deskripsi']) ?></p>
                            </div>
                            <div class="tag-container">
                                <?php foreach ($item['badges'] as $badge): ?>
                                    <span class="tag">#<?= $badge ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
>>>>>>> a48e53cf527a515e1239b07d21f7631190b8a7b4
                </div>

            <?php else: ?>
                <div class="empty-state">
                    <div style="font-size:3rem; margin-bottom:10px;">📭</div>
                    <h3>Tidak Ada Kecocokan Vektor</h3>
                    <p style="margin-top:8px;">Vektor preferensi Anda menghasilkan skor kemiripan 0 terhadap seluruh dataset kami.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="empty-state">
                <div style="font-size:3.5rem; margin-bottom:15px; color: var(--primary-light);">🤖</div>
                <h3>Sistem AI Siap Digunakan</h3>
                <p style="margin-top:8px; max-width:500px; margin-left:auto; margin-right:auto;">Pilih kombinasi minat Anda di sidebar kiri, lalu klik tombol hitung. Algoritma akan melakukan normalisasi koordinat objek dan menampilkan rekomendasi terakurat secara instan.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer>
    <p>&copy; 2026 Proyek Kelompok 3 - Kelas D. Teknik Informatika, Universitas Sam Ratulangi.</p>
</footer>

<script src="assets/js/apk.js"></script>

</body>
</html>