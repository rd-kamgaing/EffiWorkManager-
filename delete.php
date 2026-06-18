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

<?php
include("connection.php");
$id=$_GET ["mitarbeiterid"];
mysqli_query($link,"delete from mitarbeiter where mitarbeiterid=$id");
?>

<script type="text/javascript">
window.location="benutzerverwaltung.php";
</script>

<?php
include("connection.php");
$id=$_GET ["kundenid"];
mysqli_query($link,"delete from customer where kundenid=$id");
?>

<script type="text/javascript">
window.location="customer.php";

</script>