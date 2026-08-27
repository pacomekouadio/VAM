<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

// 1. Vérification du jeton CSRF
$csrf_token = $_POST['csrf_token'] ?? '';
if (empty($csrf_token) || !hash_equals($_SESSION['csrf_token'] ?? '', $csrf_token)) {
    echo json_encode(['success' => false, 'message' => 'Jeton de sécurité invalide. Veuillez rafraîchir la page.']);
    exit;
}

// 2. Nettoyage anti-XSS
function cleanInput($data) {
    if (is_null($data)) return '';
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sanitizeHeader($string) {
    return preg_replace('/[\r\n]/', '', $string);
}

$firstname  = cleanInput($_POST['firstname'] ?? '');
$lastname   = cleanInput($_POST['lastname'] ?? '');
$email      = cleanInput($_POST['email'] ?? '');
$subject_in = cleanInput($_POST['subject'] ?? '');
$message    = cleanInput($_POST['message'] ?? '');

// 3. Validation des champs et accumulation des erreurs
$errors = [];

if (empty($firstname) || mb_strlen($firstname) < 2) {
    $errors[] = "Le prénom doit contenir au moins 2 caractères.";
}

if (empty($lastname) || mb_strlen($lastname) < 2) {
    $errors[] = "Le nom doit contenir au moins 2 caractères.";
}

if (empty($email)) {
    $errors[] = "L'adresse e-mail est obligatoire.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'adresse e-mail saisie n'est pas valide (ex: nom@domaine.com).";
}

if (empty($message)) {
    $errors[] = "Le message ne peut pas être vide.";
} elseif (mb_strlen($message) < 10) {
    $errors[] = "Le message doit contenir au moins 10 caractères.";
}

// S'il y a des erreurs, on les renvoie sous forme de liste
if (!empty($errors)) {
    echo json_encode([
        'success' => false, 
        'errors' => $errors // Renvoie le tableau des erreurs
    ]);
    exit;
}

// 4. Envoi de l'email
$to = "prabanne00@gmail.com"; // Remplacez par votre adresse email
$mail_subject_text = !empty($subject_in) ? $subject_in : "Nouveau message de contact";
$subject_encoded = "=?UTF-8?B?" . base64_encode($mail_subject_text) . "?=";

$body  = "Nouveau message reçu depuis le site :\n\n";
$body .= "Nom complet : $firstname $lastname\n";
$body .= "Email       : $email\n";
$body .= "Sujet       : " . ($subject_in ?: 'Non spécifié') . "\n";
$body .= "--------------------------------------------------\n\n";
$body .= "Message :\n$message\n";

$host = preg_replace('/[^a-zA-Z0-9\.\-]/', '', $_SERVER['HTTP_HOST'] ?? 'domaine.com');
$headers = [
    "MIME-Version: 1.0",
    "Content-Type: text/plain; charset=UTF-8; format=flowed",
    "From: " . sanitizeHeader("$firstname $lastname <noreply@$host>"),
    "Reply-To: " . sanitizeHeader($email)
];

if (@mail($to, $subject_encoded, $body, implode("\r\n", $headers))) {
    // Régénérer le token après un envoi réussi
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    echo json_encode([
        'success' => true, 
        'message' => 'Votre message a été envoyé avec succès !'
    ]);
} else {
    echo json_encode([
        'success' => false, 
        'errors' => ['Une erreur technique est survenue lors de l\'envoi de l\'email. Veuillez réessayer.']
    ]);
}
exit;