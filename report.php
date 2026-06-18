<?php
        // Starte die Session
        session_start();

        // Überprüfe, ob der Benutzer angemeldet ist
        if (isset($_SESSION['MitarbeiterID'])) {
            // Überprüfe die Berechtigungen des Benutzers
            $position = $_SESSION['Position'];

            // Hier sind Beispielbedingungen, die du anpassen kannst
            if ($position === 'Administrator' || $position === 'Projektmanager') {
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
        <link rel="stylesheet" href="/css/Report.css">
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

        <!--Ermöglich das Download des Reports-->
        <script src="https://rawgit.com/eKoopmans/html2pdf/master/dist/html2pdf.bundle.js"></script>

        <script src="/js/report.js"></script>
         <!-- Chart.js -->
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                        <h1 class="mt-4">Report</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                           
                        </ol>
                        <!--BODY dASHBOARD-->
                        <label for="zeitraum">Zeitraum auswählen:</label>
                        <select id="zeitraum">
                            <option value="heute">Heute</option>
                            <option value="woche">Diese Woche</option>
                            <option value="monat">Dieser Monat</option>
                        </select>
                        <table>
                                    <thead>
                                        <tr>
                                            <th>Datum</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="date" name="data[0][entry_date]"></td>
                                        </tr>
                                        <!-- Weitere Datensätze hier -->
                                    </tbody>
                                </table>
                    </div>
                        <div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <!-- Fügen Sie einen Button hinzu, der die PDF-Erstellung auslöst -->
        <a href="#" onclick="generatePDF()" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

<script>
        function generatePDF() {
            // Ziel-Div oder HTML-Element, das in PDF umgewandelt werden soll
            var element = document.body;

            // Optionen für die PDF-Generierung
            var options = {
                margin: 10,
                filename: 'dashboard_report.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };

            // Tatsächliche PDF-Generierung
            html2pdf(element, options);
        }
    </script>

<div class="content-container">
<!-- Content Row -->
<div class="row">

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">

            <?php include('getGearbeiteteStunden.php'); ?>
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Stundenaufwand</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $gearbeiteteStunden; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        <?php include('getAufträgeReport.php'); ?>
                        Anzahl der aktuellen Aufträgen</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $aktuelleAufträge; ?></div>
                    </div>
                    <div class="col-auto">
                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- Earnings (Monthly) Card Example -->
   <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                        <?php include('getKostenÜbersicht.php'); ?>

                                       <div class="row no-gutters align-items-center">
                                      <div class="col-auto">
                                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Kostenübersicht</div>
                                        <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $gesamtkosten; ?></div>
                                        
                                    </div>
                                 </div>

                                        </div>
                                        <div class="col-auto">
                                        <i class="fa-solid fa-euro-sign"></i>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            <?php include('getabgeschlosseneAufträge.php'); ?>
                                               Anzahl der abgeschlossenen Aufträge</div>
                                        <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo $abgeschlosseneAufträge?></div>
                                                </div>
                                             
                                            </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fa-solid fa-face-grin-hearts"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
</div>
<!-- Content Row -->
<div class="row">

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "benutzer";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Verbindung zur Datenbank fehlgeschlagen: " . $conn->connect_error);
}

// Benutzerdaten aus der Datenbank abrufen
$sql = "SELECT datum, SUM(Gesamtkosten) AS Gesamtkosten FROM kosten GROUP BY datum";
$result = $conn->query($sql);

$days = [];
$costs = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Annahme: Datum ist in der Spalte 'datum'
        $days[] = $row['datum'];
        $costs[] = $row['Gesamtkosten'];
    }
} else {
    echo "Keine Benutzerdaten gefunden.";
}

$conn->close();
?>

<!-- Area Chart -->
<div class="col-xl-6 col-lg-6">
    <div class="card shadow mb-4"  style ="height:464px;">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Kostenübersicht</h6>
            <select id="timeInterval1" name="timeInterval1">
                <option value="day">Tag</option>
                <option value="week">Kalenderwoche</option>
                <option value="month">Monat</option>
                <option value="year">Jahr</option>
            </select>
        </div>
        <!-- Card Body -->
        <div class="card-body">
            <div class="chart-area"  style ="height:600px; padding:100px 0 0 0">
                <canvas id="myAreaChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- KOSTENGRAPHIK -->
