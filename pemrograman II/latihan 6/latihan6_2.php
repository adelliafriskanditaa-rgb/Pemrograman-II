<html>
<body>

<?php
// Array pertama
$x = array("one", "two", "three");

foreach ($x as $value) {
    echo $value . "<br>";
}

// Array kedua (associative array)
$b["sayur"] = "wortel";
$b["daging"] = "ayam";
$b["utama"] = "nasi";

// Hitung jumlah array
$jumlah = sizeof($b);

print "Jumlah array b = $jumlah <br>";
?>

</body>
</html>