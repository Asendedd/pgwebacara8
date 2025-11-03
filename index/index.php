<?php
// 1. Koneksi to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mysql";

// Membuat Koneksi
$conn = new mysqli("localhost", "root", "", "mysql");

// Cek Koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Menerima data dari HTML form
$kecamatan = $_POST['kecamatan'];
$longitude = $_POST['longitude'];
$latitude = $_POST['latitude'];
$luas = $_POST['Luas'];
$jumlah_penduduk = $_POST['jumlah_penduduk']; // <--- NEW VARIABLE

// 3. SQL Query (Updated to include the new column)
$sql = "INSERT INTO data_kecamatan (kecamatan, longitude, latitude, luas, jumlah_penduduk)
        VALUES ('$kecamatan', $longitude, $latitude, $luas, $jumlah_penduduk)";

// 4. Menyimpan data dan memeriksa apakah berhasil
if ($conn->query($sql) === TRUE) {
    $message = "Rekord berhasil ditambahkan!";
} else {
    $message = "Error: " . $sql . "<br>" . $conn->error;
}

// 5. Menampilkan pesan hasil
echo $message;
echo "<br><br><a href='input.html'>Input Data Lagi</a>";
echo "<br><a href='index.php'>Lihat Semua Data</a>";

// 6. Menutup koneksi
$conn->close();

header("C:/xampp/htdocs/latihan08/index.php")
?>