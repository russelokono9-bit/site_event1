<?php 
session_start();

$conn = new mysqli('localhost','root','','contact_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$alert_type = '';
$alert_message = '';

if (isset($_POST['send'])) {

    // Sécurisation des données
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $number  = trim($_POST['number'] ?? '');
    $plan    = trim($_POST['plan'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $number === '' || $plan === '' || $address === '' || $message === '') {
        $alert_type = 'error';
        $alert_message = "Veuillez remplir tous les champs.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $alert_type = 'error';
        $alert_message = "Veuillez saisir une adresse e-mail valide.";
    } else {
        // Prepared statement
        $stmt = $conn->prepare("INSERT INTO contact_form (name, email, number, plan, address, message) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $name, $email, $number, $plan, $address, $message);
            if ($stmt->execute()) {
                $alert_type = 'success';
                $alert_message = "Votre message a été envoyé avec succès. Nous vous contacterons très bientôt.";
            } else {
                $alert_type = 'error';
                $alert_message = "Une erreur est survenue lors de l’envoi. Veuillez réessayer.";
            }
            $stmt->close();
        } else {
            $alert_type = 'error';
            $alert_message = "Impossible de préparer la requête. Veuillez réessayer plus tard.";
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact</title>

    <!-- font awesome cdn -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <!-- custom css -->
    <link rel="stylesheet" type="text/css" href="css/styles.css">
    <!-- swiper link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    
    <div class="container">
        <?php @include 'header.php'; ?>

        <section class="contact">
            <h1 class="heading">Contactez-nous</h1>
            <form action="" method="post">
                <div class="flex">
                    <div class="inputBox">
                        <span>Votre nom</span>
                        <input type="text" name="name" placeholder="Entrez votre nom complet" required>
                    </div>

                    <div class="inputBox">
                        <span>Votre e-mail</span>
                        <input type="email" name="email" placeholder="Entrez votre adresse e-mail" required>
                    </div>

                    <div class="inputBox">
                        <span>Votre numéro</span>
                        <input type="tel" name="number" placeholder="Entrez votre numéro de téléphone" required>
                    </div> 

                    <div class="inputBox">
                        <span>Choisissez une formule</span>
                        <select name="plan" required>
                            <option value="" selected disabled>Choisissez une formule</option>
                            <option value="Essentielle">Formule Essentielle</option>
                            <option value="Confort">Formule Confort</option>
                            <option value="Premium">Formule Premium</option>
                            <option value="Prestige">Formule Prestige</option>
                        </select>
                    </div>

                    <div class="inputBox">
                        <span>Votre adresse</span>
                        <textarea name="address" placeholder="Entrez votre adresse complète" required cols="30" rows="5"></textarea>
                    </div>  

                    <div class="inputBox">
                        <span>Votre message</span>
                        <textarea name="message" placeholder="Décrivez votre événement, vos dates et vos attentes" required cols="30" rows="6"></textarea>
                    </div>   
                </div>
                <input type="submit" class="btn" name="send" value="Envoyer le message">
            </form>
        </section>
        <?php @include 'footer.php'; ?>
    </div>

     <!-- swiper js -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    <!-- custom js -->
    <script src="js/main.js"></script>

    <?php if ($alert_type && $alert_message): ?>
    <script>
        Swal.fire({
            icon: '<?php echo $alert_type; ?>',
            title: '<?php echo ($alert_type === "success") ? "Merci !" : "Oups..."; ?>',
            text: '<?php echo addslashes($alert_message); ?>',
            confirmButtonText: 'OK',
            confirmButtonColor: '#ef5777'
        }).then((result) => {
            <?php if ($alert_type === 'success'): ?>
            // On peut vider le formulaire après succès
            document.querySelector('.contact form').reset();
            <?php endif; ?>
        });
    </script>
    <?php endif; ?>
</body>
</html>
