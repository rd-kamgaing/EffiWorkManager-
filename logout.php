<?php
// Starte die Session
session_start();

// Überprüfe, ob der Benutzer eingeloggt ist
if(isset($_SESSION['Vorname'])){
    // Hole den Benutzernamen
    $vorname = $_SESSION['Vorname'];

    // Beende die Session
    session_unset();
    session_destroy();

    // Lösche das Session-Cookie
    setcookie("PHPSESSID", "", time() - 3600, "/");
} else {
    // Falls der Benutzer nicht eingeloggt ist, leite ihn zur Login-Seite weiter
    header("Location: login.html");
    exit();
}
?>


<!DOCTYPE html>
<html lang="de" dir="ltr">
  <head>
    <meta charset="utf-8">
    <title>Logout</title>
  </head>
  <body>
    <div>
      <p><?php echo $vorname; ?>, Sie wurden erfolgreich abgemeldet!</p>
      <p>Sie werden in Kürze zur Login-Seite weitergeleitet. Falls nicht, klicken Sie <a href="login.html">hier</a>.</p>
    </div>

    <script>
      // Verzögerte Weiterleitung mit JavaScript
      setTimeout(function(){
        window.location.href = "login.html";
      }, 5000); // 5000 Millisekunden = 5 Sekunden
    </script>
  </body>
</html>