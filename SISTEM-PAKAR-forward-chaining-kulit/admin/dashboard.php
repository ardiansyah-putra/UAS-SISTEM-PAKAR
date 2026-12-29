<?php
require_once __DIR__ . '/../config/db.php';
require_admin();

$jmlPenyakit = $pdo->query("SELECT COUNT(*) FROM penyakit")->fetchColumn();
$jmlGejala = $pdo->query("SELECT COUNT(*) FROM gejala")->fetchColumn();
$jmlAturan = $pdo->query("SELECT COUNT(*) FROM aturan")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
  <header class="nav">
    <strong>Admin — <?= e($_SESSION['admin_nama']) ?></strong>
    <nav>
      <a href="dashboard.php">Dashboard</a>
      <a href="penyakit.php">Penyakit</a>
      <a href="gejala.php">Gejala</a>
      <a href="aturan.php">Aturan (Rule)</a>
      <a href="../index.html">Lihat Web</a>
      <a href="logout.php">Logout</a>
    </nav>
  </header>
  <main class="container">
    <div class="card">
      <h1>Ringkasan Basis Pengetahuan</h1>
      <table>
        <tr><th>Total Penyakit</th><td><?= (int)$jmlPenyakit ?></td></tr>
        <tr><th>Total Gejala</th><td><?= (int)$jmlGejala ?></td></tr>
        <tr><th>Total Relasi Aturan</th><td><?= (int)$jmlAturan ?></td></tr>
      </table>
    </div>
  </main>
</body>
</html>