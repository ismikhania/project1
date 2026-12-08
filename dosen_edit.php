<?php

require_once "app/Koneksi.php";
require_once "app/Dosen.php";

$koneksi = new Koneksi();
$dosen = new Dosen($koneksi);

$id = $_GET['id'] ?? '';

$row = $dosen->edit($id);

?>

<h2>Edit Dosen</h2>

<form action="dosen_proses.php?action=update" method="post">
    <input type="hidden" name="dosen_id" value="<?php echo $row['dosen_id']; ?>">
    <div class="mb-3">
        <label for="dosen_nip" class="form-label">NIP</label>
        <input type="text" value="<?php echo htmlspecialchars($row['dosen_nip']); ?>" class="form-control" name="dosen_nip" placeholder="NIP" required>
    </div>
    <div class="mb-3">
        <label for="dosen_nama" class="form-label">Nama</label>
        <input type="text" value="<?php echo htmlspecialchars($row['dosen_nama']); ?>" class="form-control" name="dosen_nama" placeholder="Nama" required>
    </div>
    <div class="mb-3">
        <label for="dosen_golongan" class="form-label">Golongan</label>
        <input type="text" value="<?php echo htmlspecialchars($row['dosen_golongan'] ?? ''); ?>" class="form-control" name="dosen_golongan" placeholder="Golongan">
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="index.php?page=dosen" class="btn btn-secondary">Batal</a>
</form>
