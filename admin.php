<?php
// Wajib ada buat ngecek tiket masuk
session_start();

// Proteksi: Kalau belum login, tendang balik ke login.php!
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Hanya Admin yang boleh masuk ke sini! Member dilarang keras!
if ($_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Koneksi Database
try {
    $db = new PDO('sqlite:wisata.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database hancur lebur: " . $e->getMessage());
}

// Aksi Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

$pesan = '';

// Aksi Hapus Data (DELETE)
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_hapus = (int)$_GET['id'];
    $db->exec("DELETE FROM destinasi WHERE id = $id_hapus");
    $pesan = "<div class='alert success'>Data berhasil dibumihanguskan dari muka bumi Sulut!</div>";
}

// Aksi Tambah / Ubah Data (Form Submit)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama_tempat'];
    $lokasi = $_POST['lokasi'];
    $deskripsi = $_POST['deskripsi'];
    $detail = $_POST['detail'] ?? '';
    $google_maps = $_POST['google_maps'] ?? '';

    $foto_path = '';

if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){

    $nama_file = time() . "_" . basename($_FILES['foto']['name']);

    $foto_path = "uploads/" . $nama_file;

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        $foto_path
    );
}
    
    // Konversi checkbox jadi Vektor Matrix (1 atau 0)
    $pantai = isset($_POST['pantai']) ? 1 : 0;
    $alam = isset($_POST['alam']) ? 1 : 0;
    $budaya = isset($_POST['budaya']) ? 1 : 0;
    $gunung = isset($_POST['pegunungan']) ? 1 : 0;

    if (empty($id)) {
        // ID Kosong = INSERT DATA BARU (CREATE)
        $stmt = $db->prepare("
INSERT INTO destinasi
(
nama_tempat,
lokasi,
deskripsi,
detail,
google_maps,
foto,
is_pantai,
is_alam,
is_budaya,
is_pegunungan
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
$nama,
$lokasi,
$deskripsi,
$detail,
$google_maps,
$foto_path,
$pantai,
$alam,
$budaya,
$gunung
]); 
        $stmt->execute([$nama, $lokasi, $deskripsi, $pantai, $alam, $budaya, $gunung]);
        $pesan = "<div class='alert success'>Destinasi baru berhasil ditambahkan!</div>";
    } else {
        if(!empty($foto_path)){

    $stmt = $db->prepare("
    UPDATE destinasi SET
    nama_tempat=?,
    lokasi=?,
    deskripsi=?,
    detail=?,
    google_maps=?,
    foto=?,
    is_pantai=?,
    is_alam=?,
    is_budaya=?,
    is_pegunungan=?
    WHERE id=?
    ");

    $stmt->execute([
        $nama,
        $lokasi,
        $deskripsi,
        $detail,
        $google_maps,
        $foto_path,
        $pantai,
        $alam,
        $budaya,
        $gunung,
        $id
    ]);

} else {

    $stmt = $db->prepare("
    UPDATE destinasi SET
    nama_tempat=?,
    lokasi=?,
    deskripsi=?,
    detail=?,
    google_maps=?,
    is_pantai=?,
    is_alam=?,
    is_budaya=?,
    is_pegunungan=?
    WHERE id=?
    ");

    $stmt->execute([
        $nama,
        $lokasi,
        $deskripsi,
        $detail,
        $google_maps,
        $pantai,
        $alam,
        $budaya,
        $gunung,
        $id
    ]);
}
        $pesan = "<div class='alert success'>Perubahan data berhasil di-update!</div>";
    }
}

// Ambil Semua Data untuk ditampilkan di Tabel (READ)
$stmt = $db->query("SELECT * FROM destinasi ORDER BY id DESC");
$semua_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SulutTour</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2">
    <style>
        /* CSS Spesifik khusus buat dashboard Admin biar rapi */
        .admin-container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .admin-header { display: flex; justify-content: space-between; align-items: center; background: var(--surface); padding: 20px; border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; border: 1px solid var(--border);}
        .btn-logout { background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; }
        .btn-logout:hover { background: #c0392b; }
        .form-panel { background: var(--surface); padding: 25px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 30px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group label { font-weight: bold; display: block; margin-bottom: 5px; color: var(--text-main); }
        .form-group input[type="text"], .form-group textarea { width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 6px; font-size: 1rem;}
        .form-group textarea { resize: vertical; height: 100px; }
        .checkbox-inline { display: flex; gap: 15px; margin-top: 10px; flex-wrap: wrap;}
        .checkbox-inline label { font-weight: normal; cursor: pointer; }
        .btn-action { background: var(--accent); color: white; padding: 12px 20px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; margin-top: 20px; font-size: 16px; transition: 0.2s;}
        .btn-action:hover { opacity: 0.9; }
        table { width: 100%; border-collapse: collapse; background: var(--surface); border-radius: 12px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border: 1px solid var(--border); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid var(--border); font-size: 0.95rem; }
        th { background: var(--primary); color: white; }
        tr:hover { background-color: #f8fafc; }
        .btn-edit { background: #f39c12; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; margin-right: 5px; cursor: pointer; border: none;}
        .btn-delete { background: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center; }
        .alert.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h2>⚙️ Dashboard Admin SulutTour</h2>
            <div>
                <a href="index.php" target="_blank" style="margin-right:15px; color:var(--primary); font-weight:bold; text-decoration:none;">Lihat Halaman User &rarr;</a>
                <a href="admin.php?action=logout" class="btn-logout" onclick="return confirm('Yakin mau kabur dari kerjaan?')">Logout</a>
            </div>
        </div>

        <?= $pesan ?>


        <div class="form-panel">
            <h3 id="form-title" style="margin-bottom: 20px; color: var(--primary);">➕ Tambah Destinasi Baru</h3>
            <form method="POST" action="admin.php" enctype="multipart/form-data">
                <input type="hidden" name="id" id="id_destinasi">
                
                <td>
                <?php if(!empty($row['foto'])): ?>
                <img src="<?= $row['foto'] ?>"
                  style="width:80px;height:60px;object-fit:cover;border-radius:6px;">
                <?php endif; ?>
                </td>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Tempat Wisata</label>
                        <input type="text" name="nama_tempat" id="nama_tempat" required>
                    </div>
                    <div class="form-group">
                        <label>Lokasi (Kabupaten/Kota)</label>
                        <input type="text" name="lokasi" id="lokasi" required>
                    </div>
                </div>
                
                <div class="form-group" style="margin-top: 15px;">
                    <label>Deskripsi Kearifan Lokal</label>
                    <textarea name="deskripsi" id="deskripsi" required></textarea>
                    <div class="form-group" style="margin-top:15px;">
                        <label>Detail Wisata Lengkap</label>
                        <textarea name="detail" id="detail"></textarea>
                    </div>

                    <div class="form-group" style="margin-top:15px;">
                        <label>Link Google Maps</label>
                        <input type="text" name="google_maps" id="google_maps">
                    </div>

                    <div class="form-group" style="margin-top:15px;">
                        <label>Foto Wisata</label>
                        <input type="file" name="foto" accept="image/*">
                    </div>
            

                <div class="form-group" style="margin-top: 15px;">
                    <label>Vektor Kategori (Tentukan Vektornya!)</label>
                    <div class="checkbox-inline">
                        <label><input type="checkbox" name="pantai" id="is_pantai" value="1"> 🌊 Pantai / Laut</label>
                        <label><input type="checkbox" name="alam" id="is_alam" value="1"> 🍃 Alam Terbuka</label>
                        <label><input type="checkbox" name="budaya" id="is_budaya" value="1"> 🗿 Budaya / Sejarah</label>
                        <label><input type="checkbox" name="pegunungan" id="is_pegunungan" value="1"> ⛰️ Pegunungan</label>
                    </div>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn-action" id="btn-submit">Simpan Data</button>
                    <button type="button" class="btn-action" style="background:#95a5a6; display:none;" id="btn-cancel" onclick="resetForm()">Batal Edit</button>
                </div>
            </form>
        </div>

        <h3 style="margin-top:25px; margin-bottom:15px;">
                Daftar Destinasi (Total: <?= count($semua_data) ?> Data Vektor)
        </h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Tempat</th>
                    <th>Lokasi</th>
                    <th>Vektor Atribut</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semua_data as $row): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><strong><?= htmlspecialchars($row['nama_tempat']) ?></strong></td>
                        <td><?= htmlspecialchars($row['lokasi']) ?></td>
                        <td>
                            <?= $row['is_pantai'] ? '<span title="Pantai">🌊</span>' : '' ?>
                            <?= $row['is_alam'] ? '<span title="Alam">🍃</span>' : '' ?>
                            <?= $row['is_budaya'] ? '<span title="Budaya">🗿</span>' : '' ?>
                            <?= $row['is_pegunungan'] ? '<span title="Pegunungan">⛰️</span>' : '' ?>
                        </td>
                        <td>
                            <button class="btn-edit" onclick="editData(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['nama_tempat'])) ?>', '<?= htmlspecialchars(addslashes($row['lokasi'])) ?>', '<?= htmlspecialchars(addslashes(str_replace(array("\r", "\n"), '', $row['deskripsi']))) ?>', <?= $row['is_pantai'] ?>, <?= $row['is_alam'] ?>, <?= $row['is_budaya'] ?>, <?= $row['is_pegunungan'] ?>)">Edit</button>
                            
                            <a href="admin.php?action=delete&id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Woi! Yakin hapus data <?= htmlspecialchars(addslashes($row['nama_tempat'])) ?>? Ini nggak bisa di-undo lho!')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script>
        function editData(id, nama, lokasi, deskripsi, pantai, alam, budaya, gunung) {
            document.getElementById('form-title').innerHTML = '✏️ Edit Destinasi: <span style="color:#e74c3c;">' + nama + '</span>';
            document.getElementById('id_destinasi').value = id;
            document.getElementById('nama_tempat').value = nama;
            document.getElementById('lokasi').value = lokasi;
            document.getElementById('deskripsi').value = deskripsi;
            
            document.getElementById('is_pantai').checked = (pantai == 1);
            document.getElementById('is_alam').checked = (alam == 1);
            document.getElementById('is_budaya').checked = (budaya == 1);
            document.getElementById('is_pegunungan').checked = (gunung == 1);
            
            document.getElementById('btn-submit').innerHTML = 'Update Vektor Data';
            document.getElementById('btn-submit').style.background = '#f39c12';
            document.getElementById('btn-cancel').style.display = 'block';
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function resetForm() {
            document.getElementById('form-title').innerHTML = '➕ Tambah Destinasi Baru';
            document.getElementById('id_destinasi').value = '';
            document.getElementById('nama_tempat').value = '';
            document.getElementById('lokasi').value = '';
            document.getElementById('deskripsi').value = '';
            
            document.getElementById('is_pantai').checked = false;
            document.getElementById('is_alam').checked = false;
            document.getElementById('is_budaya').checked = false;
            document.getElementById('is_pegunungan').checked = false;
            
            document.getElementById('btn-submit').innerHTML = 'Simpan Data';
            document.getElementById('btn-submit').style.background = 'var(--accent)';
            document.getElementById('btn-cancel').style.display = 'none';
        }
    </script>
</body>
</html>