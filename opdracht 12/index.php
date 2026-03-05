<head>
    <body>

<link rel="stylesheet" href="style.css">


<h1>Pokedex</h1>

<form method="post" action="">

    <br>Naam: <br>
    <input type="text" name="naam"><br>
    <br>Beschrijving: <br>
    <input type="" name="beschrijving"><br>
    <br>Afbeelding (Link Of URL): <br>
    <input type="url" name="afbeelding"><br>
    <br>Type: <br>
    <SELECT name="type"> <br>
        <option value="">--Kies Type--</option>
        <OPTION value="grass">Grass</OPTION>
        <option value="water">water</OPTION>
        <option value="fire">fire</OPTION>
        <option value="electric">Electric</OPTION>
        <option value="ground">Ground</OPTION>
        <option value="poison">poison</OPTION>
        <option value="border hopper">Border Hopper</option>
    </SELECT> <br>
    <br> <input type="submit" name="opslaan" value="opslaan">
    <input type="submit" name="clear" value="Clear Pokedex">
</form>

</body>
</head>
<?php
session_start();

$pokedex = [];
$error = "";
$exists = "";
$maxlength = 200;
$beschrijving = trim($_POST['beschrijving']);


if(strlen($beschrijving) > $maxlength){
    $beschrijving = substr($beschrijving, 0, $maxlength) . "....";
}

if (!isset($_SESSION['pokedex'])) {
    $_SESSION['pokedex'] = [];
}

if (isset($_POST['clear'])) {
    $_SESSION['pokedex'] = []; // empty the session array
    $error = ""; // optional: reset error messages
}



if (isset($_POST['opslaan'])) {
    // 1. Get values
    $naam = trim($_POST['naam']);
    $beschrijving = trim($_POST['beschrijving']);
    $afbeelding = trim($_POST['afbeelding']);
    $type = trim($_POST['type']);

    // 2. Validate fields
    if ($naam === "" || $beschrijving === "" || $afbeelding === "" || $type === "") {
        $error = "Vul alle velden in.";
    } else {
        // 3. Check for duplicates by name
        $exists = false;
        foreach ($_SESSION['pokedex'] as $poke) {
            if ($poke['naam'] === $naam) {
                $exists = true;
                break;
            }
        }

        // 4. Only add if not a duplicate
        if (!$exists) {
            $_SESSION['pokedex'][] = [
                    "naam" => $naam,
                    "beschrijving" => $beschrijving,
                    "afbeelding" => $afbeelding,
                    "type" => $type
            ];
        }
    }
}


if ($error != "") {
    echo "<p style='color: red;'>" .$error. "</p>";
}



if (!empty($_SESSION['pokedex'])) {
    echo "<h2>" . htmlspecialchars(isset($_SESSION["voornaam"]) ? $_SESSION["voornaam"] : "Mijn") . " Pokedex! </h2>";


    //var_dump($_SESSION['pokedex']);
    echo '<div class="pokedex-grid">';
    foreach ($_SESSION['pokedex'] as $poke) {
        if(!is_array($poke)) continue;

        $kleur = "black";

        if (strtolower($poke['type']) == "grass") $kleur = "green";
        if (strtolower($poke['type']) == "fire") $kleur = "red";
        if (strtolower($poke['type']) == "water") $kleur = "blue";
        if (strtolower($poke['type']) == "electric") $kleur = "yellow";
        if (strtolower($poke['type']) == "ground") $kleur = "brown";
        if (strtolower($poke['type']) == "poison") $kleur = "purple";



        echo "<div style='border:1px solid #000; margin:10px; padding:10px'>";
        echo "<h3>" . htmlspecialchars($poke['naam']) . "</h3>";
        echo "<p>" . htmlspecialchars($poke['beschrijving']) . "</p>";
        echo "<img src='" . htmlspecialchars($poke['afbeelding']) . "' width='150'><br>";
        echo "<span style='color:white; background:$kleur; padding:5px;'>" . htmlspecialchars($poke['type']) . "</span>";
        echo "</div>";
    }
    echo "</div>";
}

?>
