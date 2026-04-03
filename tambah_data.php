<?php
$cnn = mysqli_connect("localhost", "root", "", "db_kampus");

if (!$cnn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

echo "Koneksi Berhasil <br/>";

// data yang diubah
$nim    = "10101111";
$nama   = "Rona Roni";
$telp   = "081657775987";
$alamat = "Jalan Gowokwaru";

$sql = "UPDATE mahasiswa 
        SET nama='$nama',
            telp='$telp',
            alamat='$alamat'
        WHERE nim='$nim'";

$update = mysqli_query($cnn, $sql);

if ($update) {
    echo "Data BERHASIL Diubah <br/>";
    echo "NIM : $nim <br>";
    echo "Nama : $nama <br>";
    echo "Alamat : $alamat <br>";
    echo "Telp : $telp <br>";
} else {
    echo "Data GAGAL Diubah: " . mysqli_error($cnn);
}
?>
