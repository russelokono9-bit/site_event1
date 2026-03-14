<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Accueil - Croquo France</title>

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

    	<section class="home">
    		<div class="swiper home-slider">
    			<div class="swiper-wrapper">
    				<div class="swiper-slide slide" style="background:url(images/home_slider1.jpg) no-repeat center/cover">
    					<div class="content">
    						<h3>Votre Mariage de Rêve</h3>
    						<p>L'instant magique de votre "Oui", entouré d'amour et d'émotions. Moments authentiques capturés pour l'éternité.</p>
    						<a href="about.php" class="btn">Nos Couples</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide" style="background:url(images/home_slider2.jpg) no-repeat center/cover">
    					<div class="content">
    						<h3>Émotions Pures</h3>
    						<p>Rires, larmes de joie, regards complices... Votre histoire d'amour immortalisée avec passion et sensibilité.</p>
    						<a href="portfolio.php" class="btn">Galeries</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide" style="background:url(images/home_slider3.jpg) no-repeat center/cover">
    					<div class="content">
    						<h3>Fête Inoubliable</h3>
    						<p>Invités ravis, danse endiablée, champagne qui coule ! Votre réception de rêve capturée à la perfection.</p>
    						<a href="contact.php" class="btn">Réserver</a>
    					</div>
    				</div>
    			</div>
    			  <div class="swiper-pagination"></div>
    		</div>
    	</section>

    	<section class="services" id="services">
    		<h1 class="heading">Nos Services Premium</h1>
    		<div class="swiper service-slider">
    			<div class="swiper-wrapper">
    				<div class="swiper-slide slide">
    					<img src="images/service-1.jpg" alt="Décoration Mariage">
    					<div class="content">
    						<h3>Décoration Magique</h3>
    						<p>Ambiance féerique pour votre grand jour</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide">
    					<img src="images/service-2.jpg" alt="Gâteaux Mariage">
    					<div class="content">
    						<h3>Gâteaux d'Exception</h3>
    						<p>Saveurs inoubliables pour le plus beau jour</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide">
    					<img src="images/service-3.jpg" alt="Animations">
    					<div class="content">
    						<h3>Animations Festives</h3>
    						<p>Soirée animée et mémorable garantie</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide">
    					<img src="images/service-4.jpg" alt="Prestige">
    					<div class="content">
    						<h3>Services Prestige</h3>
    						<p>Élégance et raffinement absolus</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide">
    					<img src="images/service-5.jpg" alt="Anniversaire Surprise">
    					<div class="content">
    						<h3>Surprises Magiques</h3>
    						<p>Anniversaires qui marquent les esprits</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>

    				<div class="swiper-slide slide">
    					<img src="images/service-6.jpg" alt="Mariage Complet">
    					<div class="content">
    						<h3>Mariage Clé en Main</h3>
    						<p>Votre rêve réalisé de A à Z</p>
    						<a href="about.php" class="btn">Découvrir</a>
    					</div>
    				</div>
    			</div>
    			<div class="swiper-pagination"></div>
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
