<?php

require_once "app/Koneksi.php";
require_once "app/Matakuliah.php";

$koneksi = new Koneksi();
$matkul = new Matakuliah($koneksi);

$id = $_GET['id'] ?? '';

$row = $matkul->edit($id);

?>

<h2>Edit Matakuliah</h2>

<form action="matkul_proses.php?action=update" method="post">
    <input type="hidden" name="matkul_id" value="<?php echo $row['matkul_id']; ?>">
    <div class="mb-3">
        <label for="matkul_kode" class="form-label">Kode Matakuliah</label>
        <input type="text" value="<?php echo htmlspecialchars($row['matkul_kode']); ?>" class="form-control" name="matkul_kode" placeholder="Kode" required>
    </div>
    <div class="mb-3">
        <label for="matkul_nama" class="form-label">Nama Matakuliah</label>
        <input type="text" value="<?php echo htmlspecialchars($row['matkul_nama']); ?>" class="form-control" name="matkul_nama" placeholder="Nama Matakuliah" required>
    </div>
    <div class="mb-3">
        <label for="matkul_sks" class="form-label">SKS</label>
        <input type="number" value="<?php echo $row['matkul_sks']; ?>" class="form-control" name="matkul_sks" placeholder="SKS" min="1" max="10" required>
    </div>
    <div class="mb-3">
        <label for="matkul_semester" class="form-label">Semester</label>
        <input type="number" value="<?php echo $row['matkul_semester']; ?>" class="form-control" name="matkul_semester" placeholder="Semester" min="1" max="14" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
</form>
