<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio - Croquo France</title>

    <!-- lightGallery style -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.8.3/css/lightgallery.min.css" integrity="sha512-QMCloGTsG2vNSnHcsxYTapI6pFQNnUP6yNizuLL5Wh3ha6AraI6HrJ3ABBaw6SIUHqlSTPQDs/SydiR98oTeaQ==" 
         crossorigin="anonymous" referrerpolicy="no-referrer" />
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

        <section class="portfolio">
            <h1 class="heading">Nos Réalisations</h1>
            <div class="portfolio-container">
                <a href="images/port-img-1.jpg" class="box">
                    <div class="image">
                        <img src="images/port-img-1.jpg" alt="Salle de cérémonie de mariage élégante">
                    </div>
                    <h3>Salle de Cérémonie – Mariage</h3>
                </a>

                <a href="images/port-img-2.jpeg" class="box">
                    <div class="image">
                        <img src="images/port-img-2.jpeg" alt="Salle décorée pour mariage">
                    </div>
                    <h3>Réception de Mariage</h3>
                </a>

                <a href="images/port-img-3.jpg" class="box">
                    <div class="image">
                        <img src="images/port-img-3.jpg" alt="Salle de fête pour anniversaire">
                    </div>
                    <h3>Salle d’Anniversaire</h3>
                </a>

                <a href="images/port-img-4.jpeg" class="box">
                    <div class="image">
                        <img src="images/port-img-4.jpeg" alt="Salle pour mariage ou anniversaire">
                    </div>
                    <h3>Salle Mariage & Anniversaire</h3>
                </a>

                <a href="images/port-img-5.jpg" class="box">
                    <div class="image">
                        <img src="images/port-img-5.jpg" alt="Salle décorée pour événement spécial">
                    </div>
                    <h3>Ambiance Événementielle</h3>
                </a>

                <a href="images/port-img-6.jpeg" class="box">
                    <div class="image">
                        <img src="images/port-img-6.jpeg" alt="Salle prestige pour événement">
                    </div>
                    <h3>Salle Prestige</h3>
                </a>
            </div>
        </section>

        <?php @include 'footer.php'; ?>
    </div>

    <!-- script lightGallery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.8.3/lightgallery.min.js"></script>

    <!-- swiper js -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <!-- custom js -->
    <script src="js/main.js"></script>

    <script>
         // un seul conteneur
        const portfolioContainer = document.querySelector('.portfolio-container');
        if (portfolioContainer) {
            lightGallery(portfolioContainer, {
                 selector: 'a.box',   //<a> est un élément de la galerie
                speed: 500
            });
        }
    </script>
</body>
</html>
