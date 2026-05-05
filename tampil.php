<?php
include 'koneksi.php';

$id_edit = "";
$nama_edit = "";
if (isset($_GET['edit'])) {
    $id_get = $_GET['edit'];
    $edit_query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id_get");
    $data_edit = mysqli_fetch_assoc($edit_query);
    if ($data_edit) {
        $id_edit = $data_edit['id'];
        $nama_edit = $data_edit['nama'];
    }
}

if (isset($_POST['proses'])) {
    $nama = $_POST['nama'];
    $id = $_POST['id'];

    if ($id != "") {
        mysqli_query($conn, "UPDATE mahasiswa SET nama='$nama' WHERE id=$id");
    } else {
        mysqli_query($conn, "INSERT INTO mahasiswa (nama) VALUES ('$nama')");
    }
    header("Location: tampil.php");
}

if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id=$id_hapus");
    header("Location: tampil.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Satu Halaman CRUD</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; color: #333; }
        .container { max-width: 600px; }
        .form-box { background: #f4f7f6; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-bottom: 30px; }
        input[type="text"] { width: 70%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 20px; cursor: pointer; border-radius: 4px; border: none; background: #28a745; color: white; }
        button.update { background: #007bff; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #eee; }
        .btn-edit { color: #007bff; text-decoration: none; }
        .btn-hapus { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Manajemen Mahasiswa</h2>

    <div class="form-box">
        <h4><?php echo $id_edit ? "Edit Nama Mahasiswa" : "Tambah Mahasiswa Baru"; ?></h4>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $id_edit; ?>">
            
            <input type="text" name="nama" value="<?php echo $nama_edit; ?>" placeholder="Ketik nama di sini..." required>
            
            <?php if ($id_edit): ?>
                <button type="submit" name="proses" class="update">Update</button>
                <a href="tampil.php" style="font-size: 12px; margin-left: 10px;">Batal</a>
            <?php else: ?>
                <button type="submit" name="proses">Simpan</button>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id DESC");
        while ($row = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td>
                <a href="tampil.php?edit=<?php echo $row['id']; ?>" class="btn-edit">Edit</a> | 
                <a href="tampil.php?hapus=<?php echo $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>