<!-- JavaScript-Code für das Liniendiagramm -->
<script>
    var ctx = document.getElementById('myAreaChart').getContext('2d');
    var myLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($days); ?>,
            datasets: [{
                label: 'Kosten',
                data: <?php echo json_encode($costs); ?>,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
            }]
        },
        options: {
            scales: {
                x: [{
                    type: 'time',
                    time: {
                        unit: 'day',
                        parser: 'YYYY-MM-DD', 
                        tooltipFormat: 'll', 
                    }
                }],
                y: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>
<!--BIS HIER-->

<!--FÜR DEN PIECHART-->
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
$sql = "SELECT * FROM auftrag";
$result = $conn->query($sql);

$aktuelleAufträge = 0;
$anstehendeAufträge = 0;
$abgeschlosseneAufträge = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        switch ($row['Auftragsstatus']) {
            case 'aktuell':
                $aktuelleAufträge++;
                break;
            case 'anstehende':
                $anstehendeAufträge++;
                break;
            case 'abgeschlossen':
                $abgeschlosseneAufträge++;
                break;
        }
    }
} else {
    echo "Keine Aufträge gefunden.";
}

$conn->close();
?>

<!-- Pie Chart -->
<div class="col-xl-6 col-lg-6">
    <div class="card shadow mb-4">
        <!-- Card Header - Dropdown -->
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Auftragsstatus</h6>
            <select id="timeInterval2" name="timeInterval2">
                <option value="day">Tag</option>
                <option value="week">Kalenderwoche</option>
                <option value="month">Monat</option>
                <option value="year">Jahr</option>
            </select>
        </div>
        <!-- Card Body -->
        <div class="card-body" style ="height:400px;">
    <div class="chart-pie pt-4 pb-2" style ="height:300px;">
        <canvas id="myPieChart"  ></canvas>
    </div>
    <div class="mt-4 text-center small">
        <span class="mr-2">
            <i class="fas fa-circle text-warning"></i> aktuelle
        </span>
        <span class="mr-2">
            <i class="fas fa-circle text-info"></i> anstehende
        </span>
        <span class="mr-2">
            <i class="fas fa-circle text-success"></i> abgeschlossene
        </span>
    </div>
</div>

<!-- JavaScript-Code für die Piechart -->
<script>
    var ctx = document.getElementById('myPieChart').getContext('2d');
    var myPieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: [],
            datasets: [{
                data: [<?php echo $aktuelleAufträge; ?>, <?php echo $anstehendeAufträge; ?>, <?php echo $abgeschlosseneAufträge; ?>],
                backgroundColor: ['rgba(255, 193, 7, 0.8)', 'rgba(75, 192, 192, 0.8)', 'rgba(40, 167, 69, 0.8)'],
            }]
        },
        options: {
            legend: {
                display: false
            }
        }
    });
</script>
    </div>
</div>

</div>






 <!-- Content Row -->
 <div class="row">
                    
                   <!-- Content Column -->
                   <div class="col-lg-6 mb-4">
    <!-- Auftragsstatus durch Id finden -->
    <div class="card shadow mb-4" >
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Auftrag</h6>
            <br>
            <label for="auftragsId">Auftrags-ID:</label>
            <input type="text" id="auftragsId" name="auftragsId" placeholder="Geben Sie die Auftrags-ID ein">
            <button onclick="anzeigenStatus()" class="bg-success text-white" style="border-radius: 10px;">Status anzeigen</button>
        </div>
        <div class="card-body">
            <!-- Progressbar -->
            <div class="progress" style="height: 25px;">
                <div id="progressbar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript-Code für die Fortschrittsanzeige -->
<script>
    function anzeigenStatus() {
        var auftragsId = document.getElementById('auftragsId').value;
        var progressbar = document.getElementById('progressbar');

        // AJAX-Anfrage, um den Auftragsstatus asynchron abzurufen
        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'auftragstatus.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function () {
            if (xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);

                // Statusnamen direkt in die Fortschrittsanzeige einfügen
                progressbar.innerHTML = response.status;

                // Fortschrittsbalken je nach Status aktualisieren
                switch (response.status) {
                    case 'aktuell':
                        updateProgress(20, 'bg-warning');
                        break;
                    case 'anstehende':
                        updateProgress(50, 'bg-info');
                        break;
                    case 'abgeschlossen':
                        updateProgress(100, 'bg-success');
                        break;
                    default:
                        updateProgress(0, 'bg-danger');
                }
            }
        };
        xhr.send('auftragsId=' + auftragsId);
    }

    function updateProgress(width, colorClass) {
        var progressbar = document.getElementById('progressbar');
        progressbar.style.width = width + '%';
        progressbar.setAttribute('aria-valuenow', width);
        progressbar.classList.remove('bg-warning', 'bg-info', 'bg-success', 'bg-danger');
        progressbar.classList.add(colorClass);
    }
</script>






<!-- Importieren Sie jQuery und Bootstrap JS für die Funktionalität -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>


                        

<div id="report">
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>

    </body>
</html>