<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD</title>
</head>
<body>

<?php
include "koneksi.php";

//create nih
if (isset($_POST['create'])){
    $nama = $_POST['nama'];
    mysqli_query($conn, "INSERT INTO mahasiswa (nama) VALUES ('$nama')");
}

//update nih
if (isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama' WHERE id='$id'");
}

//edit nih
$edit = false;
if (isset($_GET['edit'])){
    $edit = true;
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $row = mysqli_fetch_array($result);
}

//delete nih
if (isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");
}
?>

<h1>CRUD</h1>

<form method="post">
    <label for="nama">Nama : </label>
    <input type="hidden" name="id" value="<?= $edit ? $row['id'] : '' ?>">
    <input type="text" name="nama" id="nama" value="<?= $edit ? $row['nama'] : '' ?>">
    <?php if ($edit) : ?>
        <input type="submit" name="update" value="Ubah">
    <?php else : ?>
        <input type="submit" name="create" value="Tambah">
    <?php endif; ?>
</form>

<table border="1">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>

<?php
//read nih
$data = mysqli_query($conn, "SELECT * FROM mahasiswa");
$no = 1;

while($id = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $id['nama']; ?></td>
        <td>
            <a href="?edit=<?= $id['id']; ?>">Edit</a>
            <a href="?delete=<?= $id['id']; ?>" onclick="return confirm('menghapus data ini?')">Hapus</a>
        </td>
    </tr>
<?php
}
?>

</table>

</body>
</html>