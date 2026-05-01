<?php 
require_once 'database.php';
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = trim($_POST['nama_produk']);
    $kategori    = $_POST['kategori'];
    $harga       = (int) $_POST['harga'];
    $stok        = (int) $_POST['stok'];
    $deskripsi   = trim($_POST['deskripsi']);

    if ($db->insertProduk($nama_produk, $kategori, $harga, $stok, $deskripsi)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menambah data.";
    }
}

require_once 'layout/web_header.php'; 
?>

<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Space+Grotesk:wght@700&display=swap');

  body { background: #0f172a; color: #f8fafc; font-family: 'Inter', sans-serif; }

  .page-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }

  .card-form {
    background: #1e293b;
    border-radius: 20px;
    padding: 2.5rem;
    width: 100%;
    max-width: 520px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  }

  .form-title { font-family: 'Space Grotesk', sans-serif; font-size: 28px; color: #fbbf24; margin-bottom: 1.5rem; }

  .field { margin-bottom: 20px; }
  .field label { display: block; font-size: 12px; color: #94a3b8; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 1px; }

  .field input, .field textarea {
    width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155; border-radius: 8px; color: #fff; outline: none;
  }

  .kat-grid { display: flex; gap: 10px; flex-wrap: wrap; }
  .kat-btn {
    padding: 8px 16px; border-radius: 20px; border: 1px solid #334155; background: transparent; color: #94a3b8; cursor: pointer; transition: 0.3s;
  }
  .kat-btn.active { background: #fbbf24; border-color: #fbbf24; color: #0f172a; font-weight: 600; }

  .btn-main {
    width: 100%; padding: 15px; background: #fbbf24; border: none; border-radius: 8px; color: #0f172a; font-weight: 700; cursor: pointer; margin-top: 10px;
  }
  .btn-back { display: block; text-align: center; margin-top: 15px; color: #94a3b8; text-decoration: none; font-size: 14px; }
</style>

<div class="page-wrap">
  <div class="card-form">
    <h1 class="form-title">Tambah Produk</h1>

    <form method="POST" action="">
      <div class="field">
        <label>Kategori</label>
        <div class="kat-grid">
          <?php
            $kategoriList = ['Padel'=>'🏓','Tenis'=>'🎾','Pakaian'=>'👕'];
            foreach ($kategoriList as $kat => $icon) {
              echo "<button type='button' class='kat-btn' onclick=\"setKat(this,'$kat')\">$icon $kat</button>";
            }
          ?>
        </div>
        <input type="hidden" id="kategori" name="kategori" required>
      </div>

      <div class="field">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
          <div class="field">
            <label>Harga</label>
            <input type="number" name="harga" required>
          </div>
          <div class="field">
            <label>Stok</label>
            <input type="number" name="stok" required>
          </div>
      </div>

      <div class="field">
        <label>Deskripsi</label>
        <textarea name="deskripsi" rows="3"></textarea>
      </div>

      <button class="btn-main" type="submit">Simpan Produk</button>
      <a href="index.php" class="btn-back">← Kembali ke Katalog</a>
    </form>
  </div>
</div>

<script>
function setKat(el, val) {
  document.querySelectorAll('.kat-btn').forEach(b => b.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('kategori').value = val;
}
</script>

<?php require_once 'layout/web_footer.php' ?>