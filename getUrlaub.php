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
$sql = "SELECT * FROM urlaub";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['art'] . "</td>";
        echo "<td>" . $row['von'] . "</td>";
        echo "<td>" . $row['bis'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
      
       
        echo "<td>"; ?> <a href="editurlaub.php?urlaubid=<?php echo $row["id"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
        echo "<td>"; ?> <a href="deleteUrlaub.php?urlaubid=<?php echo $row["id"]; ?>">
                    <button type="button" class="btn btn-danger" onclick="return confirm('Sind Sie sicher, dass Sie diesen Datensatz löschen möchten?');">Delete</button></a> <?php echo "</td>";
        echo "</tr>";
    }
} else {
    echo "Keine Benutzerdaten gefunden.";
}

$conn->close();
?>
