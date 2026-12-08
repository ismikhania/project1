<h2>Input Matakuliah</h2>

<form action="matkul_proses.php?action=save" method="post">
    <div class="mb-3">
        <label for="matkul_kode" class="form-label">Kode Matakuliah</label>
        <input type="text" class="form-control" name="matkul_kode" placeholder="Kode" required>
    </div>
    <div class="mb-3">
        <label for="matkul_nama" class="form-label">Nama Matakuliah</label>
        <input type="text" class="form-control" name="matkul_nama" placeholder="Nama Matakuliah" required>
    </div>
    <div class="mb-3">
        <label for="matkul_sks" class="form-label">SKS</label>
        <input type="number" class="form-control" name="matkul_sks" placeholder="SKS" min="1" max="10" required>
    </div>
    <div class="mb-3">
        <label for="matkul_semester" class="form-label">Semester</label>
        <input type="number" class="form-control" name="matkul_semester" placeholder="Semester" min="1" max="14" required>
    </div>
    <button type="submit" name="save" class="btn btn-primary">Simpan</button>
    <a href="index.php?page=matkul" class="btn btn-secondary">Batal</a>
</form>
