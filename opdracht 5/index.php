<html>
<body>

<h1>Raad het getal</h1>
<p>Raad het getal tussen de 1 en 500!</p>
<form  method="post">
<input type="text" name="getal">
<input type="submit" name="guess" value="Raad!"><br>
<input type="submit" name="generate" value="generate new">
</form>

<?php
session_start();

if (!isset($_SESSION["getal1"])) {
    $_SESSION["getal1"] = rand(1, 500);
}

if (isset($_POST["generate"])) {
    $_SESSION["getal1"] = rand(1, 500);
}

$getal = $_SESSION["getal1"];

//echo $getal;


    if ($_POST["getal"] < 1 or $_POST["getal"] > 500) {
        echo "<p style='color: red'>het getal moet tussen de 1 en 500</p>";
    } else {
        if ($_POST["getal"] > $_SESSION["getal1"]) {
            echo "Lager!";
        }
        if ($_POST["getal"] < $_SESSION["getal1"]) {
            echo "Hoger!";
        }
        if ($_POST["getal"] == $_SESSION["getal1"]) {
            echo "Goed Geraden!<br>";
            echo "Nieuw Getal Gegenereerd";
            $_SESSION["getal1"] = rand(1, 500);
        }

}



?>

</body>
</html>
