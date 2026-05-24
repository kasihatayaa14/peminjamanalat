<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alat</title>
</head>
<body>

<h2>Tambah Data Alat</h2>

<form action="{{ route('alat.store') }}" method="POST">
    @csrf

    <label>Nama Alat</label><br>
    <input type="text" name="nama_alat" required>
    <br><br>

    <label>Kode Alat</label><br>
    <input type="text" name="kode_alat" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" required>
    <br><br>

    <label>Kondisi</label><br>
    <select name="kondisi" required>
        <option value="baik">Baik</option>
        <option value="rusak">Rusak</option>
    </select>

    <br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>