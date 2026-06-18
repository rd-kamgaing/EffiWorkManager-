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
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">Start Bootstrap</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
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
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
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
                        <h1 class="mt-4">Kunde hinzufügen</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            
                        </ol>
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Kunde hinzufügen
                            </div>
                            
                            <div class="card-body">  
                            <form action="" name="form1" method="post">
                            
                                    <div class="form-group">
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Vorname" placeholder="Vornamen eingeben" name="Vorname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Nachname" placeholder="Nachnamen eingeben" name="Nachname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Strasse</label>
                                        <input type="text" class="form-control" id="Strasse" placeholder="Strasse eingeben" name="Strasse" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Hausnummer</label>
                                        <input type="text" class="form-control" id="Hausnummer" placeholder="Hausnummer eingeben" name="Hausnummer" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">PLZ</label>
                                        <input type="text" class="form-control" id="PLZ" placeholder="PLZ eingeben" name="PLZ" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Wohnort</label>
                                        <input type="text" class="form-control" id="Wohnort" placeholder="Wohnort eingeben" name="Wohnort" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Telefonnummer</label>
                                        <input type="text" class="form-control" id="Telefonnummer" placeholder="Telefonnummer eingeben" name="Telefonnummer" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Email</label>
                                        <input type="email" class="form-control" id="Email" placeholder="Email eingeben" name="Email" >
                                    </div>
                                    <br>
                                    <button type="submit" name="insert" class="btn btn-success">Speichern</button>
                                    <button type="submit" name="abbrechen" class="btn btn-danger">Abbrechen</button>
                            </form>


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
include("connection.php");
if (isset($_POST["insert"])) {
    $Vorname = mysqli_real_escape_string($link, $_POST['Vorname']);
    $Nachname = mysqli_real_escape_string($link, $_POST['Nachname']);
    $Strasse = mysqli_real_escape_string($link, $_POST['Strasse']);
    $Hausnummer = mysqli_real_escape_string($link, $_POST['Hausnummer']);
    $PLZ = mysqli_real_escape_string($link, $_POST['PLZ']);
    $Wohnort = mysqli_real_escape_string($link, $_POST['Wohnort']);
    $Telefonnummer = mysqli_real_escape_string($link, $_POST['Telefonnummer']);
    $Email = mysqli_real_escape_string($link, $_POST ['Email']);


    $query = "INSERT INTO customer (KundenID, Vorname, Nachname, Strasse, Hausnummer, PLZ, Wohnort, Telefonnummer, Email) VALUES (NULL,'$Vorname', '$Nachname', '$Strasse', '$Hausnummer', '$PLZ', '$Wohnort', '$Telefonnummer', '$Email')";

    if (mysqli_query($link, $query)) {
        // Daten erfolgreich in die Datenbank eingefügt, jetzt weiterleiten
        ?>
        <script type="text/javascript">
            window.location = "customer.php"; // Hier erfolgt die Weiterleitung zur Seite "benutzerverwaltung.php"
        </script>
        <?php
        exit; // Beende das Skript nach der Weiterleitung
    } else {
        echo "Fehler beim Speichern der Daten: " . mysqli_error($link);
    }
}

if (isset( $_POST["abbrechen"] ))
    {
        
        ?>
        <script type="text/javascript">
        window.location="customer.php";

        </script>
        <?php
    }
?>


</html>