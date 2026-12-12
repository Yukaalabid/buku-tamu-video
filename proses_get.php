<?php
function bersih($nilai) {
  return htmlspecialchars($nilai, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}


$nama         = bersih($_GET["xnama"] ?? "");
$nim          = bersih($_GET["xnim"] ?? "");
$alamat       = bersih($_GET["xalamat"] ?? "");
$programstudi = bersih($_GET["xprogramstudi"] ?? "");
$jeniskelamin = bersih($_GET["xjeniskelamin"] ?? "");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil GET</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>Data Mahasiswa (dikirim dengan GET)</h1>
    <p>Nama: <?= $nama ?></p>
    <p>NIM: <?= $nim ?></p>
    <p>Alamat: <?= $alamat ?></p>
    <p>Program Studi: <?= $programstudi ?></p>
    <p>Jenis Kelamin: <?= $jeniskelamin ?></p>
    <p><a href="form_get.html">Kembali ke form GET</a></p>
  </main>
</body>
</html>
