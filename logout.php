<?php
session_start();
session_destroy(); // Distrugge la sessione
header("Location: login.php"); // Torna al login
exit();
?>