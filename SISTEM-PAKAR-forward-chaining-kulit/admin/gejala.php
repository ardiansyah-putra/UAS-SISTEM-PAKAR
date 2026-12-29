<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus_id'])) {
        $stmt = $pdo->prepare("DELETE FROM gejala WHERE id = ?");
        $stmt->execute([(int)$_POST['hapus_id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO gejala (kode, nama) VALUES (?, ?)");
        $stmt->execute([trim($_POST['kode']), trim($_POST['nama'])]);
    }
    header('Location: gejala.php');
    exit;
}

$items = $pdo->query("SELECT * FROM gejala ORDER BY kode ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Gejala</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="nav">
    <strong>Admin Gejala</strong>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="penyakit.php">Penyakit</a>
      <a href="gejala.php">Gejala</a>
      <a href="aturan.php">Aturan (Rule)</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <main class="container">
    <div class="card">
      <h2>Tambah Gejala</h2>
      <form method="post">
        <input type="text" name="kode" placeholder="Kode (misal: G09)" required>
        <input type="text" name="nama" placeholder="Nama / Deskripsi Gejala" required>
        <button type="submit" class="btn">Simpan</button>
      </form>
    </div>
    <div class="card">
      <h2>Daftar Gejala</h2>
      <table>
        <thead><tr><th>Kode</th><th>Gejala</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $row): ?>
            <tr>
              <td><?= e($row['kode']) ?></td>
              <td><?= e($row['nama']) ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Hapus gejala ini?')">
                  <input type="hidden" name="hapus_id" value="<?= (int)$row['id'] ?>">
                  <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>