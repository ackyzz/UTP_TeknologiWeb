<?php 
require_once 'database.php';
$db = new Database();

if (isset($_POST['delete_id'])) {
    $db->deleteProduk($_POST['delete_id']);
    header("Location: index.php");
    exit();
}

$dataProduk = $db->getAllProduk();

require_once 'layout/web_header.php'; 
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Space+Grotesk:wght@500;700&display=swap');

body {
    font-family: 'Inter', sans-serif;
    background: #0f172a; /* Warna background gelap */
    color: #f8fafc;
}

.pg {
    max-width: 1000px;
    margin: 0 auto;
    padding: 3rem 1.5rem;
}

.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 3rem;
    border-bottom: 1px solid #1e293b;
    padding-bottom: 1.5rem;
}

.brand {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #fbbf24; /* Warna Emas/Kuning */
}

.btn-add {
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 8px;
    background: #fbbf24;
    color: #0f172a;
    text-decoration: none;
    transition: all 0.2s;
}

.btn-add:hover { background: #f59e0b; transform: translateY(-2px); }

table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
}

thead th {
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    color: #94a3b8;
    padding: 10px 20px;
    text-align: left;
}

tbody tr {
    background: #1e293b;
    transition: transform 0.2s;
}

tbody tr:hover { transform: scale(1.01); background: #2d3748; }

td {
    padding: 20px;
    color: #e2e8f0;
}

td:first-child { border-radius: 12px 0 0 12px; }
td:last-child { border-radius: 0 12px 12px 0; }

.kat {
    background: rgba(251, 191, 36, 0.1);
    color: #fbbf24;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.td-harga { color: #fbbf24; font-weight: 700; font-family: 'Space Grotesk'; }

.btn-edit { color: #38bdf8; text-decoration: none; margin-right: 15px; font-weight: 600; }
.btn-del { background: none; border: none; color: #f87171; cursor: pointer; font-weight: 600; }
</style>

<div class="pg">
    <div class="topbar">
        <span class="brand">Bogor Sport</span>
        <a href="tambah.php" class="btn-add">+ Produk Baru</a>
    </div>

    <h2 style="font-family: 'Space Grotesk';">Katalog Inventaris</h2>
    <p style="color: #94a3b8; margin-bottom: 2rem;">Manajemen perlengkapan Padel, Tenis, dan Pakaian.</p>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th style="text-align:center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dataProduk as $row): ?>
            <tr>
                <td>
                    <div style="font-weight: 600;"><?= htmlspecialchars($row['nama_produk']) ?></div>
                    <div style="font-size: 0.8rem; color: #64748b;"><?= htmlspecialchars(substr($row['deskripsi'], 0, 40)) ?>...</div>
                </td>
                <td><span class="kat"><?= strtoupper($row['kategori']) ?></span></td>
                <td class="td-harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td><b style="color: <?= $row['stok'] < 5 ? '#f87171' : '#4ade80' ?>"><?= $row['stok'] ?></b></td>
                <td style="text-align:center">
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">EDIT</a>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn-del" onclick="return confirm('Hapus produk?')">HAPUS</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'layout/web_footer.php' ?>