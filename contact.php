<!DOCTYPE html>
<html>
<head>
    <title>Formulaire de Contact</title>
</head>
<body>
    <h2>Contactez-nous</h2>
    
    <form method="post" action="">
        <label>Nom complet: </label>
        <input type="text" name="nom" required><br><br>
        
        <label>Email: </label>
        <input type="email" name="email" required><br><br>
        
        <label>Message: </label><br>
        <textarea name="message" rows="5" cols="40" required></textarea><br><br>
        
        <input type="submit" name="envoyer" value="Envoyer">
        <input type="reset" value="Effacer">
    </form>
    
    <?php
    if(isset($_POST['envoyer'])) {
        $nom = htmlspecialchars(trim($_POST['nom']));
        $email = htmlspecialchars(trim($_POST['email']));
        $message = htmlspecialchars(trim($_POST['message']));
        
        $errors = [];
        
        // Validation
        if(empty($nom)) $errors[] = "Le nom est requis";
        if(empty($email)) $errors[] = "L'email est requis";
        elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
        if(empty($message)) $errors[] = "Le message est requis";
        
        if(empty($errors)) {
            echo "<h3>Merci pour votre message!</h3>";
            echo "<div style='background-color:#e8f4f8; padding:15px; border:1px solid #b0d4e3;'>";
            echo "<p><strong>Nom:</strong> $nom</p>";
            echo "<p><strong>Email:</strong> $email</p>";
            echo "<p><strong>Message:</strong><br>$message</p>";
            echo "</div>";
            
            echo "<p><em>Nous vous répondrons dans les plus brefs délais.</em></p>";
        } else {
            echo "<div style='color:red; background-color:#ffe6e6; padding:10px; border:1px solid red;'>";
            echo "<h4>Erreurs:</h4>";
            echo "<ul>";
            foreach($errors as $error) {
                echo "<li>$error</li>";
            }
            echo "</ul>";
            echo "</div>";
        }
    }
    ?>
</body>
</html>