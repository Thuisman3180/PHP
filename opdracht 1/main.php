<!DOCTYPE html>
<html lang="">
<body>

<h1>Rontetijden</h1>

<?php
$variablen = ["33 seconden", "42 seconden", "22 seconden", "53 seconden"];

$random = $variablen[array_rand($variablen)];

$average = (33+42+22+53) / 4 . " seconden gemiddeld";

echo $random . "<br>";
echo $average;
?>

</body>
</html>