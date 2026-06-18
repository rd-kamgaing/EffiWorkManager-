<?php
        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator' || $position === 'Handwerker' || $position === 'Projektmanager' || $position === 'Auszubildende' || $position === 'Praktikant') {
                // Der Benutzer ist Chef und darf die Seite sehen
                echo '';
            } else {
                // Der Benutzer hat keine Berechtigung für diese Seite
                header("Location: index.php");
            }
        } else {
            // Der Benutzer ist nicht angemeldet
            header("Location: index.php");
        }
    ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Tables - SB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<?php
// Verbindung zur Datenbank herstellen
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "benutzer"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Überprüfen, ob die Verbindung erfolgreich war
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Abfrage, um zu prüfen, ob die Tabelle bereits existiert
$tableCheckQuery = "SHOW TABLES LIKE 'arbeitszeiterfassung'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult->num_rows == 0) {
    // Die Tabelle existiert nicht, also wird sie erstellt
    $createTableQuery = "CREATE TABLE arbeitszeiterfassung (
        id INT(11) NOT NULL AUTO_INCREMENT,
        Datum DATE NULL,
        Geplante_Stunden DECIMAL(5,2) NULL,
        Gearbeitete_Stunden DECIMAL(5,2) NULL,
        Mitarbeitername VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
        PRIMARY KEY (id)
    )";

    if ($conn->query($createTableQuery) === TRUE) {
        echo "Tabelle erfolgreich erstellt!";
    } else {
        echo "Fehler beim Erstellen der Tabelle: " . $conn->error;
    }
} else {
    echo "Die Tabelle existiert bereits.";
}

$alertMessage = "";

