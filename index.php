<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //koneksi to database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "mysql";

    //Membuat Koneksi
    $conn = new mysqli("localhost", "root", "", "mysql");


    //Cek Koneksi
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // SQL query is correct and includes all 6 columns
    $sql = "SELECT id, kecamatan, luas, jumlah_penduduk, longitude, latitude FROM data_kecamatan";
    $result = $conn->query($sql);

    echo "<a href='input/index.html'>Input</a>";

    if ($result->num_rows > 0) {
        echo "<table border='1px'>
        <tr>
        <th>ID</th>
        <th>Kecamatan</th>
        <th>Luas</th>
        <th>Jumlah Penduduk</th>
        <th>Latitude</th>
        <th>Longitude</th>
        </tr>"; // Headers are also correct

        // The while loop MUST be INSIDE the 'if' block
        while($row = $result->fetch_assoc()) {
            
            // --- THIS IS THE FIXED LINE ---
            // I added $row["latitude"] and $row["longitude"] to match your headers
            echo "<tr><td>".$row["id"]."</td><td>".
            $row["kecamatan"]."</td><td>".
            $row["luas"]."</td><td align='right'>".
            $row["jumlah_penduduk"]."</td><td>".
            $row["latitude"]."</td><td>".
            $row["longitude"]."</td></tr>";
        }
        echo "</table>"; // The </table> tag also goes INSIDE the 'if' block

    } else {
        echo "0 results";
    }
    $conn->close();
    ?>
    
</body>
</html>