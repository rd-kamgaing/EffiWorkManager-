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

    

<?php
include("connection.php");
$id=$_GET ["Mitarbeiter_ID"];

$Geschlecht="";
$Vorname="";
$Nachname="";
$Geburtsdatum="";
$Geburtsort="";
$Steueridentifikationsnummer="";
$Straße="";
$Hausnummer="";
$Wohnort="";
$Postleitzahl="";
$Land="";
$Telefon="";
$Mobil="";
$Fax="";$Email="";
$Taetigkeitsfeld="";
$HandwerkskammerNr="";
$Arbeitsbeginn="";
$Bankname="";
$Kontonummer="";
$Bankleitzahl="";
$Notfallkontakt1_Vorname="";$Notfallkontakt1_Nachname="";$Notfallkontakt1_Telefon="";$Notfallkontakt1_Mobil="";
$Notfallkontakt2_Vorname="";$Notfallkontakt2_Nachname="";$Notfallkontakt2_Telefon="";$Notfallkontakt2_Mobil="";

$res=mysqli_query($link,"select * from mitarbeiterdaten where Mitarbeiter_ID=$id");
while($row=mysqli_fetch_array($res))
{
    $Geschlecht=$row["Geschlecht"];
    $Vorname=$row["Vorname"];
    $Nachname=$row["Nachname"];
    $Geburtsdatum=$row["Geburtsdatum"];
    $Geburtsort=$row["Geburtsort"];
    $Steueridentifikationsnummer=$row["Steueridentifikationsnummer"];
    $Straße=$row["Straße"];
    $Hausnummer=$row["Hausnummer"];
    $Wohnort=$row["Wohnort"];
    $Postleitzahl=$row["Postleitzahl"];
    $Land=$row["Land"];
    $Telefon=$row["Telefon"];
    $Mobil=$row["Mobil"];
    $Fax=$row["Fax"];$Email=$row["Email"];
    $Taetigkeitsfeld=$row["Taetigkeitsfeld"];
    $HandwerkskammerNr=$row["HandwerkskammerNr"];$Arbeitsbeginn=$row["Arbeitsbeginn"];
    $Bankname=$row["Bankname"];
    $Kontonummer=$row["Kontonummer"];
    $Bankleitzahl=$row["Bankleitzahl"];
    $Notfallkontakt1_Vorname=$row["Notfallkontakt1_Vorname"];$Notfallkontakt1_Nachname=$row["Notfallkontakt1_Nachname"];$Notfallkontakt1_Telefon=$row["Notfallkontakt1_Telefon"];$Notfallkontakt1_Mobil=$row["Notfallkontakt1_Mobil"];
    $Notfallkontakt2_Vorname=$row["Notfallkontakt2_Vorname"];$Notfallkontakt2_Nachname=$row["Notfallkontakt2_Nachname"];$Notfallkontakt2_Telefon=$row["Notfallkontakt2_Telefon"];$Notfallkontakt2_Mobil=$row["Notfallkontakt2_Mobil"];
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
            <a class="navbar-brand ps-3" href="index.html">EffiWorkManager</a>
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
                            <a class="nav-link" href="index.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Layouts
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="layout-static.html">Static Navigation</a>
                                    <a class="nav-link" href="layout-sidenav-light.html">Light Sidenav</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Pages
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="login.html">Login</a>
                                            <a class="nav-link" href="register.html">Register</a>
                                            <a class="nav-link" href="password.html">Forgot Password</a>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <a class="nav-link" href="charts.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a>
                            <a class="nav-link" href="benutzerverwaltung.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Benutzerverwaltung
                            </a>
                            <a class="nav-link" href="customer.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Kundendaten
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
                        <h1 class="mt-4">Hier können sie Ihre Mitarbeiterdaten bearbeiten.</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                          <li class="breadcrumb-item active">Tables</li>
                        </ol>
                        <div class="card mb-4">
                        </ol>
                        <div class="card mb-4">
                            </div>
                            <div class="card-body">
                            <div class="container">
                            <div class="col-lg-4">
                            <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                <b>Mitarbeiterdaten</b>
                            </div>
                            
                            <div class="card-body">  
                            <form action="" name="form1" method="post">
                            <div class="form-group">
                            <div class="form-group">
    <label for="pwd">Geschlecht</label>
    <select class="form-control" id="Geschlecht" name="Geschlecht" required>
        <option value="Geschlecht" <?php echo ($Geschlecht == 'Geschlecht') ? 'selected' : ''; ?>>Geschlecht auswählen</option>
        <option value="Männlich" <?php echo ($Geschlecht == 'Männlich') ? 'selected' : ''; ?>>Männlich</option>
        <option value="Weiblich" <?php echo ($Geschlecht == 'Weiblich') ? 'selected' : ''; ?>>Weiblich</option>
        <option value="Divers" <?php echo ($Geschlecht == 'Divers') ? 'selected' : ''; ?>>Divers</option>
    </select>
</div>

                                    <div>
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Vorname" placeholder="Vorname eingeben" name="Vorname" value="<?php echo $Vorname; ?>"> 
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Nachname" placeholder="Nachname eingeben" name="Nachname" value="<?php echo $Nachname; ?>"> 
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Geburtsdatum</label>
                                        <input type="text" class="form-control" id="Geburtsdatum" placeholder="Geburtsdatum eingeben: JJJJ-MM-TTTT" name="Geburtsdatum" value="<?php echo $Geburtsdatum; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Geburtsort</label>
                                        <input type="text" class="form-control" id="Geburtsort" placeholder="Geburtsort eingeben" name="Geburtsort" value="<?php echo $Geburtsort; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">SteuerID</label>
                                        <input type="text" class="form-control" id="Steueridentifikationsnummer" placeholder="Steueridentifikationsnummer eingeben" name="Steueridentifikationsnummer" value="<?php echo $Steueridentifikationsnummer; ?>" >
                                    </div>
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Kontaktdaten*</b></label>
                                    <div class="form-group">
                                        <label for="pwd">Straße</label>
                                        <input type="text" class="form-control" id="Straße" placeholder="Straße eingeben" name="Straße" value="<?php echo $Straße; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Hausnummer</label>
                                        <input type="text" class="form-control" id="Hausnummer" placeholder="Hausnummer eingeben" name="Hausnummer" value="<?php echo $Hausnummer; ?>" >
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Wohnort</label>
                                        <input type="text" class="form-control" id="Wohnort" placeholder="Wohnort eingeben" name="Wohnort"  value="<?php echo $Wohnort; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Postleitzahl</label>
                                        <input type="text" class="form-control" id="Postleitzahl" placeholder="Postleitzahl eingeben" name="Postleitzahl" value="<?php echo $Postleitzahl; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Land</label>
                                        <input type="text" class="form-control" id="Land" placeholder="Land eingeben" name="Land" value="<?php echo $Land; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Telefon</label>
                                        <input type="text" class="form-control" id="Telefon" placeholder="Telefon eingeben" name="Telefon" value="<?php echo $Telefon; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Mobil" placeholder="Mobil eingeben" name="Mobil" value="<?php echo $Mobil; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Fax</label>
                                        <input type="text" class="form-control" id="Fax" placeholder="Fax eingeben" name="Fax" value="<?php echo $Fax; ?>">
                                    </div> 
                                    <div class="form-group">
                                        <label for="pwd">Email</label>
                                        <input type="text" class="form-control" id="Email" placeholder="E-mail eingeben" name="Email" value="<?php echo $Email; ?>">
                                    </div> 
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Beschäftigungsinformationen*</b></label>
                                    </div>
                                       
                                        <div class="form-group">
                                    <label for="Taetigkeitsfeld">Tätigkeitsfeld</label>
                                    <select class="form-control" id="Taetigkeitsfeld" name="Taetigkeitsfeld" required>
                                        <option value="Taetigkeitsfeld auswählen" <?php echo ($Taetigkeitsfeld == 'Tätigkeitsfeld auswählen') ? 'selected' : ''; ?>>Tätigkeitsfeld auswählen</option>
                                        <option value="Chef" <?php echo ($Taetigkeitsfeld == 'Chef') ? 'selected' : ''; ?>>Chef</option>
                                        <option value="Projektleitung" <?php echo ($Taetigkeitsfeld == 'Projektleitung') ? 'selected' : ''; ?>>Projektleitung</option>
                                        <option value="Handwerker/in Vollzeit" <?php echo ($Taetigkeitsfeld == 'Handwerker/in Vollzeit') ? 'selected' : ''; ?>>Handwerker/in Vollzeit</option>
                                        <option value="Handwerker/in Teilzeit" <?php echo ($Taetigkeitsfeld == 'Handwerker/in Teilzeit') ? 'selected' : ''; ?>>Handwerker/in Teilzeit</option>
                                        <option value="Handwerker/in Aushilfe" <?php echo ($Taetigkeitsfeld == 'Handwerker/in Aushilfe') ? 'selected' : ''; ?>>Handwerker/in Aushilfe</option>
                                        <option value="Praktikant/in" <?php echo ($Taetigkeitsfeld == 'Praktikant/in') ? 'selected' : ''; ?>>Praktikant/in</option>
                                    </select>
                                </div>

                                    <div class="form-group">
                                        <label for="pwd">HandwerkskammerNr.</label>
                                        <input type="text" class="form-control" id="HandwerkskammerNr" placeholder="HandwerkskammerNr. eingeben" name="HandwerkskammerNr" value="<?php echo $HandwerkskammerNr; ?>">
                                    </div> 
                                    <div class="form-group">
                                        <label for="pwd">Arbeitsbeginn</label>
                                        <input type="text" class="form-control" id="Arbeitsbeginn" placeholder="Arbeitsbeginn: MM.JJJJ eingeben" name="Arbeitsbeginn" value="<?php echo $Arbeitsbeginn; ?>">
                                    </div> 
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Bankverbindung*</b></label>
                                    <div class="form-group">
                                        <label for="pwd">Bankname</label>
                                        <input type="text" class="form-control" id="Bankname" placeholder="Bankname eingeben" name="Bankname" value="<?php echo $Bankname; ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="pwd">Kontonummer</label>
                                        <input type="text" class="form-control" id="Kontonummer" placeholder="Kontonummer eingeben" name="Kontonummer" value="<?php echo $Kontonummer; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Bankleitzahl</label>
                                        <input type="text" class="form-control" id="Bankleitzahl" placeholder="Bankleitzahl eingeben" name="Bankleitzahl" value="<?php echo $Bankleitzahl; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd"><b>Notfallkontakt 1*</b></label>
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Vorname" placeholder="Notfallkontakt1_Vorname" name="Notfallkontakt1_Vorname" value="<?php echo $Notfallkontakt1_Vorname; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Nachname" placeholder="Notfallkontakt1_Nachname" name="Notfallkontakt1_Nachname" value="<?php echo $Notfallkontakt1_Nachname; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Telefon</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Telefon" placeholder="Notfallkontakt1_Telefon" name="Notfallkontakt1_Telefon" value="<?php echo $Notfallkontakt1_Telefon; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Notfallkontakt1_Mobil" placeholder="Notfallkontakt1_Mobil" name="Notfallkontakt1_Mobil" value="<?php echo $Notfallkontakt1_Mobil; ?>">
                                    </div>
                                    <div class="form-group"><br>
                                        <label for="pwd"><b>Notfallkontakt 2</b></label>
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Vorname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Vorname	" placeholder="Notfallkontakt2_Vorname" name="Notfallkontakt2_Vorname" value="<?php echo $Notfallkontakt2_Vorname; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Nachname</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Nachname" placeholder="Notfallkontakt2_Nachname" name="Notfallkontakt2_Nachname" value="<?php echo $Notfallkontakt2_Nachname; ?>">
                                    <div class="form-group">
                                        <label for="pwd">Telefon</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Telefon" placeholder="Notfallkontakt2_Telefon" name="Notfallkontakt2_Telefon" value="<?php echo $Notfallkontakt2_Telefon; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pwd">Mobil</label>
                                        <input type="text" class="form-control" id="Notfallkontakt2_Mobil" placeholder="Notfallkontakt2_Mobil" name="Notfallkontakt2_Mobil" value="<?php echo $Notfallkontakt2_Mobil; ?>">
                                    </div>

                                    <br>
                                    <button type="submit" name="update" class="btn btn-success">Änderungen übernehmen</button>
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
    if (isset( $_POST["update"] ))
    {
        mysqli_query($link,"update mitarbeiterdaten set Geschlecht='$_POST[Geschlecht]', Vorname='$_POST[Vorname]', Nachname='$_POST[Nachname]', Geburtsdatum='$_POST[Geburtsdatum]'
        ,Geburtsort='$_POST[Geburtsort]', Steueridentifikationsnummer='$_POST[Steueridentifikationsnummer]', Straße='$_POST[Straße]', Hausnummer='$_POST[Hausnummer]', Wohnort='$_POST[Wohnort]'
        ,Postleitzahl='$_POST[Postleitzahl]', Land='$_POST[Land]', Telefon='$_POST[Telefon]', Mobil='$_POST[Mobil]', Fax='$_POST[Fax]'
        ,Email='$_POST[Email]', Taetigkeitsfeld='$_POST[Taetigkeitsfeld]', HandwerkskammerNr='$_POST[HandwerkskammerNr]', Arbeitsbeginn='$_POST[Arbeitsbeginn]', Bankname='$_POST[Bankname]'
        ,Kontonummer='$_POST[Kontonummer]', Bankleitzahl='$_POST[Bankleitzahl]', Notfallkontakt1_Vorname='$_POST[Notfallkontakt1_Vorname]'
        ,Notfallkontakt1_Nachname='$_POST[Notfallkontakt1_Nachname]' ,Notfallkontakt1_Telefon='$_POST[Notfallkontakt1_Telefon]' ,Notfallkontakt1_Mobil='$_POST[Notfallkontakt1_Mobil]'
        ,Notfallkontakt2_Vorname='$_POST[Notfallkontakt2_Vorname]',Notfallkontakt2_Nachname='$_POST[Notfallkontakt2_Nachname]',Notfallkontakt2_Telefon='$_POST[Notfallkontakt2_Telefon]',Notfallkontakt2_Mobil='$_POST[Notfallkontakt2_Mobil]' where Mitarbeiter_ID=$id");
        ?>
        <script type="text/javascript">
        window.location="Mitarbeiterverwaltung.php";

        </script>
        <?php
    }
    ?>


</script>

</html>
