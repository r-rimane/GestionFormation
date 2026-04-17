<!DOCTYPE html>
<html class="wide wow-animation" lang="en">
  <head>
    <title>Noor Tech - Accueil</title>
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
                    <li class="rd-nav-item active"><a class="rd-nav-link" href="index.php">Accueil</a>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="about.php">À propos</a>
                    </li>
                    <li class="rd-nav-item"><a class="rd-nav-link" href="formations.php">Nos formations</a>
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
      
      <!-- Swiper-->
      <?php
      
    include('connexion.php');
    

   
     
    $resultat = $cnn->prepare("SELECT * FROM FORMATION INNER JOIN THEME ON FORMATION.IdTheme = THEME.IdTheme order by RAND() LIMIT 3");
    $resultat->execute();
    
     
    $formations = $resultat->fetchAll();
    $count = 0;
?>
 
<section class="section swiper-container swiper-slider swiper-slider-corporate swiper-pagination-style-2" data-loop="true" data-autoplay="5000" data-simulate-touch="true" data-nav="false" data-direction="vertical">
    <div class="swiper-wrapper text-left">
        <?php
        foreach ($formations as $ligne) {
            if ($count >= 3) break;  
        ?>
            <div class="swiper-slide context-dark" data-slide-bg="images/<?php echo $ligne['ImageFormation'] ?>">
                <div class="swiper-slide-caption section-md">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-10">
                                <h6 class="text-uppercase" data-caption-animate="fadeInRight" data-caption-delay="0"><?php echo $ligne['NomTheme'] ?></h6>
                                <h2 class="oh font-weight-light" data-caption-animate="slideInUp" data-caption-delay="100"><span></span><span class="font-weight-bold"><?php echo $ligne['Descriptif'] ?></span></h2>
                                <a class="button button-default-outline button-ujarak" href="Plaquettes/<?php echo $ligne['NomFichier'] ?>" download="Plaquettes/<?php echo $ligne['NomFichier']?>" data-caption-animate="fadeInLeft" data-caption-delay="0">Télécharger la plaquette</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php
            $count++;  
        }
        ?>
    </div>
    <div class="swiper-pagination"></div> 
</section>
<?php
    $resultat->closeCursor();
?>



 

        
      
       
      <?php
    include('connexion.php');
    $resultat = $cnn->prepare("SELECT * FROM THEME");
    $resultat->execute();
    
    $themes = $resultat->fetchAll();
    ?>
    <section class="section section-lg section-top-1 bg-gray-4">
        <div class="container offset-negative-1">
          <div class="box-categories cta-box-wrap">
            <div class="box-categories-content">
              <div class="row justify-content-center">
                <?php
                foreach ($themes as $ligne) {
                ?>
                <div class="col-md-4 wow fadeInDown col-9" data-wow-delay=".2s">
                  <ul class="list-marked-2 box-categories-list">
                    <a href="formations.php#<?php echo $ligne['IdTheme']; ?>"><li>
                      <img src="images/<?php echo $ligne['ImageTheme']; ?>" alt="" width="368" height="420"/>
                      <h5 class="box-categories-title"><?php echo $ligne['NomTheme']; ?></h5>
                    </li></a>
                  </ul>
                </div>
                <?php
                }
                ?>
              </div>
            </div>
          </div>
        </div>
    </section>
    <?php
    $resultat->closeCursor();
