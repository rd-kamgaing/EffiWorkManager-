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
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Abfrage, um zu prüfen, ob die Tabelle bereits existiert
$tableCheckQuery = "SHOW TABLES LIKE 'urlaub'";
$tableCheckResult = $conn->query($tableCheckQuery);

if ($tableCheckResult->num_rows == 0) {
    // Die Tabelle existiert nicht, also wird sie erstellt
    $createTableQuery = "CREATE TABLE urlaub (
        id INT(11) NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
        art VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
        von DATE NOT NULL,
        bis DATE NOT NULL,
        status VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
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
if (isset($_SESSION['Vorname'])) {
    $angemeldeterBenutzer = $_SESSION['Vorname'];
}

$alertMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Name =  $angemeldeterBenutzer;
    $Art = $_POST['type'];
    $startDate = $_POST['date_start'];
    $endDate = $_POST['date_end'];
    $status = "In Bearbeitung";

    // Überprüfen, ob das start_date größer als heute ist
    if (strtotime($startDate) < strtotime(date("Y-m-d"))) {
        $alertMessage = "Das Startdatum muss größer als heute sein.";
    }
    // Überprüfen, ob das end_date größer oder gleich start_date ist
    elseif (strtotime($endDate) < strtotime($startDate)) {
        $alertMessage = "Das Enddatum muss größer oder gleich dem Startdatum sein.";
    } else {
        $sql = "INSERT INTO urlaub(name, art, von, bis, status) VALUES ('$Name', '$Art', '$startDate', '$endDate', '$status')";

        if ($conn->query($sql) === TRUE) {
            $alertMessage = "Eintrag erfolgreich gespeichert.";
        } else {
            $alertMessage = "Fehler beim Speichern des Eintrags: " . $conn->error;
        }
    }
}

$conn->close();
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
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Urlaub</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                           
                        </ol>
                        <!--BODY dASHBOARD-->
                            <form action="" method="post" >
                        
                                <label for="type">Art (Urlaub/Krankmeldung):</label>
                                <select id="type" name="type" required>
                                    <option value="urlaub">Urlaub</option>
                                    <option value="krankmeldung">Krankmeldung</option>
                                </select>
                        
                                <h6>Datum:</h6>
                                <label for="date">von:</label>
                                <input type="date" id="date" name="date_start" required>

                                <label for="date">bis:</label>
                                <input type="date" id="date" name="date_end" required>
                        
                                <label for="sick_note">Krankenschein hochladen (falls erforderlich):</label>
                                <input type="file" id="sick_note" name="sick_note">
                        
                                <input type="submit" value="Eintragen">
                            
                            </form>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                        <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Art</th>
                                            <th>von</th>
                                            <th>bis</th>
                                            <th>Status</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php include("getUrlaub.php"); ?>
                                        
                                        </tbody>
                                </table>
                            </div>
                        </div>
                        </div> 
                       
                         <!-- Bootstrap core JavaScript-->
                         <script src="vendor/jquery/jquery.min.js"></script>
                         <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
                     
                         <!-- Core plugin JavaScript-->
                         <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
                     
                         <!-- Custom scripts for all pages-->
                         <script src="js/sb-admin-2.min.js"></script>
                     
                         <!-- Page level plugins -->
                         <script src="vendor/chart.js/Chart.min.js"></script>
                     
                         <!-- Page level custom scripts -->
                         <script src="js/demo/chart-area-demo.js"></script>
                         <script src="js/demo/chart-pie-demo.js"></script>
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