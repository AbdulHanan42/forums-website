<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// NOTE: Placeholder signup handler. Integrate with real users table later.
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

if ($email === '' || $password === '' || $confirm === '') {
    if (isset($_POST['ajax'])) { echo 'All fields are required'; exit; }
}

if ($password !== $confirm) {
    if (isset($_POST['ajax'])) { echo 'Passwords do not match'; exit; }
}

if ($email !== '' && $password !== '' && $password === $confirm) {
    // Assume account created; log the user in
    $_SESSION['loggedin'] = true;
    $_SESSION['user_email'] = $email;
    if (isset($_POST['ajax'])) { echo '1'; exit; }
    $redirect = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : '/forums/';
    header('Location: ' . $redirect);
    exit;
}

if (isset($_POST['ajax'])) { echo 'Signup failed'; exit; }

$redirect = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : '/forums/';
header('Location: ' . $redirect);
exit;
?>

