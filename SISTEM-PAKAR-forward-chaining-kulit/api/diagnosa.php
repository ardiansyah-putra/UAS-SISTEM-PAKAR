<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$input = json_decode(file_get_contents('php://input'), true);
$selectedIds = array_values(array_unique(array_map('intval', $input['gejala_ids'] ?? [])));

if (empty($selectedIds)) {
    http_response_code(400);
    echo json_encode(['error' => 'Gejala tidak boleh kosong.']);
    exit;
}

$facts = array_flip($selectedIds);

$sql = "
  SELECT p.id AS penyakit_id, p.kode, p.nama, p.deskripsi, p.solusi, a.gejala_id
  FROM penyakit p
  JOIN aturan a ON a.penyakit_id = p.id
  ORDER BY p.id ASC
";
$rows = $pdo->query($sql)->fetchAll();

$rules = [];
foreach ($rows as $r) {
    $pid = (int)$r['penyakit_id'];
    if (!isset($rules[$pid])) {
        $rules[$pid] = [
            'kode' => $r['kode'],
            'nama' => $r['nama'],
            'deskripsi' => $r['deskripsi'],
            'solusi' => $r['solusi'],
            'required_gejala' => [],
        ];
    }
    $rules[$pid]['required_gejala'][] = (int)$r['gejala_id'];
}

$matchesExact = [];
$candidates = [];

foreach ($rules as $rule) {
    $req = $rule['required_gejala'];
    $total = count($req);
    $matched = 0;

    foreach ($req as $gid) {
        if (isset($facts[$gid])) {
            $matched++;
        }
    }

    $persen = $total > 0 ? round(($matched / $total) * 100, 1) : 0;

    if ($matched === $total && $total > 0) {
        $matchesExact[] = [
            'kode' => $rule['kode'],
            'nama' => $rule['nama'],
            'deskripsi' => $rule['deskripsi'],
            'solusi' => $rule['solusi'],
        ];
    }

    if ($matched > 0) {
        $candidates[] = [
            'kode' => $rule['kode'],
            'nama' => $rule['nama'],
            'matched' => $matched,
            'total' => $total,
            'persen' => $persen,
        ];
    }
}

usort($candidates, fn($a, $b) => $b['persen'] <=> $a['persen']);

echo json_encode([
    'matches_exact' => $matchesExact,
    'candidates' => $candidates,
]);