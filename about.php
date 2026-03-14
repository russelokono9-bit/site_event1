<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>À propos</title>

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

        <section class="about">
            <img src="images/about.png" alt="Équipe Croquo France à l’œuvre">
            <h3>À propos de Croquo France</h3>
            <p>
                Croquo France est une agence spécialisée dans l’organisation d’événements et de mariages
                raffinés, créée avec une idée simple&nbsp;: transformer chaque instant important en un
                souvenir inoubliable. Depuis plusieurs années, nous accompagnons des couples, des familles
                et des entreprises dans la conception, la planification et la réalisation de moments uniques,
                pensés dans le moindre détail.
            </p>
            <p>
                Notre équipe est composée de passionnés d’événementiel, de créatifs et de coordinateurs
                expérimentés qui travaillent main dans la main pour donner vie à votre vision. Qu’il s’agisse
                d’un mariage intimiste, d’une grande réception, d’un anniversaire, d’une soirée privée ou
                d’un événement professionnel, nous imaginons des scénarios sur mesure qui reflètent votre
                personnalité, vos valeurs et votre histoire.
            </p>
            <p>
                De la décoration de la salle au choix du traiteur, de la gestion des prestataires à la
                coordination du jour J, nous vous proposons un accompagnement complet pour que vous puissiez
                profiter pleinement de votre événement, l’esprit léger. Nous attachons une grande importance
                à l’écoute, au conseil et à la transparence, afin de construire une relation de confiance
                avec chacun de nos clients.
            </p>
            <p>
                Basée au cœur de la ville, Croquo France intervient sur différents types de lieux&nbsp;:
                salles de réception, espaces extérieurs, hôtels, villas privées… Chaque projet est pour nous
                un nouveau défi créatif, l’occasion d’apporter une touche d’élégance, de modernité et
                d’authenticité. Notre objectif&nbsp;: sublimer vos moments forts et faire de votre événement
                une expérience mémorable pour vous et vos invités.
            </p>
            <p>
                Si vous rêvez d’un mariage harmonieux, d’une fête chaleureuse ou d’un événement professionnel
                impactant, notre équipe est à vos côtés pour vous conseiller et vous accompagner à chaque étape.
                Ensemble, donnons vie à vos idées et créons des instants qui resteront gravés dans les mémoires.
            </p>
            <a href="contact.php" class="btn">Nous contacter</a>
        </section>

        <section class="team">
            <h1 class="heading">Notre Équipe</h1>
            <div class="box-container">
                <div class="box">
                    <img src="images/team-1.jpg" alt="Photo du membre de l’équipe">
                    <h3>John Willy</h3>
                    <p>Wedding Planner Senior</p>
                    <div class="share">
                        <a href="#" class="fab fa-facebook-f"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-linkedin"></a>
                    </div>
                </div>

                <div class="box">
                    <img src="images/team-2.jpg" alt="Photo du membre de l’équipe">
                    <h3>Jeanne Beth</h3>
                    <p>Coordinatrice d’Événements</p>
                    <div class="share">
                        <a href="#" class="fab fa-facebook-f"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-linkedin"></a>
                    </div>
                </div>

                <div class="box">
                    <img src="images/team-3.jpg" alt="Photo du membre de l’équipe">
                    <h3>Marthin Assero</h3>
                    <p>Designer & Décorateur</p>
                    <div class="share">
                        <a href="#" class="fab fa-facebook-f"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-linkedin"></a>
                    </div>
                </div>

                <div class="box">
                    <img src="images/team-4.jpg" alt="Photo du membre de l’équipe">
                    <h3>Géraldine Cuither</h3>
                    <p>Responsable Expérience Client</p>
                    <div class="share">
                        <a href="#" class="fab fa-facebook-f"></a>
                        <a href="#" class="fab fa-twitter"></a>
                        <a href="#" class="fab fa-instagram"></a>
                        <a href="#" class="fab fa-linkedin"></a>
                    </div>
                </div>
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
