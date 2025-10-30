<?php
include 'koneksi.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM employees WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $talahir = $_POST['talahir'];

    $sql = "UPDATE employees SET nama='$nama', jabatan='$jabatan', talahir='$talahir' WHERE id=$id";

    if ($mysqli->query($sql)) {
        header("Location: lihat.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $row['nama'] ?>"><br>
    Jabatan: <input type="text" name="jabatan" value="<?= $row['jabatan'] ?>"><br>
    Tanggal Lahir: <input type="date" name="talahir" value="<?= $row['talahir'] ?>"><br><br>
    <button type="submit">Update</button>
</form>
