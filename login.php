<?php
// Verbindung zur Datenbank herstellen (MySQL)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Benutzername und Passwort aus dem Formular abrufen
$benutzername = $_POST['Benutzername'];
$passwort = $_POST['Passwort'];

// SQL-Abfrage zum Überprüfen der Benutzerdaten
$sql = "SELECT MitarbeiterID, Vorname, Position, Passwort FROM mitarbeiter WHERE Benutzername = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $benutzername);
$stmt->execute();
$stmt->bind_result($mitarbeiterID, $vorname, $position, $storedPassword);
$stmt->fetch();

if (password_verify($passwort, $storedPassword)) {
    // Anmeldung erfolgreich
    session_start();

    // Benutzerinformationen in der Session speichern
    $_SESSION['MitarbeiterID'] = $mitarbeiterID;
    $_SESSION['Vorname'] = $vorname;
    $_SESSION['Position'] = $position;

    header("Location: index.php");
} else {
    // Anmeldung fehlgeschlagen
    echo "Anmeldung fehlgeschlagen. Bitte überprüfen Sie Ihre Benutzerdaten.";
}

$stmt->close();
$conn->close();
?>
