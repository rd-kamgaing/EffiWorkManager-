<?php

        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator' || $position === 'Projektmanager' || $position === 'Handwerker') {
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

<?php

include("connection.php");
$id = $_GET["AuftragID"];

$auftragsstatus = "";
$beschreibung = "";
$zeitaufwand = "";
$mitarbeiterIDs = [];


// Abfrage für Auftrag
$resAuftrag = mysqli_query($link, "SELECT * FROM auftrag WHERE AuftragID=$id");

if ($resAuftrag) {
    $rowAuftrag = mysqli_fetch_array($resAuftrag);

    if ($rowAuftrag) {
        $auftragsstatus = $rowAuftrag["Auftragsstatus"];
        $beschreibung = $rowAuftrag["Beschreibung"];
        $zeitaufwand = $rowAuftrag["Zeitaufwand"];

        // MitarbeiterIDs für diesen Auftrag abrufen
        $resMitarbeiter = mysqli_query($link, "SELECT MitarbeiterID FROM auftrag_mitarbeiter WHERE AuftragID=$id");

        while ($rowMitarbeiter = mysqli_fetch_array($resMitarbeiter)) {
            $mitarbeiterIDs[] = $rowMitarbeiter["MitarbeiterID"];
        }
    } else {
        // Fehler: Auftrag nicht gefunden
        echo "Auftrag nicht gefunden!";
        exit();
    }
} else {
    // Fehler bei der Abfrage
    echo "Fehler bei der Auftrag-Abfrage: " . mysqli_error($link);
    exit();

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
        <link rel="stylesheet" href="/css/Report.css">
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        <script src="/js/report.js"></script>
        <style>
            #id1{
                width: 200px;
            }  
        </style>
        
        

    </head>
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
                           <!-- <a class="nav-link" href="tables.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                <a href= "/benutzerverwaltung.php"> 
                                <i class="bi bi-circle"></i><span>Tables</span>
                            </a>-->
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

                        <h1 class="mt-4">Auftrag bearbeiten</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>


                            <li class="breadcrumb-item active">Tables</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-body">
                                Hier können sie Ihre Aufträge bearbeiten.
                            </div>
                        </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Auftragsbearbeitung
                            </div>
                            <div class="card-body">
                            <div class="container">
                            <div class="col-lg-4">
                                <form action="" name="form1" method="post">
                                <div class="form-group">
                                        <label for="pwd">Auftragsstatus</label>
                                        <select class="form-control" id="Auftragsstatus" name="Auftragsstatus" required onchange="handleStatusChange(this.value)">
                                        <option value="" disabled selected hidden>Auftragsstatus auswählen</option>
                                        <option value="aktuell">aktueller Auftrag</option>
                                        <option value="anstehend">anstehender Auftrag</option>
                                        <option value="abgeschlossen">abgeschlossener Auftrag</option>
                                        </select>

                                    <div class="form-group">
                                        <label for="pwd">Beschreibung</label>
                                        <input type="text" class="form-control" id="beschreibung" placeholder="Beschreibung eingeben" name="beschreibung" value="<?php echo $beschreibung; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Zuständiger Mitarbeiter</label>
                                        <input type="text" class="form-control" id="zuständiger_mitarbeiter" placeholder="Zuständigen Mitarbeiter eingeben" name="zuständiger_mitarbeiter" value="<?php
    foreach ($mitarbeiterIDs as $mitarbeiterID) {
        echo "$mitarbeiterID";
    }
    ?>">
                                    </div>  
        
                                    <div class="form-group">
                                        <label for="pwd">Zeitaufwand</label>
                                        <input type="text" class="form-control" id="zeitaufwand" placeholder="Zeitaufwand in Stunden eingeben" name="zeitaufwand" value="<?php echo $zeitaufwand; ?>">
                                    </div>

                                    <div class="form-group">
                                        <label for="pwd">Zeitaufwand</label>
                                        <input type="text" class="form-control" id="zeitaufwand" placeholder="Zeitaufwand in Stunden eingeben" name="zeitaufwand" value="<?php echo $zeitaufwand; ?>">
                                    </div>
                                    <br>
                                    <button type="submit" name="update" class="btn btn-success">Speichern</button>
                                    <!-- Ändere die Abbrechen-Schaltfläche zu einem Link, der auf auftrag.php verweist -->
                                    <a href="auftrag.php" class="btn btn-danger">Abbrechen</a>

                                    </form>
                                    </div>
                                    </div>                                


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
   
    <?php 

    
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update"])) {
    // Hole die aktualisierten Werte aus dem Formular
    $Auftragsstatus = mysqli_real_escape_string($link, $_POST['Auftragsstatus']);
    $Beschreibung = mysqli_real_escape_string($link, $_POST['beschreibung']);
    $Zeitaufwand = mysqli_real_escape_string($link, $_POST['zeitaufwand']);
    
    // MitarbeiterIDs aus dem Textfeld holen (komma-separierte Werte)
    $MitarbeiterIDsInput = mysqli_real_escape_string($link, $_POST['zuständiger_mitarbeiter']);


    // Explode-Funktion verwenden, um die Werte zu einem Array zu machen
    $MitarbeiterIDs = explode(",", $MitarbeiterIDsInput);

    // Aktualisiere den Auftrag in der 'auftrag' Tabelle
    mysqli_query($link, "UPDATE auftrag SET Auftragsstatus='$Auftragsstatus', Beschreibung='$Beschreibung', Zeitaufwand='$Zeitaufwand' WHERE AuftragID=$id");

    // Lösche bestehende Mitarbeiterzuordnungen für diesen Auftrag
    mysqli_query($link, "DELETE FROM auftrag_mitarbeiter WHERE AuftragID=$id");

    // Füge die neuen Mitarbeiterzuordnungen hinzu
    foreach ($MitarbeiterIDs as $mitarbeiterID) {
        $mitarbeiterID = trim($mitarbeiterID); // Leerzeichen entfernen
        mysqli_query($link, "INSERT INTO auftrag_mitarbeiter (AuftragID, MitarbeiterID) VALUES ($id, $mitarbeiterID)");
    }

    // Nach dem Update zum Auftrags-Dashboard weiterleiten
    header("Location: auftrag.php");
    exit();
}

?>
<script>
        function handleStatusChange(selectedStatus) {
            // Hier können Sie stattdessen die Logik für die Aktualisierung der Ansicht oder andere Aktionen durchführen
            console.log('Ausgewählter Status:', selectedStatus);
        }
    </script>

</script>

</html>