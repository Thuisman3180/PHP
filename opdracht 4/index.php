<html>
<body>
<h1>Registreren</h1>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
naam:<br> <input type="text" name="naam"><br>
gebruikersnaam:<br> <input type="text" name="gebruikersnaam"><br>
wachtwoord:<br> <input type="password" name="wachtwoord"><br>
wachtwoord bevestigen:<br> <input type="password" name="wachtwoord2"><br>
<br><input type="submit" name="Registreren" value="Registreren">
</form>


<?php

if(isset($_POST["Registreren"])){
    $naam = $_POST["naam"];
    $gebruikersnaam = $_POST["gebruikersnaam"];
    $wachtwoord = $_POST["wachtwoord"];
    $wachtwoord2 = $_POST["wachtwoord2"];

    if (empty($naam) || empty($gebruikersnaam) || empty($wachtwoord) || empty($wachtwoord2)) {
        echo "<p style='color:red'>niet alles is ingevuld</p>";
    }
    elseif ($wachtwoord !== $wachtwoord2) {
        echo "<p style='color:red'>wachtwoord komen niet overeen</p>'";
    }
    else {
        echo "<p style='color:green'>Alle data is goed ingevuld</p>";
    }
}
?>

</body>
</html>