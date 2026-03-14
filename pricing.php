<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tarifs</title>

    <!-- font awesome cdn -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!-- custom css -->
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <!-- swiper link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
</head>
<body>
    
    <div class="container">
        <?php @include 'header.php'; ?>

        <section class="pricing" id="plan">
            <h1 class="heading">Nos Formules</h1>
            <div class="box-container">
                <div class="box">
                    <h3>Formule Essentielle</h3>
                    <div class="price">250 000 FCFA</div>
                    <div class="list">
                        <p><i class="fas fa-check"></i> Reportage photo de la cérémonie</p>
                        <p><i class="fas fa-check"></i> Maquillage de la mariée</p>
                        <p><i class="fas fa-check"></i> Coordination de la cérémonie</p>
                        <p><i class="fas fa-check"></i> Collation simple & boissons</p>
                        <p><i class="fas fa-check"></i> Cartes d’invitation numériques</p>
                    </div>
                    <a href="contact.php" class="btn">Choisir cette formule</a>
                </div>

                <div class="box">
                    <h3>Formule Confort</h3>
                    <div class="price">650 000 FCFA</div>
                    <div class="list">
                        <p><i class="fas fa-check"></i> Reportage photo journée complète</p>
                        <p><i class="fas fa-check"></i> Maquillage & coiffure de la mariée</p>
                        <p><i class="fas fa-check"></i> Décoration élégante de la salle</p>
                        <p><i class="fas fa-check"></i> Repas & boissons pour les invités</p>
                        <p><i class="fas fa-check"></i> Gestion des invitations et de l’accueil</p>
                    </div>
                    <a href="contact.php" class="btn">Choisir cette formule</a>
                </div>

                <div class="box">
                    <h3>Formule Premium</h3>
                    <div class="price">850 000 FCFA</div>
                    <div class="list">
                        <p><i class="fas fa-check"></i> Photo & vidéo professionnelles</p>
                        <p><i class="fas fa-check"></i> Maquillage, coiffure & retouches</p>
                        <p><i class="fas fa-check"></i> Cérémonie & réception organisées</p>
                        <p><i class="fas fa-check"></i> Menu complet & boissons à volonté</p>
                        <p><i class="fas fa-check"></i> Album souvenir & galerie en ligne</p>
                    </div>
                    <a href="contact.php" class="btn">Choisir cette formule</a>
                </div>

                <div class="box">
                    <h3>Formule Prestige</h3>
                    <div class="price">1 200 000 FCFA</div>
                    <div class="list">
                        <p><i class="fas fa-check"></i> Organisation sur mesure de A à Z</p>
                        <p><i class="fas fa-check"></i> Photo, vidéo & album de luxe</p>
                        <p><i class="fas fa-check"></i> Décoration premium de la salle</p>
                        <p><i class="fas fa-check"></i> Traiteur haut de gamme & service</p>
                        <p><i class="fas fa-check"></i> Animation DJ & coordination complète</p>
                    </div>
                    <a href="contact.php" class="btn">Choisir cette formule</a>
                </div>
            </div>
        </section>

        <section class="reviews">
            <h1 class="heading">Avis de Nos Clients</h1>
            <div class="swiper reviews-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide slider">
                        <img src="images/pic-3.jpg" alt="Photo cliente satisfaite">
                        <h3>Kelly Muther</h3>
                        <p>“Une équipe à l’écoute, une journée parfaite du début à la fin. Nos invités parlent encore de notre mariage !”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <div class="swiper-slide slider">
                        <img src="images/pic-1.jpg" alt="Photo client satisfait">
                        <h3>John Doe</h3>
                        <p>“Organisation impeccable, zéro stress pour nous. Nous avons juste profité de chaque instant.”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <div class="swiper-slide slider">
                        <img src="images/pic-4.jpg" alt="Photo cliente satisfaite">
                        <h3>Murielle Krisse</h3>
                        <p>“Décoration magnifique, ambiance chaleureuse, tout était au-delà de nos attentes. Merci Croquo France !”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <div class="swiper-slide slider">
                        <img src="images/pic-2.jpg" alt="Photo client satisfait">
                        <h3>Willy Eliot</h3>
                        <p>“Une équipe professionnelle et souriante. Nous avons vécu un moment magique avec nos proches.”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <div class="swiper-slide slider">
                        <img src="images/pic-5.jpg" alt="Photo cliente satisfaite">
                        <h3>Émilie Koe</h3>
                        <p>“Tout était parfaitement coordonné, du décor au service. Une expérience que je recommande les yeux fermés.”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>

                    <div class="swiper-slide slider">
                        <img src="images/pic-6.jpg" alt="Photo client satisfait">
                        <h3>Konaté John</h3>
                        <p>“Un souvenir inoubliable pour toute notre famille. Merci pour votre professionnalisme et votre créativité.”</p>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                 <div class="swiper-pagination reviews-pagination"></div>
            </div>
        </section>

        <?php @include 'footer.php'; ?>
    </div>

     <!-- swiper js -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <!-- custom js -->
    <script src="js/main.js"></script>
</body>
</html>
