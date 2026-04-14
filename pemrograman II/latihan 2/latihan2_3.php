<!DOCTYPE html>
<html>
<head>
    <title>Latihan 2_3 - Perhitungan</title>
    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 50px;
        }
        input, select {
            padding: 5px;
            margin: 5px;
        }
        .hasil {
            margin-top: 20px;
            font-size: 20px;
            color: blue;
        }
    </style>
</head>
<body>

<h2>Buatlah tampilan dibawah ini</h2>

<form method="post" action="">
    <label><b style="color:red;">Nilai I</b></label>
    <input type="number" name="nilai1" required>

    <select name="operator">
        <option value="+">+</option>
        <option value="-">-</option>
        <option value="*">*</option>
        <option value="/">/</option>
    </select>

    <label><b style="color:red;">Nilai II</b></label>
    <input type="number" name="nilai2" required>

    <button type="submit" name="hitung">Submit</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $a = $_POST['nilai1'];
    $b = $_POST['nilai2'];
    $op = $_POST['operator'];

    if ($op == "+") {
        $hasil = $a + $b;
    } elseif ($op == "-") {
        $hasil = $a - $b;
    } elseif ($op == "*") {
        $hasil = $a * $b;
    } elseif ($op == "/") {
        if ($b != 0) {
            $hasil = $a / $b;
        } else {
            $hasil = "Tidak bisa dibagi 0";
        }
    }

    echo "<div class='hasil'>";
    echo "Hasil: $a $op $b = $hasil";
    echo "</div>";
}
?>

</body>
</html>