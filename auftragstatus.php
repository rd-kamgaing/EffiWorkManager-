<?php
// Verbindung zur Datenbank herstellen
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Auftrags-ID nur abrufen, wenn die Anfrage vom Typ POST ist und die 'auftragsId' gesetzt ist
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['auftragsId'])) {
    // Auftrags-ID aus dem POST-Parameter erhalten
    $auftragsId = $_POST['auftragsId'];

    // Auftragsstatus aus der Datenbank abrufen
    $sql = "SELECT Auftragsstatus FROM auftrag WHERE AuftragID = $auftragsId";
    $result = $conn->query($sql);

    if ($result) {
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $status = $row['Auftragsstatus'];

            // Status als JSON-Antwort senden
            echo json_encode(['status' => $status]);
        } else {
            // Auftrags-ID nicht gefunden
            echo json_encode(['status' => 'not_found']);
        }
    } else {
        // Fehler bei der Datenbankabfrage
        echo json_encode(['status' => 'db_error']);
    }
}

$conn->close();
?>