// Formulardaten verarbeiten und in der Datenbank speichern


    if (isset($_SESSION['Vorname'])) {
        $angemeldeterBenutzer = $_SESSION['Vorname'];
   

    // Überprüfen, welcher Button geklickt wurde
    if (isset($_POST["submit_save"])) {
        // Daten speichern
        $data = $_POST["data"];
        foreach ($data as $record) {
            $entry_date = $record["entry_date"];
            $planned_hours = $record["planned_hours"];
            // Überprüfen, ob das entry_date größer als heute ist
            if (strtotime($entry_date) <= strtotime(date("Y-m-d"))) {
                $alertMessage = "Das Startdatum muss größer als heute sein.";
            } else {
                $sql = "INSERT INTO arbeitszeiterfassung (Mitarbeitername, Datum, Geplante_Stunden) VALUES ('$angemeldeterBenutzer', '$entry_date', '$planned_hours')";
                if ($conn->query($sql) !== TRUE) {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
            }
        }
    } elseif (isset($_POST["submit_update"])) {
        // Daten aktualisieren
        $data = $_POST["data"];
        foreach ($data as $record) {
            $entry_date = $record["entry_date"];
            $hours_worked = $record["hours_worked"];
            $sql = "UPDATE arbeitszeiterfassung SET Gearbeitete_Stunden = '$hours_worked' WHERE Mitarbeitername = '$angemeldeterBenutzer' AND Datum = '$entry_date'";
            if ($conn->query($sql) !== TRUE) {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }


 
}


?>

<!-- Rest des Codes bleibt unverändert -->
<?php
if (!empty($alertMessage)) {
    echo "<script>alert('$alertMessage');</script>";
}
?>
<body class="sb-nav-fixed">


    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">EffiWorkManager</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        <!-- Sidebar Toggle (Topbar) -->
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
            <!-- Topbar Search -->
            <form
                        class="d-none d-sm-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    
        <!-- Navbar-->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#!">Settings</a></li>
                    <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item" href="#!">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <div class="sb-sidenav-menu-heading">Interface</div>
                        <a class="nav-link collapsed" href="report.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                            Report
                        </a>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                            <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                            SAP Portal
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                            <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                <a class="nav-link" href="zeiterfassung.php">
                                    Arbeitszeiterfassung
                                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                </a>
                                <a class="nav-link" href="kosten.php">
                                        Kosten anlegen
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <a class="nav-link" href="urlaubs.php">
                                        Urlaub anlegen
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <a class="nav-link" href="urlaubsgehnemigung.php">
                                        Urlaub Gehnemigen
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                            </nav>
                        </div>
                        <div class="sb-sidenav-menu-heading">Addons</div>
                        <a class="nav-link" href="benutzerverwaltung.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Benutzerverwaltung
                            </a>

                            <a class="nav-link" href="customer.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Kundenverwaltung
                            </a>
                            <a class="nav-link" href="auftrag.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Aufträge
                            </a>
                            <a class="nav-link" href="Mitarbeiterverwaltung.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Mitarbeiterdaten

                            </a>
                    </div>
                </div>
                <div class="small">
                        <?php
                        

                        // Überprüfe, ob der Benutzer angemeldet ist
                        if (isset($_SESSION['Vorname'])) {
                            $angemeldeterBenutzer = $_SESSION['Vorname'];
                            echo "Eingeloggt als: $angemeldeterBenutzer";
                        
                        }
                        ?>
                    </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="h2">
                    <h2>Arbeitsstunden erfassen</h2>
                </div>
                <div class="container-fluid px-4">
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    </ol>
                    <!-- BODY DASHBOARD -->
                    <div class="container">
                        <form action="" method="post">
                            <div class="form-group">
                              
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Datum</th>
                                            <th>Geplante Stunden</th>
                                            <th>Gearbeitete Stunden</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="date" name="data[0][entry_date]" required></td>
                                            <td><input type="number" name="data[0][planned_hours]" min="0" step="0.5" required></td>
                                            <td><input type="number" name="data[0][hours_worked]" min="0" step="0.5"></td>
                                        </tr>
                                        <!-- Weitere Datensätze hier -->
                                    </tbody>
                                </table>
                                <br>
                                <br>
                              
                                <input type="submit" name="submit_save" value="Stunden speichern">
                                <input type="submit" name="submit_update" value="Zeiten aktualisieren">
                            </div>
                        </form>

                        

                        <!-- Tabelle für die gespeicherten Daten -->
                        <!-- Tabelle für die gespeicherten Daten -->
<div class="card-body">
    <table id="datatablesSimple">
        <thead>
            <tr>
                <th>Datum</th>
                <th>Geplante Stunden</th>
                <th>Gearbeitete Stunden</th>
                <th>Mitarbeiter</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Daten aus der Datenbank abrufen

            //$employee_name = isset($_POST['employee_name']) ? $_POST['employee_name'] : '';
            
            $sql_select_data = "SELECT * FROM arbeitszeiterfassung";
            $result_data = $conn->query($sql_select_data);

            // Tabelle für die gespeicherten Daten
            if ($result_data->num_rows > 0) {
                while ($row = $result_data->fetch_assoc()) {
                    // Hier werden die Daten direkt in der HTML-Tabelle angezeigt
          
                    echo "<tr>";
                    echo "<td>" . $row['Datum'] . "</td>";
                    echo "<td>" . $row['Geplante_Stunden'] . "</td>";
                    echo "<td>" . $row['Gearbeitete_Stunden'] . "</td>";
                    echo "<td>" . $row['Mitarbeitername'] . "</td>";
                    echo "<td>"; ?> <a href="editzeiterfassung.php?zeiterfassungid=<?php echo $row["id"]; ?>"><button type="button" class="btn btn-success">Edit</button></a> <?php echo "</td>";
                    echo "<td>"; ?> <a href="deletezeiterfassung.php?zeiterfassungid=<?php echo $row["id"]; ?>">
                    <button type="button" class="btn btn-danger" onclick="return confirm('Sind Sie sicher, dass Sie diesen Datensatz löschen möchten?');">Delete</button></a> <?php echo "</td>";
                    echo "</tr>";
                }
            } else {
                // Keine Daten vorhanden
                echo '<tr><td colspan="5">Keine Daten vorhanden</td></tr>';
            }

            // Datenbankverbindung schließen
            $conn->close();
            ?>
        </tbody>
    </table>
                            </div>
                    </div>
                </div>

            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website 2023</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>
