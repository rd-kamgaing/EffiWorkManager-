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
        <title>Dashboard - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">EffiWorkManager</a>
            <!-- Sidebar Toggle-->
            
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
                        <li><a class="dropdown-item" href="login.html">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
       
                    <div class="sb-sidenav-footer">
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
          
            <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Deine Seite</title>
                    <style>
                        body {
                            background-color: #212529;
                            margin: 0;
                            padding: 70px 0 0 0;
                            display: flex;
                            flex-direction: column;
                            align-items: center; /* Zentrierung von Inhalten horizontal */
                            justify-content: center; /* Zentrierung von Inhalten vertikal */
                            height: 200vh;
                            color: #ffffff;
                            font-family: Arial, sans-serif;
                        }
                     
                        main {
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            justify-content: center;
                            padding: 0px;
                            flex: 0; /* Alle Elemente nehmen den verfügbaren Platz gleichmäßig ein */
                        }
                
                        .button-container {
                            display: flex;
                            flex-direction: row; /* Änderung zu row, um zwei Boxen oben und zwei unten zu haben */
                            align-items: center;
                            justify-content: center;
                            z-index: 1;
                            width: 100%; /* Breite auf 100% setzen, um sicherzustellen, dass es die gesamte Breite einnimmt */
                            flex: 1; /* Alle Elemente nehmen den verfügbaren Platz gleichmäßig ein */
                        }
                
                        .button {
                            margin: 10px;
                            padding: 75px 0px;
                            background-color: #6b6b6b;
                            color: #ffffff;
                            border: none;
                            border-radius:15px;
                            cursor: pointer;
                            font-size: 20px;
                            text-decoration: none;
                            display: inline-block;
                            min-width: 200px;
                            text-align: center; /* Zentrierung des Textes */
                            flex: 1; /* Alle Elemente nehmen den verfügbaren Platz gleichmäßig ein */
                        }
                        .button:hover {
                            background-color: #343435;
                        }
                    </style>
                </head>
                <body>
                    <main>

                    <div class="button-container">
                    <a class="button" href="report.php">Report</a>

                    </div>

                    
                        <div class="button-container">
                       
                            <a class="button" href="zeiterfassung.php">Arbeitszeiterfassung</a>
                            <a class="button" href="kosten.php">Kosten anlegen</a>
                            </div>
                            <div class="button-container">
                            <a class="button" href="urlaubs.php">Urlaub anlegen</a>
                            <a class="button" href="urlaubsgehnemigung.php">Urlaub genehmigen</a>
                        </div>
                        <div class="button-container">
                        <a class="button" href="benutzerverwaltung.php">Benutzerverwaltung</a>
                        <a class="button" href="customer.php">Kundenverwaltung</a>
                            
                           
                        </div>
                        <div class="button-container">

                        <a class="button" href="auftrag.php">Aufträge</a>
                            <a class="button" href="Mitarbeiterverwaltung.php">Mitarbeiterdaten</a>
                          
                        </div>
                    </main>
                </body>
                </head>
              
                
                       
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; EffiWorkManager</div>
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/chart-area-demo.js"></script>
        <script src="assets/demo/chart-bar-demo.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>