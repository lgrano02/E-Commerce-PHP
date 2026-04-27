<html>

    <link rel="stylesheet" href="form.css">
    <script type="text/javascript" src="java.js"> </script>

    <body class="b2">

    <?php 
      // Avviamo la sessione (Deve essere sempre la prima riga!)
      session_start();

      if(isset($_POST['login'])){
          $mail = $_POST['mail'];
          $psw = $_POST['passwordname'];
          
          // Credenziali database (modifica la psw se necessario)
          $host = "localhost";
          $dbname = "carrello";
          $user = "root";
          $password = "root";

          try {
              $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
              $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

              $query = $pdo->prepare("SELECT codice, nome, psw FROM utenti WHERE Email = :email");
              $query->execute([':email' => $mail]);
              
              $utente = $query->fetch(PDO::FETCH_ASSOC);

              // Controllo se l'utente esiste e la password coincide
              if($utente && $utente['psw'] === $psw) {
                  
                  // --- LOGIN SUCCESSO ---
                  // Salviamo i dati importanti nella sessione del browser
                  $_SESSION['user_id'] = $utente['codice']; 
                  $_SESSION['user_nome'] = $utente['nome'];

                  // Messaggio di benvenuto e reindirizzamento
                  echo "<script>
                          alert('Benvenuto " . addslashes($utente['nome']) . "!'); 
                          window.location.href ='Homepage.php';
                        </script>";
                  exit(); // Blocca l'esecuzione dopo il redirect

              } else {
                  // --- LOGIN FALLITO ---
                  echo "<script>alert('Errore: Email o Password errati!');</script>";
              }

              $pdo = null; // Chiude la connessione

          } catch (PDOException $e){
              echo "Errore critico del database: " . $e->getMessage();
          }
      }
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


  <h1>
      <script type="text/javascript">
        document.write(variabile)
      </script>
    </h1>
    <div class="container">
      <form method="post" action="login.php">
        <div class="row">
          <div class="testo">
            <label for="lmail">e-mail</label>
          </div>
          <div class="textedit">
            <input type="text" id="idmail" name="mail" placeholder="inserisci qui la tua mail.." required>
          </div>
        </div>

        <div class="row">
            <div class="testo">
              <label for="subject">password</label>
            </div>
            <div class="textedit">
              <input type="password" id="idpsw" name="passwordname" placeholder="inserisci qui la tua password.." required>
            </div>
          </div>
        <br>
        <div class="row">
        <input type='submit' value='login' name='login'>
        </div>
      </form>
    </div> 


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