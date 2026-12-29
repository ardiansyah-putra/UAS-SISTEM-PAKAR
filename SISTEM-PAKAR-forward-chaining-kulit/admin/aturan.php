<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus_id'])) {
        $stmt = $pdo->prepare("DELETE FROM aturan WHERE id = ?");
        $stmt->execute([(int)$_POST['hapus_id']]);
    } else {
        $stmt = $pdo->prepare("INSERT IGNORE INTO aturan (penyakit_id, gejala_id) VALUES (?, ?)");
        $stmt->execute([(int)$_POST['penyakit_id'], (int)$_POST['gejala_id']]);
    }
    header('Location: aturan.php');
    exit;
}

$penyakit = $pdo->query("SELECT id, kode, nama FROM penyakit ORDER BY kode ASC")->fetchAll();
$gejala = $pdo->query("SELECT id, kode, nama FROM gejala ORDER BY kode ASC")->fetchAll();
$aturan = $pdo->query("
  SELECT a.id, p.kode AS p_kode, p.nama AS p_nama, g.kode AS g_kode, g.nama AS g_nama
  FROM aturan a
  JOIN penyakit p ON p.id = a.penyakit_id
  JOIN gejala g ON g.id = a.gejala_id
  ORDER BY p.kode ASC, g.kode ASC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kelola Aturan Forward Chaining</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="nav">
    <strong>Admin Aturan (IF-THEN)</strong>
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
      <h2>Tambah Aturan</h2>
      <form method="post">
        <label>THEN Penyakit</label>
        <select name="penyakit_id" required>
          <?php foreach ($penyakit as $p): ?>
            <option value="<?= (int)$p['id'] ?>"><?= e($p['kode']) ?> — <?= e($p['nama']) ?></option>
          <?php endforeach; ?>
        </select>
        <label>IF Gejala</label>
        <select name="gejala_id" required>
          <?php foreach ($gejala as $g): ?>
            <option value="<?= (int)$g['id'] ?>"><?= e($g['kode']) ?> — <?= e($g['nama']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Tambah Rule</button>
      </form>
    </div>
    <div class="card">
      <h2>Daftar Aturan Aktif</h2>
      <table>
        <thead><tr><th>Penyakit</th><th>Gejala</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($aturan as $a): ?>
            <tr>
              <td><?= e($a['p_kode']) ?> — <?= e($a['p_nama']) ?></td>
              <td><?= e($a['g_kode']) ?> — <?= e($a['g_nama']) ?></td>
              <td>
                <form method="post">
                  <input type="hidden" name="hapus_id" value="<?= (int)$a['id'] ?>">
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