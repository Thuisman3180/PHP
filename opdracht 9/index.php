<?php
session_start();

$username = "gebruiker";
$password = "Wachtwoord";

// Uitloggen
if (isset($_POST["logout"])) {
    session_unset();   // alle sessie-variabelen leegmaken
    session_destroy(); // sessie beëindigen
}

// Inloggen
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["login"])) {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    if ($user === $username && $pass === $password) {
        $_SESSION["loggedin"] = true;
    } else {
        echo "<p style='color:red;'>Ongeldige gebruikersnaam of wachtwoord!</p>";
    }
}
?>

<h1>Login</h1>

<?php
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    echo "<h2>Je bent ingelogd ✅</h2>";
    ?>
    <form method="post">
        <input type="submit" name="logout" value="Uitloggen">
    </form>
    <?php
} else {
    ?>
    <form method="POST" action="">
        <input type="hidden" name="login" value="1">
        Username: <br><input type="text" name="username"><br>
        Password: <br><input type="password" name="password"><br>
        <br><input type="submit" value="Login">
    </form>
    <?php
}
?>
