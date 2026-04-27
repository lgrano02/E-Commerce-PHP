  <html>
  <body>
      <link rel="stylesheet" href="form.css">
      <script type="text/javascript" src="java.js"> </script>

  <?php
  // 1. Avviamo la sessione per sapere chi è l'utente loggato
  session_start();

  // Controllo se l'utente è loggato. Se non lo è, non può aggiungere al carrello.
  if (!isset($_SESSION['user_id'])) {
      echo "<script>alert('Devi prima effettuare il login!'); window.location.href ='login.php';</script>";
      exit();
  }

  if (isset($_POST['bram1'])) {
      // 2. Recupero dati dal form
      $nome_prodotto = $_POST['ram1'];
      $prezzo_raw = $_POST['pram1']; // Il prezzo così come arriva dal form
      $id_utente = $_SESSION['user_id']; // Recuperato dal login

      // 3. PULIZIA DEL PREZZO (Risolve l'errore "Data truncated")
      // Sostituiamo la virgola con il punto e rimuoviamo simboli non numerici (es. €)
      $prezzo_pulito = str_replace(',', '.', $prezzo_raw);
      $prezzo_pulito = preg_replace('/[^0-9.]/', '', $prezzo_pulito);
      $prezzo_finale = (float)$prezzo_pulito;

      try {
          $pdo = new PDO("mysql:host=127.0.0.1;dbname=carrello", "root", "root");
          $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);      

          // 1. CONTROLLO: Il prodotto è già nel carrello dell'utente?
          $check = $pdo->prepare("SELECT id_prodotto, quantita FROM prodotti 
                                  WHERE codice_utente = :uid 
                                  AND nome = :nome 
                                  AND stato = 0");
          $check->execute([
              ':uid'  => $id_utente,
              ':nome' => $nome_prodotto
          ]);

          $gia_presente = $check->fetch(PDO::FETCH_ASSOC);      

          if ($gia_presente) {
              // 2. SE ESISTE: Aggiorniamo la quantità
              $nuova_quantita = $gia_presente['quantita'] + 1;
              $update = $pdo->prepare("UPDATE prodotti SET quantita = :qta 
                                       WHERE id_prodotto = :id");
              $update->execute([
                  ':qta' => $nuova_quantita,
                  ':id'  => $gia_presente['id_prodotto']
              ]);
              $messaggio = "Quantità aggiornata nel carrello!";
          } else {
              // 3. SE NON ESISTE: Inseriamo una nuova riga
              $insert = $pdo->prepare("INSERT INTO prodotti (codice_utente, nome, prezzo, quantita, stato) 
                                       VALUES (:uid, :nome, :prezzo, 1, 0)");
              $insert->execute([
                  ':uid'    => $id_utente,
                  ':nome'   => $nome_prodotto,
                  ':prezzo' => $prezzo_finale
              ]);
              $messaggio = "Prodotto aggiunto al carrello!";
          }     

          echo "<script>alert('$messaggio'); window.location.href ='carrello.php';</script>";     

      } catch (PDOException $e) {
          echo "Errore: " . $e->getMessage();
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


    <main>

    <form action="ram.php" name="r1" method="POST">
      <h2 class="int">Le migliori ram sul mercato al prezzo più basso</h2>
      <div class="products">
      <br>
        <input type="hidden" value="Crucial Ballistix 2666 MHz" name="ram1"> Crucial Ballistix BL2K8G26C16U4B 2666 MHz (2x8GB) </input>
        <br>
        <br>
        <img src="1666.jpg" style="width:180px">
        <br>
        <br>
        <input type="hidden" class="prezzoa" value="80,80" name="pram1"> 80,00 €</input>
        <p class="text"> - Crucial Ballistix BL2K8G26C16U4B 2666 MHz <br>
            - Ram capacity: 8GB <br>
            - Ram type: DDR4 <br>
            - clock memory: 2666 MHz <br>
            - Ram banks: 2 <br>
            - Rgb system: no <br>
        </p>
        <input type="submit" name="bram1" value="Add to cart">
    </div>
    </form>


        <form action="ram.php" name="r1" method="POST">
          <div class="products">
          <br>
            <input type="hidden" value= "Crucial Ballistix RGB 3000 MHz" name="ram1"> Crucial Ballistix BL2K8G30C15U4WL RGB 3000 MHz (2x8GB)</input>
            <br>
            <br>
            <img src="3000.png" style="width:180px">
            <br> <br> 
            <input type="hidden" class="prezzoa" name="pram1" value="89,00"> 89,00 €</input> <br>
            <p class="text"> - Crucial Ballistix BL2K8G26C16U4B 2666 MHz <br>
              - Ram capacity: 8GB <br>
              - Ram type: DDR4 <br>
              - clock memory: 3000 MHz <br>
              - Ram banks: 2 <br>
              - Rgb system: yes <br>
            </p>
            <input type="submit" name="bram1" value="Add to cart">
        </div>
        </form>

        <form action="ram.php" name="r1" method="POST">
        <div class="products">
        <br>
          <input type="hidden" name="ram1" value="HyperX Fury HX432C16FB3AK2/16"> HyperX Fury HX432C16FB3AK2/16 RGB 3200 MHz (2x8GB) </input>
          <br>
          <br>
          <img src="3200.png" style="width:180px">
          <br>
          <br>
          <input type="hidden" class="prezzoa" value="101,00" name="pram1"> 101,00 €</input>
          <p class="text"> - HyperX Fury HX432C16FB3AK2/16 RGB 3200 MHz <br> 
            - Ram capacity: 8GB <br>
            - Ram type: DDR4 <br>
            - clock memory: 3200 MHz <br>
            - Ram banks: 2 <br>
            - Rgb system: yes <br>
          </p>
          <input type="submit" name="bram1" value="Add to cart">
      </div>
      </form>

      <form action="ram.php" name="r1" method="POST">
      <div class="products">
      <br>
        <input type="hidden" value="Crucial Ballistix 3600 MHz" name="ram1"> Crucial Ballistix BL2K8G36C16U4BL RGB 3600 MHz (2x8GB)</input>
        <br>
        <br>
        <img src="3600.png" style="width:180px">
        <br>
        <br>
        <input type="hidden" value="114,00" name="pram1" class="prezzoa"> 114,00 €</input>
        <p class="text"> - Crucial Ballistix BL2K8G36C16U4BL RGB 3600 MHz <br> 
          - Ram capacity: 8GB <br>
          - Ram type: DDR4 <br>
          - clock memory: 3600 MHz <br>
          - Ram banks: 2 <br>
          - Rgb system: yes <br>
        </p>
        <input type="submit" name="bram1" value="Add to cart">
    </div>
    </form>
    </main>
    </body>
    </main>


    <br> <br> <br> <br>

  <footer class="fram">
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





      </html>