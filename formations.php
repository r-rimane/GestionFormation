<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Noor Tech - Formations</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="images/noor-logo.png">
    <!-- Stylesheets-->
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:400,500,600,700%7CPoppins:400%7CTeko:300,400">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/fonts.css">
    <link rel="stylesheet" href="css/style.css">
    <style>.ie-panel{display: none;background: #212121;padding: 10px 0;box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3);clear: both;text-align:center;position: relative;z-index: 1;} html.ie-10 .ie-panel, html.lt-ie-10 .ie-panel {display: block;}</style>
  </head>
  <body>
    <div class="ie-panel"><a href="http://windows.microsoft.com/en-US/internet-explorer/"><img src="images/ie8-panel/warning_bar_0000_us.jpg" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."></a></div>
    <div class="preloader">
      <div class="preloader-body">
        <div class="cssload-container">
          <div class="cssload-speeding-wheel"></div>
        </div>
        <p>Chargement...</p>
      </div>
    </div>
    <div class="page">
      
      <header class="section page-header">
        <!-- RD Navbar-->
        <div class="rd-navbar-wrap">
          <nav class="rd-navbar rd-navbar-corporate" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-xxl-layout="rd-navbar-static" data-xxl-device-layout="rd-navbar-static" data-lg-stick-up-offset="46px" data-xl-stick-up-offset="46px" data-xxl-stick-up-offset="106px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
            <div class="rd-navbar-collapse-toggle rd-navbar-fixed-element-1" data-rd-navbar-toggle=".rd-navbar-collapse"><span></span></div>
            <div class="rd-navbar-aside-outer">
              <div class="rd-navbar-aside">
                <!-- RD Navbar Panel-->
                <div class="rd-navbar-panel">
                  <!-- RD Navbar Toggle-->
                  <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                  <!-- RD Navbar Brand-->
                  <div class="rd-navbar-brand">
                    <!--Brand--><a class="brand" href="index.php"><img src="images/noor-logo.png" alt="" width="225" height="18"/></a>
                  </div>
                </div>
                <div class="rd-navbar-aside-right rd-navbar-collapse">
                  <ul class="rd-navbar-corporate-contacts">
                    <li>
                      <div class="unit unit-spacing-xs">
                        <div class="unit-left"><span class="icon fa fa-clock-o"></span></div>
                        <div class="unit-body">
                        <p>09H00 — 17H00</p>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="unit unit-spacing-xs">
                        <div class="unit-left"><span class="icon fa fa-phone"></span></div>
                        <div class="unit-body"><a class="link-phone" href="tel:#">+33 01 23 45 67 89</a></div>
                      </div>
                    </li>
                  </ul><a class="button button-md button-default-outline-2 button-ujarak" href="mailto:contact@noortech.fr">Envoyez un e-mail</a>
                </div>
              </div>
            </div>
            <div class="rd-navbar-main-outer">
              <div class="rd-navbar-main">
                <div class="rd-navbar-nav-wrap">
                <ul class="list-inline list-inline-md rd-navbar-corporate-list-social">
                    <li><a class="icon fa fa-facebook" href="https://fr-fr.facebook.com" target="_blank"></a></li>
                    <li><a class="icon fa fa-twitter" href="https://twitter.com" target="_blank"></a></li>
                    <li><a class="icon fa fa-instagram" href="https://instagram.com" target="_blank"></a></li>
                  </ul>
                  <!-- RD Navbar Nav-->
                  <ul class="rd-navbar-nav">
                    <li class="rd-nav-item"><a class="rd-nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="about.php">À propos</a>
                    </li>
                    <li class="rd-nav-item active"><a class="rd-nav-link" href="formations.php">Nos formations</a>
                    </li>
                    <li class="rd-nav-item "><a class="rd-nav-link" href="contact.php">Nous contacter</a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </nav>
        </div>
      </header>
      <!-- Breadcrumbs -->
      <section class="breadcrumbs-custom-inset">
        <div class="breadcrumbs-custom context-dark bg-overlay-60">
          <div class="container">
            <h2 class="breadcrumbs-custom-title">FORMATIONS</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Accueil</a></li>
              <li class="active">Formations</li>
              
            </ul>
          </div>
          <div class="box-position" style="background-image: url(images/titre-formation.png);"></div>
        </div>
      </section>
<br>
      <div class="filter-buttons">
    <a class="button button-primary button-pipaluk" onclick="window.location.href='?tri=theme'">Trier par thème</a></br>
    <a class="button button-primary button-pipaluk" onclick="window.location.href='?tri=niveau'">Trier par niveau</a>
</div>

<?php
include('connexion.php');

 
$tri = isset($_GET['tri']) ? $_GET['tri'] : 'theme';

if ($tri === 'theme') {
     
    $resultat = $cnn->prepare("SELECT * FROM THEME");
    $resultat->execute();
    $themes = $resultat->fetchAll();

    foreach ($themes as $ligne) {
    ?>
        <section id="<?php echo $ligne['IdTheme']; ?>" class="section section-sm section-fluid bg-default">
            <div class="container">
                <h2><?php echo htmlspecialchars($ligne['NomTheme']); ?></h2>
            </div>

            <div class="owl-carousel owl-classic owl-timeline" data-items="1" data-md-items="2" data-lg-items="3" data-xl-items="4" data-margin="30" data-autoplay="false" data-nav="true" data-dots="true">
                <?php
                $resultat2 = $cnn->prepare("SELECT * FROM FORMATION WHERE IdTheme = :idTheme");
                $resultat2->bindParam(':idTheme', $ligne['IdTheme']);
                $resultat2->execute();
                $formations = $resultat2->fetchAll();

                foreach ($formations as $formation) {
                ?>
                    <div class="owl-item">
                        <article class="thumbnail thumbnail-mary">
                            <div class="thumbnail-mary-figure">
                                <a><img src="images/<?php echo htmlspecialchars($formation['ImageFormation']); ?>" alt="" width="420" height="308" /></a>
                            </div>
                        </article>
                        <div class="thumbnail-mary-description">
                            <h5 class="thumbnail-mary-project">
                                <a href="Plaquettes/<?php echo $formation['NomFichier']; ?>" download="<?php echo $formation['NomFichier']; ?>">
                                    <?php echo htmlspecialchars($formation['Descriptif']); ?>
                                </a>
                            </h5>
                        </div>
                    </div>
                <?php
                }
                $resultat2->closeCursor();
                ?>
            </div>
        </section>
    <?php
    }
    $resultat->closeCursor();
} elseif ($tri === 'niveau') {
    // JE DEFINIS ICI MES NIVEAUX PLUTOT QUE DE LES RECUPERER DANS LA BDD CAR ILS N'APPARAISSENT PAS DANS LE BON ORDRE DE DIFFICULTE, CONTRAIREMENT A ICI
    $niveaux = ['Débutant', 'Intermédiaire', 'Avancé'];
    foreach ($niveaux as $niveau) {
    ?>
        <section id="<?php echo $niveau; ?>" class="section section-sm section-fluid bg-default">
            <div class="container">
                <h2><?php echo htmlspecialchars($niveau); ?></h2>
            </div>

            <div class="owl-carousel owl-classic owl-timeline" data-items="1" data-md-items="2" data-lg-items="3" data-xl-items="4" data-margin="30" data-autoplay="false" data-nav="true" data-dots="true">
                <?php
                $resultat = $cnn->prepare("SELECT * FROM FORMATION WHERE Niveau = :niveau");
                $resultat->bindParam(':niveau', $niveau);
                $resultat->execute();
                $formations = $resultat->fetchAll();

                foreach ($formations as $formation) {
                ?>
                    <div class="owl-item">
                        <article class="thumbnail thumbnail-mary">
                            <div class="thumbnail-mary-figure">
                                <a><img src="images/<?php echo htmlspecialchars($formation['ImageFormation']); ?>" alt="" width="420" height="308" /></a>
                            </div>
                        </article>
                        <div class="thumbnail-mary-description">
                            <h5 class="thumbnail-mary-project">
                                <a href="Plaquettes/<?php echo $formation['NomFichier']; ?>" download="<?php echo $formation['NomFichier']; ?>">
                                    <?php echo htmlspecialchars($formation['Descriptif']); ?>
                                </a>
                            </h5>
                        </div>
                    </div>
                <?php
                }
                $resultat->closeCursor();
                ?>
            </div>
        </section>
    <?php
    }
}
?>









     

      <!-- Page Footer-->
      <footer class="section footer-corporate context-dark">
        <div class="footer-corporate-inset">
          <div class="container">
            <div class="row row-40 justify-content-lg-between">
              <div class="col-sm-6 col-md-12 col-lg-3 col-xl-4">
                <div class="oh-desktop">
                  <div class="wow slideInRight" data-wow-delay="0s">
                    <h6 class="text-spacing-100 text-uppercase">Nous contacter</h6>
                    <ul class="footer-contacts d-inline-block d-sm-block">
                      <li>
                        <div class="unit">
                          <div class="unit-left"><span class="icon fa fa-phone"></span></div>
                          <div class="unit-body"><a class="link-phone" href="tel:#">+33 01 23 45 67 89</a></div>
                        </div>
                      </li>
                      <li>
                        <div class="unit">
                          <div class="unit-left"><span class="icon fa fa-envelope"></span></div>
                          <div class="unit-body"><a class="link-aemail" href="mailto:#">info@noortech.org</a></div>
                        </div>
                      </li>
                      <li>
                        <div class="unit">
                          <div class="unit-left"><span class="icon fa fa-location-arrow"></span></div>
                          <div class="unit-body"><a class="link-location" href="https://www.google.com/maps/place/3+Pl.+Mathias,+71100+Chalon-sur-Saône/@46.7867697,4.8590103,16z/data=!3m1!4b1!4m6!3m5!1s0x47f2fcb09d13d903:0xbe6462122a26776a!8m2!3d46.7867697!4d4.8615906!16s%2Fg%2F11crwl_vfh?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D">3 pl Mathias, 71100 Chalon sur Saône</a></div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-sm-6 col-md-5 col-lg-3 col-xl-4">
              <div class="oh-desktop">
                <div class="wow slideInDown" data-wow-delay="0s">
                  <h6 class="text-spacing-100 text-uppercase">Actualités</h6>
                  <p>Aucune actualité pour le moment.<br> Revenez bientôt !</p>
                </div>
              </div>
            </div>
            <div class="col-sm-11 col-md-7 col-lg-5 col-xl-4">
              <div class="oh-desktop">
                <div class="wow slideInLeft" data-wow-delay="0s">
                  <h6 class="text-spacing-100 text-uppercase">Liens rapides</h6>
                  <ul class="row-6 list-0 list-marked list-marked-md list-marked-secondary list-custom-2">
                    <li><a href="about.php">À propos</a></li>
                    <li><a href="formations.php">Formations</a></li>
                    <li><a href="contact.php">Contact</a></li>
                  </ul>
                  <div class="group-md group-middle justify-content-sm-start">
                    <a class="button button-lg button-primary button-ujarak" href="mailto:contact@noortech.fr">Envoyez un e-mail</a>
                  </div>
                </div>
              </div>
            </div>

        <div class="footer-corporate-bottom-panel">
          <div class="container">
            <div class="row justfy-content-xl-space-berween row-10 align-items-md-center2">
              <div class="col-sm-6 col-md-4 text-sm-right text-md-center">
                <div>
                <ul class="list-inline list-inline-sm footer-social-list-2">
                    <li><a class="icon fa fa-facebook" href="https://fr-fr.facebook.com" target="_blank"></a></li>
                    <li><a class="icon fa fa-twitter" href="https://twitter.com" target="_blank"></a></li>
                    <li><a class="icon fa fa-instagram" href="https://instagram.com" target="_blank"></a></li>
                  </ul>
                </div>
              </div>
              <div class="col-sm-6 col-md-4 order-sm-first">
                <!-- Rights-->
                <p class="rights"><span>&copy;&nbsp;</span><span class="copyright-year"></span><span>&nbsp;</span><span>Noor Tech</span>. Tous droits réservés.</p>
              </div>
              <div class="col-sm-6 col-md-4 text-md-right">
                <p class="rights"><a href="#">Mentions légales</a></p>
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"></div>
    <!-- Javascript-->
    <script src="js/core.min.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>