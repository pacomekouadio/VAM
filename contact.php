<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Nettoyage et récupération des données du formulaire
    $name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email   = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    // 2. Validation des champs obligatoires
    if (empty($name) || !$email || empty($subject) || empty($message)) {
        header('Location: index.php?status=error#contact');
        exit;
    }

    // 3. Configuration de l'expéditeur et du destinataire
    $to = "prabanne00@gmail.com"; // Réception des messages sur ton compte Gmail

    // En-têtes conformes aux exigences de Gmail (Avoid Spam / Mail Rejection)
    $headers  = "From: " . $name . " <prabanne00@gmail.com>\r\n"; // Expéditeur configuré sur XAMPP
    $headers .= "Reply-To: " . $name . " <" . $email . ">\r\n";     // Répondre directement à l'utilisateur
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Structure du message
    $email_body  = "Nouveau message envoyé depuis le site Vacance Musique (VAM) :\n\n";
    $email_body .= "--------------------------------------------------\n";
    $email_body .= "Nom complet : " . $name . "\n";
    $email_body .= "Adresse Email : " . $email . "\n";
    $email_body .= "Sujet : " . $subject . "\n";
    $email_body .= "--------------------------------------------------\n\n";
    $email_body .= "Message :\n" . $message . "\n";

    // 4. Envoi de l'email via la fonction native mail()
    $mailSent = @mail($to, "VAM Contact : " . $subject, $email_body, $headers);

    // Redirection vers le formulaire avec le message de succès ou d'erreur
    if ($mailSent) {
        header('Location: index.php?status=success#contact');
    } else {
        header('Location: index.php?status=error#contact');
    }
    exit;

} else {
    header('Location: index.php');
    exit;
}