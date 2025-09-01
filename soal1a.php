<!DOCTYPE html>
<html>
    <head>
        <title>SOAL A.1</title>
    </head>
<body>

<form method="post">
    <label style="display: inline-block; width: 180px;">Inputkan Jumlah Baris: </label>
    <input type="number" name="baris" min="1" required>
    <br><br>
    <label style="display: inline-block; width: 180px;">Inputkan Jumlah Kolom: </label>
    <input type="number" name="kolom" min="1" required>
    <br><br>
    <button type="submit" name="step1">SUBMIT</button>
    <br>
</form>

<?php
if (isset($_POST['step1'])) {
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];

    echo "<br>";
    echo '<form method="post">';

    for ($i = 1; $i <= $baris; $i++) {
        for ($j = 1; $j <= $kolom; $j++) {
            echo "<label>{$i}.{$j}:</label>";
            echo "<input type='text' name='data[{$i}][{$j}]' placeholder='Input data' required> ";
        }
        echo "<br>";
    }

    echo "<br>";
    echo "<input type='hidden' name='baris' value='$baris'>";
    echo "<input type='hidden' name='kolom' value='$kolom'>";
    echo "<button type='submit' name='step2'>SUBMIT</button>";
    echo "</form>";
}

if (isset($_POST['step2'])) {
    $data = $_POST['data'];
    $baris = (int)$_POST['baris'];
    $kolom = (int)$_POST['kolom'];

    for ($i = 1; $i <= $baris; $i++) {
        for ($j = 1; $j <= $kolom; $j++) {
            $value = $data[$i][$j] ?? '';
            echo "<strong><p>{$i}.{$j}:&nbsp" . htmlspecialchars($value) . "</p></strong>";
        }
    }
}
?>

</body>
</html>