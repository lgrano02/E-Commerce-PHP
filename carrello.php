<html>

<body>
          <?php
session_start();
          ?>
    <link rel="stylesheet" href="form.css">
    <script type="text/javascript" src="java.js"> </script>
    <header>
        <div class="head">
            <img src="Cyber Surfer.png">
            <h1 id="title">CYBER SURFER S.R.L</h1>
            <em>Technology and beyond</em>
        </div>
    </header>

    <nav>
      <div class="navbar">
          <a href="Homepage.php">Homepage</a>
          <div class="subnav">
            <button class="subnavbtn">Servizi <i class="fa fa-caret-down"></i></button>
            <div class="subnav-content">
              <a target = "_blank" href="affitta.php">Affitta il tuo server</a>
              <a target = "_blank" href="compra.php">Compra il tuo server</a>
            </div>
          </div>
          <div class="subnav">
            <button class="subnavbtn">Componenti pc <i class="fa fa-caret-down"></i></button>
            <div class="subnav-content">
              <a target = "_blank" href="processori.php">Processore</a>
              <a target = "_blank" href="Svideo.php">Scheda video</a>
              <a target = "_blank" href="ram.php">Ram</a>
              <a target = "_blank" href="smadre.php">Scheda madre</a>
            </div>
          </div>
          <div class="subnav">
            <button class="subnavbtn">Iscriviti <i class="fa fa-caret-down"></i></button>
            <div class="subnav-content">
              <a target = "_blank" href="login.php">Login</a>
              <a target = "_blank" href="iscrizione.php">Iscriviti</a>
            </div>
          </div>
          <a target = "-blank" href="carrello.php">Carrello</a>
          <a href="storico.php">Storico Ordini</a>
        <?php include 'user_header.php'; ?>
        </div>
  </nav>

  <main>
  <table border='2'> 
      <thead>
          <tr>
          <th>CODICE</th>
          <th>QUANTITÀ</th>
          <th>PREZZO</th>
          <th>ELIMINA </th>
          </tr>
      <thead>
      <tbody>
        <?php

// Se l'utente non è loggato, rimandalo al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id_utente_loggato = $_SESSION['user_id'];
$totale = 0; // Variabile per accumulare il prezzo totale

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=carrello", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepariamo la query con i filtri necessari
    $sql = "SELECT id_prodotto, nome, prezzo, quantita 
            FROM prodotti 
            WHERE codice_utente = :uid AND stato = 0";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $id_utente_loggato]);
    $prodotti = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Iniziamo a stampare la tabella
    if (count($prodotti) > 0) {
        foreach ($prodotti as $item) {
            // Calcoliamo il totale riga per riga
            $subtotale = $item['prezzo'] * $item['quantita'];
            $totale += $subtotale;

            echo "<tr>";
            echo "<td>" . htmlspecialchars($item['nome']) . "</td>";
            echo "<td>" . $item['quantita'] . "</td>";
            echo "<td>" . number_format($item['prezzo'], 2, ',', '.') . " €</td>";
            // tasto per rimuovere il prodotto
echo "<td><a href='rimuovi.php?id=" . $item['id_prodotto'] . "' onclick='return confirm(\"Vuoi davvero rimuovere questo prodotto?\")'>🗑️</a></td>";            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Il tuo carrello è vuoto.</td></tr>";
    }

    $pdo = null;
} catch (PDOException $e) {
    echo "Errore: " . $e->getMessage();
}
?>

<?php if ($totale > 0): ?>
    <tr>
        <td colspan="2"><strong>TOTALE</strong></td>
        <td colspan="2"><strong><?php echo number_format($totale, 2, ',', '.'); ?> €</strong></td>
    </tr>
<?php endif; ?>
        </tbody>
  </table>
    <form action="ordina.php" method="post">
      <button type="submit" name="azione" value="lancia" style="display: inline-block; padding: 10px 20px; background: cornflowerblue; color: white; text-decoration: none; border-radius: 5px; margin-left:45%;">Procedi al checkout</button>
    </form>
	</main>

  <br> <br> <br> <br>

<footer>
  <div class="contatti">
  <h4>I nostri contatti</h4>
  &#9993 <a  id="mail" href= "mailto:cybersurfer@gmail.com">CyberSurfer@gmail.com</a> <br><br>
  &phone; +390574532118
  </div>
  <div class="social">
  <h4>I nostri social</h4>  
  <a href="#" class="fa fa-instagram"></a>
  <a href="https://www.facebook.com" target='_blank'><img alt='La nostra pagina Facebook' title='La nostra pagina Facebook' src='https://lh4.googleusercontent.com/-tutkZx_njkw/UHkrNF2q4gI/AAAAAAAAbKg/ksbdkxVuIj4/s45/facebook.jpg'/></a> &nbsp
  <a href="#" class="fa fa-instagram"></a>
  <a href="https://www.instagram.com" target='_blank'><img alt='La nostra pagina Instagram' title='La nostra pagina Instagram' src='72a3d9408d41335f39e9f014dc35cf44.png' width="60px"/></a>
  </div>
</footer>
<br> <br> <br>
<div class="comearrivare">
<p class="textfoot">Siamo un'azienda nata nel 2010 a Cesena con l'intenzione di fornire servizi di affitto o acquisto di server. <br>
          Nel 2016, dato l'alto gradimento, abbiamo deciso di aprire il nostro negozio di assistenza informatica e pc building.<br>
          Sul nostro sito puoi trovare le informazioni relative ai nostri servizi di housing e hosting insieme alla possibilità <br>
          di configurare la parte hardware del pc dei tuoi sogni. Ci trovi a Cesena in Via Cervese 971.
      </p>
<div class="wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3">
<iframe src="https://www.google.com/maps/embed?pb=!4v1622647115667!6m8!1m7!1sIrsFnPfW_qC05675raZCiw!2m2!1d44.15123505079507!2d12.26025864539032!3f312.0996718349501!4f1.8720027298170834!5f0.7820865974627469" width="500" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>



    </body>
    </html>
