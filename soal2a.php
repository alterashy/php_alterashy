<!DOCTYPE html>
<html>
    <head>
        <title>SOAL A.2</title>
    </head>
<body>

<h2>Laporan Hobi</h2>

<form method="get">
    Cari hobi: 
    <input type="text" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    <button type="submit">Cari</button>
</form>

<br>

<table border="1" cellpadding="4">
    <tr>
        <th>Hobi</th>
        <th>Jumlah Person</th>
    </tr>

    <?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'testdb';

    $koneksi = new mysqli($host, $user, $pass, $db);

    if ($koneksi->connect_error) {
        echo "<tr><td colspan='2'>Koneksi gagal: " . $koneksi->connect_error . "</td></tr>";
        exit;
    }

    $search = $_GET['search'] ?? '';
    $where = '';
    if ($search != '') {
        $search = $koneksi->real_escape_string($search);
        $where = " WHERE hobi LIKE '%$search%' ";
    }

    $sql = "SELECT hobi, COUNT(person_id) as jumlah
    FROM hobi 
    $where
    GROUP BY hobi 
    ORDER BY jumlah DESC";

    $hasil = $koneksi->query($sql);

    if ($hasil->num_rows > 0) {
        while ($row = $hasil->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['hobi']) . "</td>";
            echo "<td>" . $row['jumlah'] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='2'>Tidak ada data</td></tr>";
    }

    $koneksi->close();
    ?>

</table>

</body>
</html>