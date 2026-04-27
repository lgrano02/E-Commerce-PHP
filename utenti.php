<!DOCTYPE html>
<html>
<link rel="stylesheet" href="form.css">
<script type="text/javascript" src="java.js"> </script>
    <head>
        <meta charset="UTF-8">
        <title>utenti registrati</title>
    </head>
    <body>
    <header class="headut">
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
              <a target = "_blank" href="affitta.html">Affitta il tuo server</a>
              <a target = "_blank" href="compra.html">Compra il tuo server</a>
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
          <a target= "-blank" href="utenti.php">Mostra utenti</a>
        </div>
  </nav>
            
        <table>
            <thead>
                <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>COGNOME</th>
                <th>EMAIL</th>
                <th>PASSWORD</th>
                </tr>
            <thead>
            <tbody>
                <?php
                    try {
                        $pdo = NEW PDO("mysql:host=localhost;","root", "root");
                        $pdo->query("USE carrello");
                        $stampaselection=$pdo->query("SELECT * FROM utenti");

                        foreach ($stampaselection->fetchAll(PDO::FETCH_ASSOC) as $results) {
                            print ('<tr>');
                            print ('<td>'.$results['id_cod'].'</td>');
                            print ('<td>'.$results['nome'].'</td>');
                            print ('<td>'.$results['cognome'].'</td>');
                            print ('<td>'.$results['email'].'</td>');
                            print ('<td>'.$results['psw'].'</td>');
                            print ('</tr>');
                            }
                        $pdo = null;
                    }
                    catch (PDOException $e){
                        echo $e->getMessage();
                    }
                ?>
            </tbody>
        </table>
        <footer class="fhome">
          <h4>I nostri contatti</h4>
          &#9993  <a  id="mail" href= "mailto:cybersurfer@gmail.com">CyberSurfer@gmail.com</a> <br><br>
          &phone; +390574532118
          <div class="about">
            <p>Siamo un'azienda nata nel 2010 a Cesena con l'intenzione di fornire servizi di affitto o acquisto di server. <br>
              Nel 2016, dato l'alto gradimento, abbiamo deciso di aprire il nostro negozio di assistenza informatica e pc building.<br>
              Sul nostro sito puoi trovare le informazioni relative ai nostri servizi di housing e hosting insieme alla possibilità <br>
              di configurare la parte hardware del pc dei tuoi sogni. Ci trovi a Cesena in Via Cervese 971.
          </p>
          <div id="wrapper-9cd199b9cc5410cd3b1ad21cab2e54d3">
            <div id="map-9cd199b9cc5410cd3b1ad21cab2e54d3"></div><script>(function () {
                var setting = {"height":250,"width":550,"zoom":17,"queryString":"Via Cervese, 971, Cesena, FC, Italia","place_id":"ChIJm_EgHyq7LBMRcGX4uSZWMPw","satellite":false,"centerCoord":[44.151274615416696,12.26020479999998],"cid":"0xfc305626b9f86570","lang":"it","cityUrl":"/italy/cesenatico-7184","cityAnchorText":"Mappa di Cesenatico, Emilia-Romagna, Italia","id":"map-9cd199b9cc5410cd3b1ad21cab2e54d3","embed_id":"475784"};
                var d = document;
                var s = d.createElement('script');
                s.src = 'https://1map.com/js/script-for-user.js?embed_id=475784';
                s.async = true;
                s.onload = function (e) {
                  window.OneMap.initMap(setting)
                };
                var to = d.getElementsByTagName('script')[0];
                to.parentNode.insertBefore(s, to);
              })();</script><a href="https://1map.com/it/map-embed">1 Map</a></div>
          </div>
          <div class="social">
          <h4>I nostri social</h4>  
          <a href="#" class="fa fa-instagram"></a>
          <a href="https://www.facebook.com" target='_blank'><img alt='La nostra pagina Facebook' title='La nostra pagina Facebook' src='https://lh4.googleusercontent.com/-tutkZx_njkw/UHkrNF2q4gI/AAAAAAAAbKg/ksbdkxVuIj4/s45/facebook.jpg'/></a> &nbsp
          <a href="#" class="fa fa-instagram"></a>
          <a href="https://www.instagram.com" target='_blank'><img alt='La nostra pagina Instagram' title='La nostra pagina Instagram' src='72a3d9408d41335f39e9f014dc35cf44.png' width="60px"/></a>
          </div>
      </footer>
    </footer>
    </body>
</html>
