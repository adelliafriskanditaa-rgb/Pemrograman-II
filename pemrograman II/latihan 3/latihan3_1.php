<?php
$ball = 'purple';

// Inisialisasi
$redbox = $yellowbox = $bluebox = $greenbox = $purplebox = $colorlessbox = "";

// Proses
if ($ball == 'red') {
    $redbox = $ball;
} elseif ($ball == 'yellow') {
    $yellowbox = $ball;
} elseif ($ball == 'blue') {
    $bluebox = $ball;
} elseif ($ball == 'green') {
    $greenbox = $ball;
} elseif ($ball == 'purple') {
    $purplebox = $ball;
} else {
    $colorlessbox = $ball;
}

// Output dengan warna
echo "<span style='color:red'>red box : $redbox</span><br>";
echo "<span style='color:yellow'>yellow box : $yellowbox</span><br>";
echo "<span style='color:blue'>blue box : $bluebox</span><br>";
echo "<span style='color:green'>green box : $greenbox</span><br>";
echo "<span style='color:purple'>purple box : $purplebox</span><br>";
echo "<span style='color:black'>colorless box : $colorlessbox</span><br>";
?>