<?php
include "koneksi.php";
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $sql = "UPDATE tugas SET status='selesai' WHERE id=$id";
     mysqli_query($koneksi, $sql);
}

header ("Location: index.php");
exit();
?>