?>

      <!-- Discover New Horizons-->
      <section class="section section-sm section-first bg-default text-md-left">
        <div class="container">
          <div class="row row-50 align-items-center justify-content-center justify-content-xl-between">
            <div class="col-lg-6 text-center wow fadeInUp"><img src="images/dev-competences.jpg" alt="" width="556" height="382"/>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-delay=".1s">
              <div class="box-width-lg-470">
                <h3>Développez des compétences</h3>
                <!-- Bootstrap tabs-->
                <div class="tabs-custom tabs-horizontal tabs-line tabs-line-big tabs-line-style-2 text-center text-md-left" id="tabs-7">
                  <!-- Nav tabs-->
                  <ul class="nav nav-tabs">
                    <li class="nav-item" role="presentation"><a class="nav-link active" href="#tabs-7-1" data-toggle="tab">A propos</a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="#tabs-7-2" data-toggle="tab">Pourquoi nous</a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="#tabs-7-3" data-toggle="tab">Notre mission</a></li>
                  </ul>
                  <!-- Tab panes-->
                  <div class="tab-content">
                    <div class="tab-pane fade show active" id="tabs-7-1">
                      <p>NoorTech s'engage à offrir des formations informatiques de qualité et accessibles à tous. Nous sommes passionnés par l'apprentissage numérique et par le partage des connaissances avec nos apprenants.</p>
                      <div class="group-md group-middle"><a class="button button-secondary button-pipaluk" href="contact.php">Nous contacter</a><a class="button button-black-outline button-md" href="about.php">En savoir plus</a></div>
                    </div>
                    <div class="tab-pane fade" id="tabs-7-2">
                      <p>Nous sommes fiers de proposer des formations pratiques et enrichissantes, conçues pour répondre aux besoins réels du monde professionnel. Avec NoorTech, développez vos compétences dans un environnement d'apprentissage authentique et stimulant.</p>
                      <div class="group-md group-middle"><a class="button button-secondary button-pipaluk" href="contact.php">Nous contacter</a><a class="button button-black-outline button-md" href="about.php">En savoir plus</a></div>
                    </div>
                    <div class="tab-pane fade" id="tabs-7-3">
                      <p>Notre mission est de fournir une expérience d'apprentissage exceptionnelle tout en devenant une référence incontournable pour les formations en informatique.</p>
                      <div class="group-md group-middle"><a class="button button-secondary button-pipaluk" href="contact.php">Nous contacter</a><a class="button button-black-outline button-md" href="about.php">En savoir plus</a></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--	Our Services-->
      <section class="section section-sm">
  <div class="container">
    <h3>Nos Services</h3>
    <div class="row row-30">
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-equalization3"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Sélection personnalisée</a></h5>
              <p class="box-icon-classic-text">Notre système unique vous permet de trouver la formation qui correspond parfaitement à vos besoins.</p>
            </div>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-circular220"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Large choix de formations</a></h5>
              <p class="box-icon-classic-text">Nous proposons un large éventail de formations soigneusement sélectionnées, couvrant différents domaines de l'informatique.</p>
            </div>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-favourites5"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Service hautement qualifié</a></h5>
              <p class="box-icon-classic-text">Nos formateurs sont compétents, expérimentés et passionnés, pour vous offrir le meilleur apprentissage possible.</p>
            </div>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-headphones32"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Support 24/7</a></h5>
              <p class="box-icon-classic-text">Notre équipe est disponible à tout moment pour répondre à vos questions et vous accompagner dans votre parcours.</p>
            </div>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-hot67"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Contenu de qualité</a></h5>
              <p class="box-icon-classic-text">Nos programmes sont élaborés avec soin pour garantir un apprentissage pratique et adapté à vos objectifs.</p>
            </div>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-lg-4">
        <article class="box-icon-classic">
          <div class="unit box-icon-classic-body flex-column flex-md-row text-md-left flex-lg-column text-lg-center flex-xl-row text-xl-left">
            <div class="unit-left">
              <div class="box-icon-classic-icon fl-bigmug-line-wallet26"></div>
            </div>
            <div class="unit-body">
              <h5 class="box-icon-classic-title"><a>Garantie meilleur rapport qualité-prix</a></h5>
              <p class="box-icon-classic-text">Nous vous assurons des formations d'excellence à un tarif compétitif.</p>
            </div>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

      
    
      <!-- Different People-->
      <section class="section section-sm">
  <div class="container">
    <h3 class="title-block find-car oh"><span class="d-inline-block wow slideInUp">Des personnes différentes - Une mission commune</span></h3>
    <div class="row row-30 justify-content-center box-ordered">
      <div class="col-sm-6 col-md-5 col-lg-3">
        <!-- Team Modern-->
        <article class="team-modern">
          <div class="team-modern-header"><a class="team-modern-figure" href="#"><img class="img-circles" src="images/Rayan.png" alt="" width="118" height="118"/></a>
            <svg x="0px" y="0px" width="270px" height="70px" viewbox="0 0 270 70" enable-background="new 0 0 270 70" xml:space="preserve">
              <g>
                <path fill="#161616" d="M202.085,0C193.477,28.912,166.708,50,135,50S76.523,28.912,67.915,0H0v70h270V0H202.085z"></path>
              </g>
            </svg>
          </div>
          <div class="team-modern-caption">
            <h6 class="team-modern-name"><a href="#">Rayan Rimane</a></h6>
            <p class="team-modern-status">Fondateur et Directeur général</p>
            <h6 class="team-modern-phone"><a href="tel:#">+33 01 23 45 67 89</a></h6>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-md-5 col-lg-3">
        <!-- Team Modern-->
        <article class="team-modern">
          <div class="team-modern-header"><a class="team-modern-figure" href="#"><img class="img-circles" src="images/Nolan.png" alt="" width="118" height="118"/></a>
            <svg x="0px" y="0px" width="270px" height="70px" viewbox="0 0 270 70" enable-background="new 0 0 270 70" xml:space="preserve">
              <g>
                <path fill="#161616" d="M202.085,0C193.477,28.912,166.708,50,135,50S76.523,28.912,67.915,0H0v70h270V0H202.085z"></path>
              </g>
            </svg>
          </div>
          <div class="team-modern-caption">
            <h6 class="team-modern-name"><a href="#">Nolan Bernard</a></h6>
            <p class="team-modern-status">Consultant en technologies</p>
            <h6 class="team-modern-phone"><a href="tel:#">+33 01 23 45 67 89</a></h6>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-md-5 col-lg-3">
        <!-- Team Modern-->
        <article class="team-modern">
          <div class="team-modern-header"><a class="team-modern-figure" href="#"><img class="img-circles" src="images/Maou.png" alt="" width="118" height="118"/></a>
            <svg x="0px" y="0px" width="270px" height="70px" viewbox="0 0 270 70" enable-background="new 0 0 270 70" xml:space="preserve">
              <g>
                <path fill="#161616" d="M202.085,0C193.477,28.912,166.708,50,135,50S76.523,28.912,67.915,0H0v70h270V0H202.085z"></path>
              </g>
            </svg>
          </div>
          <div class="team-modern-caption">
            <h6 class="team-modern-name"><a href="#">Maou Lemoine</a></h6>
            <p class="team-modern-status">Responsable pédagogique</p>
            <h6 class="team-modern-phone"><a href="tel:#">+33 01 23 45 67 89</a></h6>
          </div>
        </article>
      </div>
      <div class="col-sm-6 col-md-5 col-lg-3">
        <!-- Team Modern-->
        <article class="team-modern">
          <div class="team-modern-header"><a class="team-modern-figure" href="#"><img class="img-circles" src="images/Luzia.png" alt="" width="118" height="118"/></a>
            <svg x="0px" y="0px" width="270px" height="70px" viewbox="0 0 270 70" enable-background="new 0 0 270 70" xml:space="preserve">
              <g>
                <path fill="#161616" d="M202.085,0C193.477,28.912,166.708,50,135,50S76.523,28.912,67.915,0H0v70h270V0H202.085z"></path>
              </g>
            </svg>
          </div>
          <div class="team-modern-caption">
            <h6 class="team-modern-name"><a href="#">Luzia Lefevre</a></h6>
            <p class="team-modern-status">Responsable marketing</p>
            <h6 class="team-modern-phone"><a href="tel:#">+33 01 23 45 67 89</a></h6>
          </div>
        </article>
      </div>
    </div>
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
