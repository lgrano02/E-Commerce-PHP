<?php
session_start();

// 1. Controllo sicurezza
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_utente = $_SESSION['user_id'];

// 2. CALCOLO DEL TOTALE REALE DAL DATABASE
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=carrello", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Sommiamo prezzo * quantita per i prodotti non ancora acquistati (stato 0)
    $stmt = $pdo->prepare("SELECT SUM(prezzo * quantita) as totale_carrello FROM prodotti WHERE codice_utente = :uid AND stato = 0");
    $stmt->execute([':uid' => $id_utente]);
    $risultato = $stmt->fetch(PDO::FETCH_ASSOC);

    $totale_reale = $risultato['totale_carrello'] ?? 0;

    if ($totale_reale <= 0) {
        echo "<script>alert('Il carrello è vuoto!'); window.location.href='carrello.php';</script>";
        exit();
    }

    // NEXI VUOLE L'IMPORTO IN CENTESIMI (Es: 10.50€ diventa 1050)
    $importoNexi = (int)(round($totale_reale, 2) * 100);

} catch (PDOException $e) {
    die("Errore calcolo totale: " . $e->getMessage());
}

// 3. CONFIGURAZIONE NEXI (Dati dal tuo esempio)
$ALIAS = 'ALIAS_WEB_00100098'; // Sostituisci con il tuo reale
$CHIAVESEGRETA = 'MW4198ABULED09653TXJPIZQC1RPVGJL';

$requestUrl = "https://int-ecommerce.nexi.it/ecomm/ecomm/DispatcherServlet";

// Definisci dove devono tornare (modifica i percorsi se necessario)
$merchantServerUrl = "http://localhost/Elaborato_esame_informatica_Grano/"; 

$codTrans = "CS-" . $id_utente . "-" . date('YmdHis'); // ID Univoco: CyberSurfer-IDUtente-Data
$divisa = "EUR";

// 4. CALCOLO MAC (Fondamentale l'ordine dei parametri!)
$mac = sha1('codTrans=' . $codTrans . 'divisa=' . $divisa . 'importo=' . $importoNexi . $CHIAVESEGRETA);

$requestParams = array(
    'alias'    => $ALIAS,
    'importo'  => $importoNexi,
    'divisa'   => $divisa,
    'codTrans' => $codTrans,
    'url'      => $merchantServerUrl . "esito.php",   // Pagina successo
    'url_back' => $merchantServerUrl . "annullo.php", // Pagina annullamento
    'mac'      => $mac
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trasferimento a Nexi...</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .loader { border: 8px solid #f3f3f3; border-top: 8px solid cornflowerblue; border-radius: 50%; width: 50px; height: 50px; animation: spin 2s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body onload="document.getElementById('nexiForm').submit();">
    
    <h2>Reindirizzamento al pagamento sicuro...</h2>
    <div class="loader"></div>
    <p>Non chiudere la pagina, verrai trasferito tra pochi istanti.</p>

    <form id="nexiForm" method='POST' action='<?php echo $requestUrl ?>'>
        <?php foreach ($requestParams as $name => $value) { ?>
            <input type='hidden' name='<?php echo $name; ?>' value='<?php echo htmlentities($value); ?>' />
        <?php } ?>
        <noscript>
            <input type='submit' value='Clicca qui se non vieni reindirizzato' />
        </noscript>
    </form>
</body>
</html>