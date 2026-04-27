<?php
session_start();

// Controllo sicurezza: l'utente è loggato?
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: carrello.php");
    exit();
}

$id_prodotto_da_cancellare = $_GET['id'];
$id_utente_loggato = $_SESSION['user_id'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=carrello", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query di cancellazione
    // Nota: aggiungiamo codice_utente per sicurezza, così un utente 
    // non può cancellare i prodotti di un altro indovinando l'ID!
    $sql = "DELETE FROM prodotti WHERE id_prodotto = :id AND codice_utente = :uid";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'  => $id_prodotto_da_cancellare,
        ':uid' => $id_utente_loggato
    ]);

    // Reindirizzamento immediato al carrello
    header("Location: carrello.php");
    exit();

} catch (PDOException $e) {
    echo "Errore durante la rimozione: " . $e->getMessage();
}
?>