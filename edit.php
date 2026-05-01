<?php 
require_once 'database.php';
$db = new Database();

// 1. Validasi ID: Mengambil ID dari URL (edit.php?id=...)[cite: 2]
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id     = (int) $_GET['id'];
$produk = $db->getProduk($id); // Mengambil data produk berdasarkan ID[cite: 1, 2]

// 2. Jika data tidak ditemukan di database, balikkan ke index[cite: 2]
if (!$produk) {
    header("Location: index.php");
    exit();
}

// 3. Proses Update Data[cite: 2]
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = trim($_POST['nama_produk']);
    $kategori    = $_POST['kategori'];
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];
    $deskripsi   = trim($_POST['deskripsi']);

    if ($db->updateProduk($id, $nama_produk, $kategori, $harga, $stok, $deskripsi)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal memperbarui data.";
    }
}

require_once 'layout/web_header.php'; 
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Space+Grotesk:wght@700&display=swap');

  body { 
    background: #0f172a; 
    color: #f8fafc; 
    font-family: 'Inter', sans-serif; 
  }

  .page-wrap { 
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 2rem 1rem; 
  }

  .card-form {
    background: #1e293b;
    border-radius: 20px;
    padding: 2.5rem;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  }

  .brand-label {
    font-family: 'Space Grotesk', sans-serif;
    color: #fbbf24;
    font-size: 14px;
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 5px;
    display: block;
  }

  .form-title { 
    font-family: 'Space Grotesk', sans-serif; 
    font-size: 28px; 
    color: #fff; 
    margin-bottom: 1.5rem; 
  }

  .field { margin-bottom: 20px; }
  
  .field label { 
    display: block; 
    font-size: 12px; 
    color: #94a3b8; 
    margin-bottom: 8px; 
    text-transform: uppercase; 
    letter-spacing: 1px; 
  }

  .field input, .field textarea {
    width: 100%; 
    padding: 12px; 
    background: #0f172a; 
    border: 1px solid #334155; 
    border-radius: 8px; 
    color: #fff; 
    outline: none;
    box-sizing: border-box;
  }

  .field input:focus { border-color: #fbbf24; }

  .kat-grid { display: flex; gap: 10px; flex-wrap: wrap; }
  
  .kat-btn {
    padding: 8px 16px; 
    border-radius: 20px; 
    border: 1px solid #334155; 
    background: transparent; 
    color: #94a3b8; 
    cursor: pointer; 
    transition: 0.3s;
    font-size: 13px;
  }
  
  .kat-btn.active { 
    background: #fbbf24; 
    border-color: #fbbf24; 
    color: #0f172a; 
    font-weight: 600; 
  }

  .btn-main {
    width: 100%; 
    padding: 15px; 
    background: #fbbf24; 
    border: none; 
    border-radius: 8px; 
    color: #0f172a; 
    font-weight: 700; 
    cursor: pointer; 
    margin-top: 10px;
    font-size: 16px;
    transition: 0.2s;
  }

  .btn-main:hover { background: #f59e0b; }

  .btn-back { 
    display: block; 
    text-align: center; 
    margin-top: 15px; 
    color: #94a3b8; 
    text-decoration: none; 
    font-size: 14px; 
  }
  
  .btn-back:hover { color: #fff; }
</style>

<div class="page-wrap">
  <div class="card-form">
    <span class="brand-label">Sport Nation</span>
    <h1 class="form-title">Edit Produk</h1>

    <?php if(isset($error)): ?>
        <div style="color: #f87171; margin-bottom: 15px; font-size: 14px;"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="field">
        <label>Kategori</label>
        <div class="kat-grid">
          <?php
            // List kategori sesuai database.php[cite: 1]
            $kategoriList = ['Padel'=>'🏓','Tenis'=>'🎾','Pakaian'=>'👕'];
            foreach ($kategoriList as $kat => $icon) {
              // Cek kategori mana yang sedang aktif berdasarkan data produk[cite: 2, 4]
              $activeClass = ($produk['kategori'] == $kat) ? 'active' : '';
              echo "<button type='button' class='kat-btn $activeClass' onclick=\"setKat(this,'$kat')\">$icon $kat</button>";
            }
          ?>
        </div>
        <!-- Hidden input untuk menyimpan pilihan kategori -->
        <input type="hidden" id="kategori" name="kategori" value="<?= $produk['kategori'] ?>" required>
      </div>

      <div class="field">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= htmlspecialchars($produk['nama_produk']) ?>" required>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
          <div class="field">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="<?= (int)$produk['harga'] ?>" required>
          </div>
          <div class="field">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= $produk['stok'] ?>" required>
          </div>
      </div>

      <div class="field">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="4"><?= htmlspecialchars($produk['deskripsi']) ?></textarea>
      </div>

      <button class="btn-main" type="submit">Update Produk</button>
      <a href="index.php" class="btn-back">← Batal dan Kembali</a>
    </form>
  </div>
</div>

<script>
// Fungsi untuk mengubah class active pada tombol kategori dan mengisi input hidden
function setKat(el, val) {
  document.querySelectorAll('.kat-btn').forEach(b => b.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('kategori').value = val;
}
</script>

<?php require_once 'layout/web_footer.php' ?>