<?php
        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator') {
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
            <a class="navbar-brand ps-3" href="index.php">EffiWorkManager</a>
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
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        Start Bootstrap
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                     <h1 class="mt-4">Mitarbeiterdaten anlegen/bearbeiten</h1>
                        <style>
  .breadcrumb {
    background-color: #f8f9fa; /* Hintergrundfarbe ändern */
    padding: 10px; /* Abstand um die Buttons erhöhen */
    border-radius: 5px; /* Abrundung der Ecken hinzufügen */
  }

  .breadcrumb-item a {
    color: #007bff; /* Textfarbe ändern */
    text-decoration: none; /* Unterstreichung entfernen */
    font-weight: bold; /* Schriftstärke erhöhen */
  }

  .breadcrumb-item a:hover {
    color: #0056b3; /* Farbe ändern, wenn der Mauszeiger über dem Link ist */
  }
</style>

<ol class="breadcrumb mb-4">
  <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
</ol>
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                <b>Mitarbeiterdaten</b>
                            </div>
                            
                            <div class="card-body">  
                            <form action="" name="form1" method="post">
                            <div class="form-group">
                                        <label for="pwd"><b>Persönliche Daten*</b></label>
                                        <br>
                           
                                    <div>
                                        <label for="pwd">Geschlecht</label>
                                        <select class="form-control" id="Geschlecht" name="geschlecht" required> 
                                            <option value="Geschlecht auswählen">Geschlecht wählen</option> 
                                            <option value="Männlich">Männlich</option>
                                            <option value="Weiblich">Weiblich</option>
                                            <option value="Divers">Divers</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Vorname" placeholder="Vorname eingeben" name="Vorname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Nachname" placeholder="Nachname eingeben" name="Nachname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Geburtsdatum</label>
                                        <input type="text" class="form-control" id="Geburtsdatum" placeholder="Geburtsdatum eingeben: JJJJ-MM-TT" name="Geburtsdatum" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Geburtsort</label>
                                        <input type="text" class="form-control" id="Geburtsort" placeholder="Geburtsort eingeben" name="Geburtsort" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Steueridentifikationsnummer</label>
                                        <input type="text" class="form-control" id="Steueridentifikationsnummer" placeholder="Steueridentifikationsnummer eingeben" name="Steueridentifikationsnummer" >
                                    </div>
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Kontaktdaten*</b></label>
                                    <div class="form-group">
                                        <label for="pwd">Straße</label>
                                        <input type="text" class="form-control" id="Straße" placeholder="Straße eingeben" name="Straße" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Hausnummer</label>
                                        <input type="text" class="form-control" id="Hausnummer" placeholder="Hausnummer eingeben" name="Hausnummer" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Wohnort</label>
                                        <input type="text" class="form-control" id="Wohnort" placeholder="Wohnort eingeben" name="Wohnort" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Postleitzahl</label>
                                        <input type="text" class="form-control" id="Postleitzahl" placeholder="Postleitzahl eingeben" name="Postleitzahl" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Land</label>
                                        <input type="text" class="form-control" id="Land" placeholder="Land eingeben" name="Land" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Telefon</label>
                                        <input type="text" class="form-control" id="Telefon" placeholder="Telefon eingeben" name="Telefon" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Mobil" placeholder="Mobil eingeben" name="Mobil" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Fax</label>
                                        <input type="text" class="form-control" id="Fax" placeholder="Fax eingeben" name="Fax" >
                                    </div> 
                                    <div class="form-group">
                                        <label for="pwd">E-Mail</label>
                                        <input type="text" class="form-control" id="E-Mail" placeholder="E-mail eingeben" name="E-Mail" >
                                    </div> 
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Beschäftigungsinformationen*</b></label>
                                    </div>
                                       <div> 
                                        <label for="pwd">Tätigkeitsfeld</label>
                                        <select class="form-control" id="Taetigkeitsfeld" name="Taetigkeitsfeld" required> 
                                            <option value="Taetigkeitsfeld auswählen">Tätigkeitsfeld wählen</option> 
                                            <option value="Männlich">Chef</option>
                                            <option value="Weiblich">Projektleitung</option>
                                            <option value="Divers">Handwerker/in Vollzeit</option>
                                            <option value="Divers">Handwerker/in Teilzeit</option>
                                            <option value="Divers">Handwerker/in Aushilfe</option>
                                            <option value="Divers">Praktikant/in</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">HandwerkskammerNr.</label>
                                        <input type="text" class="form-control" id="HandwerkskammerNr" placeholder="HandwerkskammerNr. eingeben" name="HandwerkskammerNr" >
                                    </div> 
                                    <div class="form-group">
                                        <label for="pwd">Arbeitsbeginn</label>
                                        <input type="text" class="form-control" id="Arbeitsbeginn" placeholder="Arbeitsbeginn: MM.JJJJ eingeben" name="Arbeitsbeginn" >
                                    </div> 
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Bankverbindung*</b></label>
                                    <div class="form-group">
                                        <label for="pwd">Bankname</label>
                                        <input type="text" class="form-control" id="Bankname" placeholder="Bankname eingeben" name="Bankname" >
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="pwd">Kontonummer</label>
                                        <input type="text" class="form-control" id="Kontonummer" placeholder="Kontonummer eingeben" name="Kontonummer" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Bankleitzahl</label>
                                        <input type="text" class="form-control" id="Bankleitzahl" placeholder="Bankleitzahl eingeben" name="Bankleitzahl" >
                                    </div>
                                    <br>
                                    <div class="form-group">
                                        <label for="pwd"><b>Notfallkontakt 1*</b></label>
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Vorname" placeholder="Notfallkontakt1_Vorname" name="Notfallkontakt1_Vorname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Nachname" placeholder="Notfallkontakt1_Nachname" name="Notfallkontakt1_Nachname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Telefeon</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Telefon" placeholder="Notfallkontakt1_Telefon" name="Notfallkontakt1_Telefon" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Mobil" placeholder="Notfallkontakt1_Mobil" name="Notfallkontakt1_Mobil" >
                                    </div>
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Notfallkontakt 2</b></label>
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Vorname" placeholder="Notfallkontakt2_Vorname" name="Notfallkontakt2_Vorname" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Nachname" placeholder="Notfallkontakt2_Nachname" name="Notfallkontakt2_Nachname" >
                                    <div class="form-group">
                                        <label for="pwd">Telefon</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Telefon" placeholder="Notfallkontakt2_Telefon" name="Notfallkontakt2_Telefon" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Mobil" placeholder="Notfallkontakt2_Mobil" name="Notfallkontakt2_Mobil" >
                                    </div><br>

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
  
    $Geschlecht = mysqli_real_escape_string($link, $_POST['geschlecht']);
    $Vorname = mysqli_real_escape_string($link, $_POST ['Vorname']);
    $Nachname = mysqli_real_escape_string($link, $_POST['Nachname']);
    $Geburtsdatum = mysqli_real_escape_string($link, $_POST['Geburtsdatum']);
    $Geburtsort = mysqli_real_escape_string($link, $_POST['Geburtsort']);
    $Steueridentifikationsnummer = mysqli_real_escape_string($link, $_POST['Steueridentifikationsnummer']);
    $Straße = mysqli_real_escape_string($link, $_POST['Straße']);
    $Hausnummer = mysqli_real_escape_string($link, $_POST['Hausnummer']);
    $Wohnort = mysqli_real_escape_string($link, $_POST['Wohnort']);
    $Postleitzahl = mysqli_real_escape_string($link, $_POST['Postleitzahl']);
    $Land = mysqli_real_escape_string($link, $_POST['Land']);
    $Telefon = mysqli_real_escape_string($link, $_POST['Telefon']);
    $Mobil = mysqli_real_escape_string($link, $_POST['Mobil']);
    $Fax = mysqli_real_escape_string($link, $_POST['Fax']);
    $Email = mysqli_real_escape_string($link, $_POST['Email']);
    $Taetigkeitsfeld = mysqli_real_escape_string($link, $_POST['Taetigkeitsfeld']);
    $HandwerkskammerNr = mysqli_real_escape_string($link, $_POST['HandwerkskammerNr']);
    $Arbeitsbeginn = mysqli_real_escape_string($link, $_POST['Arbeitsbeginn']);
    $Bankname = mysqli_real_escape_string($link, $_POST['Bankname']);
    $Kontonummer = mysqli_real_escape_string($link, $_POST['Kontonummer']);
    $Bankleitzahl = mysqli_real_escape_string($link, $_POST['Bankleitzahl']);
    $Notfallkontakt1_Vorname = mysqli_real_escape_string($link, $_POST['Notfallkontakt1_Vorname']);
    $Notfallkontakt1_Nachname = mysqli_real_escape_string($link, $_POST['Notfallkontakt1_Nachname']);
    $Notfallkontakt1_Telefon = mysqli_real_escape_string($link, $_POST['Notfallkontakt1_Telefon']);
    $Notfallkontakt1_Mobil = mysqli_real_escape_string($link, $_POST['Notfallkontakt1_Mobil']);
    $Notfallkontakt2_Vorname = mysqli_real_escape_string($link, $_POST['Notfallkontakt2_Vorname']);
    $Notfallkontakt2_Nachname = mysqli_real_escape_string($link, $_POST['Notfallkontakt2_Nachname']);
    $Notfallkontakt2_Telefon = mysqli_real_escape_string($link, $_POST['Notfallkontakt2_Telefon']);
    $Notfallkontakt2_Mobil = mysqli_real_escape_string($link, $_POST['Notfallkontakt2_Mobil']);

    $query = "INSERT INTO mitarbeiterdaten (geschlecht, Vorname, Nachname, Geburtsdatum, Geburtsort, 
    Steueridentifikationsnummer, Straße, Hausnummer, Wohnort, Postleitzahl, Land, Telefon, Mobil, Fax, Email, Taetigkeitsfeld, HandwerkskammerNr, Arbeitsbeginn, Bankname, Kontonummer, Bankleitzahl,
    Notfallkontakt1_Vorname, Notfallkontakt1_Nachname, Notfallkontakt1_Telefon, Notfallkontakt1_Mobil, Notfallkontakt2_Vorname, Notfallkontakt2_Nachname, Notfallkontakt2_Telefon, Notfallkontakt2_Mobil) VALUES
     ('$Geschlecht', '$Vorname', '$Nachname', '$Geburtsdatum', '$Geburtsort', '$Steueridentifikationsnummer', '$Straße', '$Hausnummer', '$Wohnort','$Postleitzahl' ,'$Land',
     '$Telefon', '$Mobil', '$Fax', '$Email',  '$Taetigkeitsfeld','$HandwerkskammerNr','$Arbeitsbeginn','$Bankname','$Kontonummer' ,'$Bankleitzahl' , '$Notfallkontakt1_Vorname', '$Notfallkontakt1_Nachname', '$Notfallkontakt1_Telefon'
     , '$Notfallkontakt1_Mobil', '$Notfallkontakt2_Vorname', '$Notfallkontakt2_Nachname', '$Notfallkontakt2_Telefon', '$Notfallkontakt2_Mobil')";

    if (mysqli_query($link, $query)) {
        // Daten erfolgreich in die Datenbank eingefügt, jetzt weiterleiten
        ?>
        <script type="text/javascript">
            window.location = "Mitarbeiterverwaltung.php"; // Hier erfolgt die Weiterleitung zur Seite "benutzerverwaltung.php"
        </script>
        <?php
        exit; // Beende das Skript nach der Weiterleitung  Push
    } else {
        echo "Fehler beim Speichern der Daten: " . mysqli_error($link);
    }
}

if (isset( $_POST["abbrechen"] ))
    {
        
        ?>
        <script type="text/javascript">
        window.location="Mitarbeiterverwaltung.php";

        </script>
        <?php
    }
?>


</html>
