<?php

$db = new PDO('sqlite:wisata.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id = $_GET['id'] ?? 0;

$stmt = $db->prepare("SELECT * FROM destinasi WHERE id=?");
$stmt->execute([$id]);

$wisata = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$wisata){
    die("Data wisata tidak ditemukan");
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($wisata['nama_tempat']) ?></title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e0f2fe,#f8fafc);
    min-height:100vh;
    padding:30px;
}

.container{
    max-width:1100px;
    margin:auto;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
}

.hero{
    position:relative;
}

.cover{
    width:100%;
    height:500px;
    object-fit:cover;
}

.overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(
        to top,
        rgba(0,0,0,.8),
        rgba(0,0,0,.2),
        transparent
    );
}

.hero-content{
    position:absolute;
    bottom:30px;
    left:30px;
    color:white;
}

.hero-content h1{
    font-size:3rem;
    margin-bottom:10px;
}

.hero-content p{
    font-size:1.1rem;
    opacity:.9;
}

.content{
    padding:35px;
}

.info-box{
    display:flex;
    align-items:center;
    gap:10px;
    background:#eff6ff;
    border-left:5px solid #2563eb;
    padding:15px;
    border-radius:10px;
    margin-bottom:25px;
}

.section{
    margin-bottom:30px;
}

.section h2{
    margin-bottom:15px;
    color:#1e293b;
}

.section p{
    line-height:1.8;
    color:#475569;
}

.button-group{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-top:30px;
}

.btn{
    text-decoration:none;
    padding:14px 24px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.btn-maps{
    background:#16a34a;
    color:white;
}

.btn-maps:hover{
    transform:translateY(-2px);
}

.btn-back{
    background:#64748b;
    color:white;
}

.btn-back:hover{
    transform:translateY(-2px);
}

.badge{
    display:inline-block;
    padding:8px 14px;
    border-radius:50px;
    background:#dbeafe;
    color:#1d4ed8;
    font-size:.85rem;
    font-weight:600;
    margin-right:8px;
    margin-bottom:8px;
}

</style>
</head>

<body>

<div class="container">

    <div class="hero">

        <?php if(!empty($wisata['foto'])): ?>
            <img src="<?= htmlspecialchars($wisata['foto']) ?>"
                 class="cover">
        <?php endif; ?>

        <div class="overlay"></div>

        <div class="hero-content">
            <h1><?= htmlspecialchars($wisata['nama_tempat']) ?></h1>
            <p>📍 <?= htmlspecialchars($wisata['lokasi']) ?></p>
        </div>

    </div>

    <div class="content">

        <div class="info-box">
            <strong>📍 Lokasi :</strong>
            <?= htmlspecialchars($wisata['lokasi']) ?>
        </div>

        <div class="section">
            <h2>Tentang Destinasi</h2>
            <p>
                <?= nl2br(htmlspecialchars($wisata['deskripsi'])) ?>
            </p>
        </div>

        <div class="section">
            <h2>Informasi Lengkap</h2>
            <p>
                <?= nl2br(htmlspecialchars($wisata['detail'])) ?>
            </p>
        </div>

        <div class="section">
            <h2>Kategori Wisata</h2>

            <?php if($wisata['is_pantai']) : ?>
                <span class="badge">🌊 Pantai</span>
            <?php endif; ?>

            <?php if($wisata['is_alam']) : ?>
                <span class="badge">🍃 Alam</span>
            <?php endif; ?>

            <?php if($wisata['is_budaya']) : ?>
                <span class="badge">🏛️ Budaya</span>
            <?php endif; ?>

            <?php if($wisata['is_pegunungan']) : ?>
                <span class="badge">⛰️ Pegunungan</span>
            <?php endif; ?>
        </div>

        <div class="button-group">

            <?php if(!empty($wisata['google_maps'])): ?>
                <a href="<?= htmlspecialchars($wisata['google_maps']) ?>"
                   target="_blank"
                   class="btn btn-maps">
                    📍 Buka Google Maps
                </a>
            <?php endif; ?>

            <a href="index.php" class="btn btn-back">
            ← Kembali
            </a>

        </div>

    </div>

</div>

</body>
</html>