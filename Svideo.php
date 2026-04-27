<html>
    <link rel="stylesheet" href="form.css">
    <script type="text/javascript" src="java.js"> </script>
<body>

<?php
// 1. Avviamo la sessione per sapere chi è l'utente loggato
session_start();

// Controllo se l'utente è loggato. Se non lo è, non può aggiungere al carrello.
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Devi prima effettuare il login!'); window.location.href ='login.php';</script>";
    exit();
}

if (isset($_POST['bsv1'])) {
    // 2. Recupero dati dal form
    $nome_prodotto = $_POST['svid1'];
    $prezzo_raw = $_POST['psv1']; // Il prezzo così come arriva dal form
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
    <h2 class="int">Le migliori schede video sul mercato al prezzo più basso</h2>
    <form action="Svideo.php" name="sv1" method="POST">
    <div class="productsn">
    <br>
        <input type="hidden" class="namen" value="NVIDIA GEFORCE RTX 3080" name="svid1"> NVIDIA GEFORCE RTX 3080 </input>
        <br>
        <br>
        <img src="3060.jpg" style="width:180px">
        <br>
        <br>
        <input type="hidden" class="prezzon" value="814,22" name="psv1"> 814,22 €</input>
        <p class="text"> - NVIDIA GEFORCE RTX 3080 <br>
          - Standard Memory Config: 10 GB GDDR6X <br>
          - Maximum Digital Resolution: 7680x4320 <br>
          - Graphics Card Power: 180W <br>
          - Max Boost Clock: Up to 1.71GHz <br>
          - Base Clock: 1.44GHz <br>
          - Microsoft DirectX® 12 Ultimate: Yes <br>
        </p>
        <input type="submit" name="bsv1" value="Add to cart">
    </div>
    </form>

        <form action="Svideo.php" name="sv1" method="POST">
        <div class="productsn">
        <br>
            <input type="hidden" value="NVIDIA GEFORCE RTX 2080" name="svid1" class="namen"> NVIDIA GEFORCE RTX 2080 </input>
            <br>
            <br>
            <img src="2080.png" style="width:180px">
            <br>
            <br>
            <input type="hidden" name="psv1" value="619,00" class="prezzon"> 619,00€</input>
            <p class="text"> - NVIDIA GEFORCE RTX 2080 <br>
                - Standard Memory Config: 8 GB GDDR6 &nbsp;<br>
                - Maximum Digital Resolution: 7680x4320 <br>
                - Graphics Card Power: 225W <br>
                - Max Boost Clock: Up to 1.71GHz <br>
                - Base Clock: 1.51GHz <br>
                - Microsoft DirectX® 12 Ultimate: Yes <br>
            </p>
            <input type="submit" name="bsv1" value="Add to cart">
        </div>
        </form>

        <form action="Svideo.php" name="sv1" method="POST">
        <div class="productsn">
        <br>
            <input type="hidden" value="NVIDIA GEFORCE GTX 1080" name="svid1" class="namen"> NVIDIA GEFORCE GTX 1080 </input>
            <br>
            <br>
            <img src="1080.png" style="width:180px">
            <br>
            <br>
            <input type="hidden" value="370,00" name="psv1" class="prezzon"> 370,00€</input>
            <p class="text"> - NVIDIA GEFORCE GTX 1080 <br>
              - Standard Memory Config: 8 GB GDDR5X <br>
              - Maximum Digital Resolution: 7680x4320 <br>
              - Graphics Card Power: 180W <br>
              - Max Boost Clock: Up to 1.73GHz <br>
              - Base Clock: 1.60GHz <br>
              - Microsoft DirectX® 12 Ultimate: Yes <br>
            </p>
            <input type="submit" name="bsv1" value="Add to cart">
        </div>
        </form>

        <form action="Svideo.php" name="sv1" method="POST">
        <div class="productsn">
        <br>
            <input type="hidden" value="GEFORCE GTX 1660 SUPER" name="svid1" class="namen"> NVIDIA GEFORCE GTX 1660 SUPER </input>
            <br>
            <br>
            <img src="1660.png" style="width:180px">
            <br>
            <br>
            <input type="hidden" value="299,00" name="psv1" class="prezzon"> 299,00€</input>
            <p class="text"> - GEFORCE GTX 1660 SUPER <br>
              - Standard Memory Config: 6 GB GDDR6 &nbsp;  <br>
              - Maximum Digital Resolution: 7680x4320 <br>
              - Graphics Card Power: 125W <br>
              - Max Boost Clock: Up to 1.78GHz <br>
              - Base Clock: 1.53GHz <br>
              - Microsoft DirectX® 12 Ultimate: Yes <br>
            </p>
            <input type="submit" name="bsv1" value="Add to cart">
        </div> 
        </form>

        <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br> <br>
        
        <form action="Svideo.php" name="sv1" method="POST">
        <div class="products">
        <br>
            <input type="hidden" value="Amd Radeon™ RX 6800 XT" name="svid1" class="namea"> Amd Radeon™ RX 6800 XT </input>
            <br>
            <br>
            <img src="6800.jpg" style="width:180px">
            <br>
            <br>
            <input type="hidden" value="661,37" name="psv1" class="prezzoa"> 661,37 €</input>
            <p class="text"> - Amd Radeon™ RX 6800 XT <br>
              - Standard Memory Config: 16 GB GDDR6 <br>
              - Maximum Digital Resolution: 7680x4320 <br>
              - Graphics Card Power: 300W <br>
              - Max Boost Clock: Up to 2,25GHz <br>
              - Base Clock: 2,01GHz <br>
              - Microsoft DirectX® 12 Ultimate: Yes <br>
            </p>
            <input type="submit" name="bsv1" value="Add to cart">
        </div>
        </form>
    
        <form action="Svideo.php" name="sv6" method="POST">
            <div class="products">
            <br>
                <input type="hidden" value="Amd Radeon™ RX 5700" name= "svid1" class="namea"> Amd Radeon™ RX 5700 </input>
                <br>
                <br>
                <img src="5700.png" style="width:180px">
                <br>
                <br>
                <input type="hidden" value="370,00" name="psv1" class="prezzoa"> 370,00€</input>
                <p class="text"> - Radeon™ RX 5700 <br>
                    - Standard Memory Config: 8 GB GDDR6 &nbsp; <br>
                    - Maximum Digital Resolution: 7680x4320 <br>
                    - Graphics Card Power: 180W <br>
                    - Max Boost Clock: Up to 1.73GHz <br>
                    - Base Clock: 1.46GHz <br>
                    - Microsoft DirectX® 12 Ultimate: Yes <br>
                </p>
                <input type="submit" name="bsv1" value="Add to cart">
            </div>
            </form>
    
            <form action="Svideo.php" name="sv1" method="POST">
            <div class="products">
            <br>
                <input type="hidden" value="Amd Radeon™ RX 5500 XT" name="svid1" class="namea"> Amd Radeon™ RX 5500 XT </input>
                <br>
                <br>
                <img src="5500.png" style="width:180px">
                <br>
                <br>
                <input type="hidden" value="250,00" name="psv1" class="prezzoa"> 250,00€</input>
                <p class="text"> - Amd Radeon™ RX 5500 XT <br>
                  - Standard Memory Config: 6 GB GDDR6 &nbsp; <br>
                  - Maximum Digital Resolution: 7680x4320 <br>
                  - Graphics Card Power: 130W <br>
                  - Max Boost Clock: Up to 1.85GHz <br>
                  - Base Clock: 1.71GHz <br>
                  - Microsoft DirectX® 12 Ultimate: Yes <br>
                </p>
                <input type="submit" name="bsv1" value="Add to cart">
            </div>
            </form>
    
            <form action="Svideo.php" name="sv8" method="POST">
            <div class="products">
            <br>
                <input type="hidden" value="Amd Radeon™ RX 590" name="svid1" class="namea"> Amd Radeon™ RX 590 </input>
                <br>
                <br>
                <img src="590.png" style="width:180px">
                <br>
                <br>
                <input type="hidden" value="220,00" name="psv1" class="prezzoa"> 220,00€</input>
                <p class="text"> - Amd Radeon™ RX 590 <br>
                  - Standard Memory Config: 6GB GDDR5X &nbsp; <br>
                  - Maximum Digital Resolution: 7680x4320 <br>
                  - Graphics Card Power: 225W <br>
                  - Max Boost Clock: Up to 1.56GHz <br>
                  - Base Clock: 1.47GHz <br>
                  - Microsoft DirectX® 12 Ultimate: Yes <br>
                </p>
                <input type="submit" name="bsv1" value="Add to cart">
            </div>
            </form>
    </main>

    
    <br> <br> <br> 

<footer class="fvid">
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




    </body>
    </html>