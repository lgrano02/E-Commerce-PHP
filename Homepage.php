<!DOCTYPE html>
<html>
  <link rel="stylesheet" href="form.css"> 
  <script type="text/javascript" src="java.js"> </script>

    <body>
<?php
session_start();
try {
    $pdo = new PDO("mysql:host=127.0.0.1", "root", "root");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $dbname = "carrello";

    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
    $pdo->exec("USE $dbname");

    $sqlUtenti = "CREATE TABLE IF NOT EXISTS utenti(
        codice int(11) PRIMARY KEY AUTO_INCREMENT,
        nome varchar(19), 
        cognome varchar(20), 
        indirizzo varchar(30), 
        Email varchar(30), 
        IndirizzoFatturazione varchar(30), 
        Cellulare varchar(20), 
        DataNascita date, 
        RagioneSociale varchar(40), 
        psw varchar(30)
    )";
    $pdo->exec($sqlUtenti);

    $sqlProdotti = "CREATE TABLE IF NOT EXISTS prodotti(
        id_prodotto int(11) PRIMARY KEY AUTO_INCREMENT,
        codice_utente int(11), 
        nome varchar(20), 
        prezzo float,
        CONSTRAINT fk_utente_carrello FOREIGN KEY (codice_utente) REFERENCES utenti(codice) ON DELETE CASCADE
    )";
    $pdo->exec($sqlProdotti);

    // echo "Struttura creata con successo! I dati esistenti sono stati preservati.";

} catch (PDOException $e) {
    echo "Errore durante la creazione: " . $e->getMessage();
}

$pdo = null;   
      ?>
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
            <h1 id="titscegliere">Perchè scegliere Cyber Surfer per il tuo servizio software</h1>
          <div class="scegliere">
            <div class="performante"> <img src="performante.PNG" style="width: 200px;"> 
            <h4> Ottimo rappporto qualità-prezzo per la tua <br> infrastruttra cloud (IaaS)</h4>
            </div>
            <div class="sicuro"> <img src="sicuro.PNG" style="width: 200px;"> 
            <h4> La privacy è importante per noi, infatti <br> aggiorniamo costantemente i nostri sistemi in base alla normativa in vigore più recente</h4>
            </div>
            <div class="semplice"> <img src="semplice.PNG" style="width: 200px;"> 
            <h4> Interfaccia semplice e fruibile per tutti, <br> dai più esperti a chi si approccia per la prima volta <br> a questi servizi</h4>
            </div>
            <div class="supporto"> <img src="supproto.PNG" style="width: 200px;"> 
            <h4> Grazie al nostro servizio di call center <br> avrai sempre a disposizione il supporto necessario</h4>
            </div>
          </div>

          <div class="servizi">
          <div class="service1">
            <h4 class="tits1"> Server dedicati</h4>
            <p class="text"> 
              - Creato in europa <br>
              - Soluzione IaaS flessibile <br> e all'avanguardia <br>
              - Supporto 24/7 incluso grazie <br> al nostro servizio di call center <br>
            </p>
            <p><button class="buttons1"> <a class="buttonss1" href="compra.php">Vai al servizio</button></p></a>
          </div>
          <div class="service2">
            <h4 class="tits2"> Compute Engine</h4>
            <p class="text"> 
              - Fatturazione a consumo con precisione al minuto<br>
              - Integrazione cloud e API <br>
              - Tecnologia server ultramoderna <br> <br>
            </p>
            <p><button class="buttons2"> <a class="buttonss2" href="affitta.php">Vai al servizio</button></p></a>
          </div>


</main>
          
        <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>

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