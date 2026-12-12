<?php
function bersih($nilai) {
  return htmlspecialchars($nilai, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}


$nama         = bersih($_POST["xnama"] ?? "");
$nim          = bersih($_POST["xnim"] ?? "");
$alamat       = bersih($_POST["xalamat"] ?? "");
$programstudi = bersih($_POST["xprogramstudi"] ?? "");
$jeniskelamin = bersih($_POST["xjeniskelamin"] ?? "");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hasil POST</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>Data Mahasiswa (dikirim dengan POST)</h1>
    <p>Nama: <?= $nama ?></p>
    <p>NIM: <?= $nim ?></p>
    <p>Alamat: <?= $alamat ?></p>
    <p>Program Studi: <?= $programstudi ?></p>
    <p>Jenis Kelamin: <?= $jeniskelamin ?></p>
    <p><a href="form_post.html">Kembali ke form POST</a></p>
  </main>
</body>
</html>
