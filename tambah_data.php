<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
try {
    $db = new PDO('sqlite:wisata.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Hapus data lama biar nggak numpuk jadi ratusan kalau kepencet refresh
    $db->exec("DELETE FROM destinasi");

    // Injeksi 54 Data Super Lengkap se-Sulut (termasuk Air Terjun yang lu minta)
    $query = "INSERT INTO destinasi (nama_tempat, lokasi, deskripsi, is_pantai, is_alam, is_budaya, is_pegunungan) VALUES 
    -- Wilayah Manado
    ('Taman Nasional Bunaken', 'Manado', 'Taman laut dengan keanekaragaman terumbu karang kelas dunia.', 1, 1, 0, 0),
    ('Pantai Malalayang', 'Manado', 'Pantai populer di Manado untuk bersantai dan menikmati pisang goreng.', 1, 1, 0, 0),
    ('Patung Yesus Memberkati', 'Manado', 'Monumen religius ikonik yang menghadap ke kota Manado.', 0, 0, 1, 0),
    ('Pulau Siladen', 'Manado', 'Pulau dengan taman laut yang tenang dan pasir putih, dekat Bunaken.', 1, 1, 0, 0),
    ('Pulau Manado Tua', 'Manado', 'Gunung berapi purba yang gagah berdiri di tengah laut.', 1, 1, 0, 1),
    ('Air Terjun Kima Atas', 'Manado', 'Air terjun asri dengan aliran air yang tenang di pinggiran Manado.', 0, 1, 0, 0),
    ('Klenteng Ban Hin Kiong', 'Manado', 'Klenteng tertua di Manado peninggalan abad ke-19.', 0, 0, 1, 0),
    ('Museum Negeri Sulawesi Utara', 'Manado', 'Pusat peninggalan sejarah dan budaya Minahasa.', 0, 0, 1, 0),
    ('Tugu Lilin', 'Manado', 'Monumen simbol perdamaian masyarakat Sulawesi Utara.', 0, 0, 1, 0),
    ('God Bless Park', 'Manado', 'Taman kota di pinggir pantai Boulevard Manado.', 1, 0, 1, 0),

    -- Wilayah Tomohon
    ('Danau Linow', 'Tomohon', 'Danau vulkanik yang bisa berubah warna, dikelilingi hawa sejuk.', 0, 1, 0, 1),
    ('Desa Adat Woloan', 'Tomohon', 'Desa pengrajin rumah panggung tradisional Minahasa (Wale).', 0, 0, 1, 0),
    ('Puncak Tetetana Kumelembuai', 'Tomohon', 'Titik pandang pegunungan dengan pemandangan 4 kabupaten/kota.', 0, 1, 0, 1),
    ('Gunung Mahawu', 'Tomohon', 'Gunung berapi dengan kawah yang mudah diakses, cocok untuk trekking.', 0, 1, 0, 1),
    ('Bukit Doa Mahawu', 'Tomohon', 'Wisata religi dan alam yang sangat asri di kaki gunung.', 0, 1, 1, 1),
    ('Air Terjun Tumimperas', 'Tomohon', 'Air terjun jernih dan segar di desa Pinaras.', 0, 1, 0, 1),
    ('Air Terjun Tekaan Telu', 'Tomohon', 'Air terjun tersembunyi yang eksotis di Tinoor.', 0, 1, 0, 1),
    ('Pasar Beriman Tomohon', 'Tomohon', 'Pasar tradisional ekstrim dan unik khas kuliner Minahasa.', 0, 0, 1, 0),
    ('Gunung Lokon', 'Tomohon', 'Gunung berapi aktif favorit para pendaki.', 0, 1, 0, 1),
    ('Pagoda Ekayana', 'Tomohon', 'Tempat ibadah megah dengan arsitektur menawan.', 0, 0, 1, 0),
    ('Tuur Maasering', 'Tomohon', 'Wisata alam hutan aren dan kafe kayu yang estetik.', 0, 1, 0, 1),
    ('Valentine Hills', 'Tomohon', 'Spot foto kekinian dengan latar belakang lanskap pegunungan.', 0, 1, 0, 1),

    -- Wilayah Minahasa
    ('Watu Pinawetengan', 'Minahasa', 'Batu megalitik bersejarah tempat pembagian sub-suku Minahasa.', 0, 0, 1, 0),
    ('Bukit Kasih Kanonang', 'Minahasa', 'Kawasan wisata religius dan simbol toleransi beragama.', 0, 1, 1, 1),
    ('Danau Tondano', 'Minahasa', 'Danau terluas penghasil ikan mujair, dikelilingi pegunungan.', 0, 1, 0, 1),
    ('Benteng Moraya', 'Minahasa', 'Situs sejarah dan budaya peninggalan perlawanan rakyat Minahasa.', 0, 0, 1, 0),
    ('Pantai Mahembang', 'Minahasa', 'Pantai dengan tebing karang eksotis mirip Uluwatu Bali.', 1, 1, 0, 0),
    ('Air Terjun Tincep', 'Minahasa', 'Air terjun megah dengan debit air besar di tengah hutan.', 0, 1, 0, 1),
    ('Puncak Temboan', 'Minahasa', 'Pemandangan spektakuler Danau Tondano dari atas bukit.', 0, 1, 0, 1),
    ('Gua Jepang Kawangkoan', 'Minahasa', 'Gua peninggalan masa penjajahan militer Jepang.', 0, 0, 1, 0),
    ('Pemandian Air Panas Leilem', 'Minahasa', 'Sumber air panas alami dari aktivitas vulkanik pegunungan.', 0, 1, 0, 1),
    ('Tree House Puncak Urongo', 'Minahasa', 'Spot foto rumah pohon yang langsung menghadap danau.', 0, 1, 0, 1),
    ('Astound Hill', 'Minahasa', 'Taman wisata bunga di atas bukit Tondano.', 0, 1, 0, 1),
    ('Pantai Triple M', 'Minahasa', 'Pantai indah berpasir hitam yang cocok untuk berkemah.', 1, 1, 0, 0),
    ('Camp James', 'Minahasa', 'Kawasan wisata unik bernuansa pedesaan Amerika di Remboken.', 0, 0, 1, 0),

    -- Wilayah Minahasa Utara
    ('Pantai Lihaga', 'Minahasa Utara', 'Pulau tak berpenghuni dengan pasir putih halus bak tepung.', 1, 1, 0, 0),
    ('Pantai Paal', 'Minahasa Utara', 'Pantai eksotis dengan gradasi air laut biru dan ombak besar.', 1, 1, 0, 0),
    ('Pantai Pulisan', 'Minahasa Utara', 'Pantai pasir putih dengan gua karang di pinggir laut.', 1, 1, 0, 0),
    ('Bukit Pulisan', 'Minahasa Utara', 'Padang sabana hijau yang langsung menghadap lautan lepas.', 1, 1, 0, 1),
    ('Pulau Gangga', 'Minahasa Utara', 'Resor dan taman laut eksklusif untuk turis mancanegara.', 1, 1, 0, 0),
    ('Waruga Sawangan', 'Minahasa Utara', 'Kompleks makam batu kuno peninggalan tradisi leluhur.', 0, 0, 1, 0),
    ('Kaki Dian', 'Minahasa Utara', 'Menara bercabang tujuh di kaki Gunung Klabat, spot wisata religi.', 0, 1, 1, 1),
    ('Air Terjun Tunan', 'Minahasa Utara', 'Air terjun setinggi 86 meter yang sangat sejuk.', 0, 1, 0, 1),
    ('Ekowisata Mangrove Budo', 'Minahasa Utara', 'Hutan mangrove dengan latar belakang pegunungan yang indah.', 1, 1, 0, 0),
    ('Gunung Klabat', 'Minahasa Utara', 'Gunung tertinggi di Sulawesi Utara, surga para pendaki.', 0, 1, 0, 1),

    -- Wilayah Bitung & Kepulauan
    ('Taman Nasional Tangkoko', 'Bitung', 'Hutan konservasi habitat asli satwa endemik Tarsius dan Yaki.', 0, 1, 0, 0),
    ('Selat Lembeh', 'Bitung', 'Surga muck diving dengan biota laut mikro yang sangat langka.', 1, 1, 0, 0),
    ('Monumen Trikora', 'Bitung', 'Monumen sejarah pembebasan Irian Barat di Pulau Lembeh.', 0, 0, 1, 0),
    ('Pantai Batu Putih', 'Bitung', 'Pantai unik berpasir hitam di dekat kawasan Tangkoko.', 1, 1, 0, 0),
    ('Gunung Dua Sudara', 'Bitung', 'Ikon kota Bitung yang sangat menantang untuk ditaklukkan.', 0, 1, 0, 1),
    ('Pulau Serena', 'Bitung', 'Pulau karang kecil tanpa penghuni yang airnya sangat jernih.', 1, 1, 0, 0),
    ('Pantai Tanjung Merah', 'Bitung', 'Kawasan pantai yang sering dijadikan spot perayaan adat Tulude.', 1, 0, 1, 0),
    ('Hutan Mangrove Pintu Kota', 'Bitung', 'Ekowisata pesisir yang melindungi abrasi pantai.', 1, 1, 0, 0),
    ('Pulau Mahoro', 'Sitaro', 'Pulau bak surga tersembunyi yang pernah jadi lokasi syuting internasional.', 1, 1, 0, 0)";

    $db->exec($query);

    echo "Selesai! 54 Data super lengkap wisata Sulut berhasil di-inject ke database. Mau protes apa lagi lu?";
} catch (PDOException $e) {
    echo "Error gagal total: " . $e->getMessage();
}
?>