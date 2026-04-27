<html>

<link rel="stylesheet" href="form.css">
<script type="text/javascript" src="java.js"> </script>

<body>
<?php
SESSION_START();
if(isset($_POST['register'])){
    // Recupero dati dal POST
    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $mail = $_POST['mail'];
    $indirizzo = $_POST['Indirizzo'];
    $indirizzofatturazione = $_POST['IndirizzoFatturazione'];
    $cellulare = $_POST['Cellulare'];
    $datanascita = $_POST['DataNascita'];
    $ragionesociale = $_POST['RagioneSociale'];
    $psw = $_POST['passwordname'];

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=carrello", "root", "root");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // --- CONTROLLO DUPLICATI ---
        $checkEmail = $pdo->prepare("SELECT codice FROM utenti WHERE Email = :email");
        $checkEmail->execute([':email' => $mail]);
        
        if($checkEmail->rowCount() > 0){
            echo "<script>alert('Errore: Questa email è già registrata!'); window.history.back();</script>";
        } else {
            // --- INSERIMENTO NUOVO UTENTE ---
            $sql = "INSERT INTO utenti (nome, cognome, indirizzo, Email, IndirizzoFatturazione, Cellulare, DataNascita, RagioneSociale, psw) 
                    VALUES (:nome, :cognome, :indirizzo, :email, :indfatt, :cell, :nascita, :ragione, :psw)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome'    => $nome,
                ':cognome' => $cognome,
                ':indirizzo' => $indirizzo,
                ':email'   => $mail,
                ':indfatt' => $indirizzofatturazione,
                ':cell'    => $cellulare,
                ':nascita' => $datanascita,
                ':ragione' => $ragionesociale,
                ':psw'     => $psw
            ]);

            echo "<script>
                    alert('Registrazione completata! Ora puoi effettuare il login.');
                    window.location.href = 'login.php'; 
                  </script>";
        }

        $pdo = null;
    } catch (PDOException $e){
        echo "Errore DB: " . $e->getMessage();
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
          <a target="_blank" href="affitta.php">Affitta il tuo server</a>
          <a target="_blank" href="compra.php">Compra il tuo server</a>
        </div>
      </div>
      <div class="subnav">
        <button class="subnavbtn">Componenti pc <i class="fa fa-caret-down"></i></button>
        <div class="subnav-content">
          <a target="_blank" href="processori.php">Processore</a>
          <a target="_blank" href="Svideo.php">Scheda video</a>
          <a target="_blank" href="ram.php">Ram</a>
          <a target="_blank" href="smadre.php">Scheda madre</a>
        </div>
      </div>
      <div class="subnav">
        <button class="subnavbtn">Iscriviti <i class="fa fa-caret-down"></i></button>
        <div class="subnav-content">
          <a target="_blank" href="login.php">Login</a>
          <a target="_blank" href="iscrizione.php">Iscriviti</a>
        </div>
      </div>
      <a target="-blank" href="carrello.php">Carrello</a>
      <a href="storico.php">Storico Ordini</a>
      <?php include 'user_header.php'; ?>
    </div>
  </nav>

  <main class="mainisc">
    <h1>
      <script type="text/javascript">
        document.write(variabile)
      </script>
    </h1>
    <div class="container">
      <form method="POST" action="iscrizione.php">
        <div id="hide">
          <div class="row">
            <div class="testo">
              <label for="fname">Nome</label>
            </div>
            <div class="textedit">
              <input type="text" id="idnome" name="nome" placeholder="inserisci qui il tuo nome.." required>
            </div>
          </div>
          <div class="row">
            <div class="testo">
              <label for="lname">Cognome</label>
            </div>
            <div class="textedit">
              <input type="text" id="idcognome" name="cognome" placeholder="inserisci qui il tuo cognome.." required>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">e-mail</label>
          </div>
          <div class="textedit">
            <input type="email" id="idmail" name="mail" placeholder="inserisci qui la tua mail.." required>
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">Indirizzo</label>
          </div>
          <div class="textedit">
            <input type="text" id="idIndirizzo" name="Indirizzo" placeholder="inserisci qui il tuo indirizzo.."
              required>
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">Indirizzo Di Fatturazione</label>
          </div>
          <div class="textedit">
            <input type="text" id="idindirizzofatt" name="IndirizzoFatturazione"
              placeholder="inserisci qui il tuo indirizzo di fatturazione..">
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">Cellulare</label>
          </div>
          <div class="textedit">
            <input type="tel" id="idCellulare" name="Cellulare"
              placeholder="inserisci qui il tuo numero di cellulare.." required>
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">Data di nascita</label>
          </div>
          <div class="textedit">
            <input type="date" id="idNascita" name="DataNascita" placeholder="inserisci qui la tua data di nascita.."
              required>
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="lmail">Ragione Sociale</label>
          </div>
          <div class="textedit">
            <input type="text" id="idRagioneSociale" name="RagioneSociale"
              placeholder="inserisci qui la tua ragione Sociale..">
          </div>
        </div>
        <div class="row">
          <div class="testo">
            <label for="subject">password</label>
          </div>
          <div class="textedit">
            <input type="password" id="idpsw" name="passwordname" placeholder="inserisci qui la tua password.."
              required>
          </div>
        </div>
        <br>
        <div class="row">
          <input type='submit' value='registrati' name='register'>
        </div>
      </form>
    </div>
  </main>



  <br> <br> <br> <br>

  <footer>
    <div class="contatti">
      <h4>I nostri contatti</h4>
      &#9993 <a id="mail" href="mailto:cybersurfer@gmail.com">CyberSurfer@gmail.com</a> <br><br>
      &phone; +390574532118
    </div>
    <div class="social">
      <h4>I nostri social</h4>
      <a href="#" class="fa fa-instagram"></a>
      <a href="https://www.facebook.com" target='_blank'><img alt='La nostra pagina Facebook'
          title='La nostra pagina Facebook'
          src='https://lh4.googleusercontent.com/-tutkZx_njkw/UHkrNF2q4gI/AAAAAAAAbKg/ksbdkxVuIj4/s45/facebook.jpg' /></a>
      &nbsp
      <a href="#" class="fa fa-instagram"></a>
      <a href="https://www.instagram.com" target='_blank'><img alt='La nostra pagina Instagram'
          title='La nostra pagina Instagram' src='72a3d9408d41335f39e9f014dc35cf44.png' width="60px" /></a>
    </div>
  </footer>
  <br> <br> <br>
  <div class="comearrivare">
    <p class="textfoot">Siamo un'azienda nata nel 2010 a Cesena con l'intenzione di fornire servizi di affitto o
      acquisto di server. <br>
      Nel 2016, dato l'alto gradimento, abbiamo deciso di aprire il nostro negozio di assistenza informatica e pc
      building.<br>
      Sul nostro sito puoi trovare le informazioni relative ai nostri servizi di housing e hosting insieme alla
      possibilità <br>
      di configurare la parte hardware del pc dei tuoi sogni. Ci trovi a Cesena in Via Cervese 971.
    </p>
    <div class="wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3">
      <iframe
        src="https://www.google.com/maps/embed?pb=!4v1622647115667!6m8!1m7!1sIrsFnPfW_qC05675raZCiw!2m2!1d44.15123505079507!2d12.26025864539032!3f312.0996718349501!4f1.8720027298170834!5f0.7820865974627469"
        width="500" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

</body>

</html>