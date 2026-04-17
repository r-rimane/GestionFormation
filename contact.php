<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Noor Tech - Nous contacter</title>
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

    <?php if (isset($_GET['status'])): ?>
  <div class="alert <?php echo $_GET['status'] === 'success' ? 'alert-success' : 'alert-danger'; ?>">
    <?php
    if ($_GET['status'] === 'success') {
        echo "Votre message a bien été envoyé. Merci de nous avoir contactés !";
    } else {
        echo "Une erreur est survenue lors de l'envoi de votre message. Veuillez réessayer.";
    }
    ?>
  </div>
<?php endif; ?>

      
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
                    <li class="rd-nav-item"><a class="rd-nav-link" href="formations.php">Nos formations</a>
                    </li>
                    <li class="rd-nav-item active "><a class="rd-nav-link" href="contact.php">Nous contacter</a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </nav>
        </div>
      </header>
      <section class="breadcrumbs-custom-inset">
        <div class="breadcrumbs-custom context-dark bg-overlay-60">
          <div class="container">
            <h2 class="breadcrumbs-custom-title">NOUS CONTACTER</h2>
            <ul class="breadcrumbs-custom-path">
              <li><a href="index.php">Accueil</a></li>
              <li class="active">Nous contacter</li>
            </ul>
          </div>
          <div class="box-position" style="background-image: url(images/titre-formation.png);"></div>
        </div>
      </section><br><br><br>
      <!-- RD Google Map-->
      <section class="section section-fluid">
      <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2731.890110434623!2d4.859015676962517!3d46.78676967112652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47f2fcb09d13d903%3A0xbe6462122a26776a!2s3%20Pl.%20Mathias%2C%2071100%20Chalon-sur-Sa%C3%B4ne!5e0!3m2!1sfr!2sfr!4v1733477454088!5m2!1sfr!2sfr" 
      width="50%" height="300px" >
      
    </iframe>  
        
      </section>

      <!-- Contact information-->
      <section class="section section-sm section-first bg-default">
        <div class="container">
          <div class="row row-30 justify-content-center">
            <div class="col-sm-8 col-md-6 col-lg-4">
              <article class="box-contacts">
                <div class="box-contacts-body">
                  <div class="box-contacts-icon fl-bigmug-line-cellphone55"></div>
                  <div class="box-contacts-decor"></div>
                  <p class="box-contacts-link"><a href="tel:#">+33 01 23 45 67 89</a></p>
                  <p class="box-contacts-link"><a href="tel:#">+33 02 34 56 78 90</a></p>
                </div>
              </article>
            </div>
            <div class="col-sm-8 col-md-6 col-lg-4">
              <article class="box-contacts">
                <div class="box-contacts-body">
                  <div class="box-contacts-icon fl-bigmug-line-up104"></div>
                  <div class="box-contacts-decor"></div>
                  <p class="box-contacts-link"><a href="https://www.google.com/maps/place/3+Pl.+Mathias,+71100+Chalon-sur-Saône/@46.7867697,4.8590103,16z/data=!3m1!4b1!4m6!3m5!1s0x47f2fcb09d13d903:0xbe6462122a26776a!8m2!3d46.7867697!4d4.8615906!16s%2Fg%2F11crwl_vfh?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" >3 Pl. Mathias, 71100 Chalon-sur-Saône </a></p>
                </div>
              </article>
            </div>
            <div class="col-sm-8 col-md-6 col-lg-4">
              <article class="box-contacts">
                <div class="box-contacts-body">
                  <div class="box-contacts-icon fl-bigmug-line-chat55"></div>
                  <div class="box-contacts-decor"></div>
                  <p class="box-contacts-link"><a href="mailto:#">mail@noortech.org</a></p>
                  <p class="box-contacts-link"><a href="mailto:#">info@noortech.org</a></p>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact Form-->
      <section class="section section-sm section-last bg-default text-left">
  <div class="container">
    <article class="title-classic">
      <div class="title-classic-title">
        <h3>Nous contacter</h3>
      </div>
      <div class="title-classic-text">
        <p>Si vous avez des questions, il vous suffit de remplir le formulaire de contact.</p>
      </div>
    </article>
    
    <form class="rd-form rd-form-variant-2 rd-mailform" method="post" action="formulaire.php">
  <div class="row row-14 gutters-14">
    <div class="col-md-4">
      <div class="form-wrap">
        <input class="form-input" id="nom" type="text" name="nom" required>
        <label class="form-label" for="nom">Votre Nom</label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-wrap">
        <input class="form-input" id="email" type="email" name="email" required>
        <label class="form-label" for="email">Adresse E-mail</label>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-wrap">
        <input class="form-input" id="tel" type="text" name="tel">
        <label class="form-label" for="tel">N° de téléphone</label>
      </div>
    </div>
    <div class="col-12">
      <div class="form-wrap">
        <label class="form-label" for="contenu">Message</label>
        <textarea class="form-input textarea-lg" id="contenu" name="contenu" required></textarea>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-wrap">
        <label class="form-label" for="IdFormation"></label>
        <select class="form-input" id="formation" name="formation" required>
          <option value="0" disabled selected>Choisir une formation</option>
          <?php
          include('connexion.php');
          $resultat = $cnn->prepare("SELECT * FROM Formation");
          $resultat->execute();
          $ligne = $resultat->fetchAll();
          foreach ($ligne as $formation) {
          ?>
            <option value="<?php echo $formation['IdFormation'] ?>"><?php echo $formation['Descriptif'] ?></option>
          <?php
          }
          $resultat->closeCursor();
          ?>
        </select>
      </div>
    </div>

    <!-- Ajout de la case pour le consentement -->
    <div class="col-12">
      <div class="form-wrap">
        <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
        <label class="form-check-label" for="consent">
          J'accepte que mes données soient utilisées conformément à la <a href="politique-confidentialite.html" target="_blank">politique de confidentialité</a>.
        </label>
      </div>
    </div>

  </div>
  <button class="button button-primary button-pipaluk" type="submit">Envoyer le message</button>
</form>

  </div>
</section>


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