<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$esito = $_GET['esito'] ?? '';
$id_utente = $_SESSION['user_id'];
$successo = false;

if ($esito === 'OK') {
    try {
        $pdo = new PDO("mysql:host=127.0.0.1;dbname=carrello", "root", "root");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Conferma dell'ordine: stato da 0 a 1
        $stmt = $pdo->prepare("UPDATE prodotti SET stato = 1 WHERE codice_utente = :uid AND stato = 0");
        $stmt->execute([':uid' => $id_utente]);

        $successo = true;
    } catch (PDOException $e) {
        $successo = false;
        $errore = "Errore database: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Esito Pagamento - Cyber Surfer</title>
    <link rel="stylesheet" href="form.css">
    
    <script type="text/javascript">
        // Funzione che parte dopo 5 secondi (5000 millisecondi)
        setTimeout(function() {
            window.location.href = "carrello.php";
        }, 5000);

        // Opzionale: un piccolo countdown visivo
        let secondi = 5;
        setInterval(function() {
            secondi--;
            if (secondi >= 0) {
                document.getElementById('countdown').innerHTML = secondi;
            }
        }, 1000);
    </script>
</head>
<body>
    <div style="text-align: center; margin-top: 100px; font-family: sans-serif;">
        <?php if ($successo): ?>
            <h1 style="color: green;">✔️ Pagamento Confermato!</h1>
            <p>Grazie <strong><?php echo htmlspecialchars($_SESSION['user_nome']); ?></strong>, il tuo ordine è andato a buon fine.</p>
        <?php else: ?>
            <h1 style="color: red;">❌ Pagamento non riuscito</h1>
            <p>Si è verificato un problema con la transazione o è stata annullata.</p>
        <?php endif; ?>

        <p style="margin-top: 20px; font-style: italic;">
            Verrai reindirizzato al carrello tra <span id="countdown" style="font-weight: bold;">5</span> secondi...
        </p>
        
        <br>
        <a href="carrello.php" style="display: inline-block; padding: 10px 20px; background: cornflowerblue; color: white; text-decoration: none; border-radius: 5px;">
            Torna subito al carrello
        </a>
    </div>
</body>
</html>