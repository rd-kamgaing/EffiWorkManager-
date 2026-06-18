<?php
// Datenbankverbindung herstellen
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Benutzerdaten aus der Datenbank abrufen
$sql = "SELECT * FROM mitarbeiter";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['MitarbeiterID'] . "</td>";
        echo "<td>" . $row['Benutzername'] . "</td>";
        echo "<td>" . $row['Vorname'] . "</td>";
        echo "<td>" . $row['Nachname'] . "</td>";
        echo "<td>" . $row['Position'] . "</td>";
        
        echo "<td>" . $row['Email'] . "</td>";
        echo "<td>"; ?>

        <a href="addMitarbeiterverwaltung.php">

        <button type="button" class="btn btn-success">Mitarbeiterdaten</button>

        </a>

        <?php echo "</td>";
        echo "<td>"; ?> <a href="edit.php?mitarbeiterid=<?php echo $row["MitarbeiterID"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
        echo "<td>"; ?> <a href="delete.php?mitarbeiterid=<?php echo $row["MitarbeiterID"]; ?>"><button type="button" class="btn btn-danger">Delete</button></a> <?php echo "</td>";
        echo "</tr>";
    }
} else {
    echo "Keine Benutzerdaten gefunden.";
}

$conn->close();
?>
