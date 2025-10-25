<?php
// Sesuaikan dengan setting MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "latihan";

// 1. Buat koneksi ke server MySQL (tanpa memilih database)
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Buat database 'latihan' jika belum ada
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql_create_db) === FALSE) {
    die("Error creating database: " . $conn->error);
}

// 3. Pilih database 'latihan'
$conn->select_db($dbname);

// 4. Buat tabel 'penduduk' jika belum ada
$sql_create_table = "CREATE TABLE IF NOT EXISTS penduduk (
    kecamatan VARCHAR(100) NOT NULL PRIMARY KEY,
    luas FLOAT,
    jumlah_penduduk INT
)";
if ($conn->query($sql_create_table) === FALSE) {
    die("Error creating table: " . $conn->error);
}

// 5. Data kecamatan, luas (km²), dan jumlah penduduk (sumber: BPS Sleman, perkiraan)
$data_sleman = array(
    array('nama' => 'Gamping', 'luas' => 29.25, 'populasi' => 102500),
    array('nama' => 'Godean', 'luas' => 26.84, 'populasi' => 70100),
    array('nama' => 'Moyudan', 'luas' => 27.62, 'populasi' => 37800),
    array('nama' => 'Minggir', 'luas' => 27.27, 'populasi' => 35200),
    array('nama' => 'Seyegan', 'luas' => 26.63, 'populasi' => 51500),
    array('nama' => 'Mlati', 'luas' => 28.52, 'populasi' => 109300),
    array('nama' => 'Depok', 'luas' => 35.55, 'populasi' => 130100),
    array('nama' => 'Berbah', 'luas' => 22.99, 'populasi' => 57200),
    array('nama' => 'Prambanan', 'luas' => 41.35, 'populasi' => 52600),
    array('nama' => 'Kalasan', 'luas' => 35.84, 'populasi' => 87900),
    array('nama' => 'Ngemplak', 'luas' => 35.71, 'populasi' => 67800),
    array('nama' => 'Ngaglik', 'luas' => 38.52, 'populasi' => 99700),
    array('nama' => 'Sleman', 'luas' => 31.32, 'populasi' => 71200),
    array('nama' => 'Tempel', 'luas' => 32.49, 'populasi' => 55100),
    array('nama' => 'Turi', 'luas' => 43.09, 'populasi' => 38900),
    array('nama' => 'Pakem', 'luas' => 43.84, 'populasi' => 37600),
    array('nama' => 'Cangkringan', 'luas' => 47.99, 'populasi' => 34100)
);

// 6. Gunakan "ON DUPLICATE KEY UPDATE" untuk memasukkan atau memperbarui data
$sql_insert = "INSERT INTO penduduk (kecamatan, luas, jumlah_penduduk) VALUES (?, ?, ?) 
               ON DUPLICATE KEY UPDATE luas=VALUES(luas), jumlah_penduduk=VALUES(jumlah_penduduk)";
$stmt = $conn->prepare($sql_insert);

foreach ($data_sleman as $data) {
    $stmt->bind_param("sdi", $data['nama'], $data['luas'], $data['populasi']);
    $stmt->execute();
}
$stmt->close();

// 7. Ambil dan tampilkan semua data dari tabel penduduk
$sql_select = "SELECT * FROM penduduk ORDER BY kecamatan ASC";
$result = $conn->query($sql_select);

if ($result->num_rows > 0) {
    echo "<h2>Data Kependudukan Kecamatan di Kabupaten Sleman</h2>";
    echo "<table border='1px' cellpadding='5' cellspacing='0'><tr>
    <th>Kecamatan</th>
    <th>Luas (km&sup2;)</th>
    <th>Jumlah Penduduk</th></tr>";
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr><td>".$row["kecamatan"]."</td><td align='right'>".
        $row["luas"]."</td><td align='right'>".
        number_format($row["jumlah_penduduk"])."</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}

$conn->close();
?>