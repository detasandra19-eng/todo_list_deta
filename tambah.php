<?php
include "koneksi.php";

// kalau form dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $tugas = $_POST['tugas'];
    $deadline = $_POST['deadline'];

    // otomatis status = 'belum selesai'
    $sql = "INSERT INTO tugas (nama, tugas, deadline, status) 
            VALUES ('$nama', '$tugas', '$deadline', 'belum selesai')";

    if (mysqli_query($koneksi, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal tambah data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tugas</title>
</head>
<body>
    <h2>Tambah Tugas Baru</h2>
    <form method="POST">
        <label>Nama:</label><br>
        <select name="nama" required>
            <option value="">-- Pilih Nama --</option>
            <option value="Ani">Ani</option>
            <option value="Budi">Budi</option>
            <option value="Citra">Citra</option>
            <option value="Dewi">Dewi</option>
        </select>
        <br><br>

        <label>Tugas:</label><br>
        <input type="text" name="tugas" required><br><br>

        <label>Deadline:</label><br>
        <input type="date" name="deadline" required><br><br>

        <button type="submit">Tambah</button>
    </form>
</body>
</html>