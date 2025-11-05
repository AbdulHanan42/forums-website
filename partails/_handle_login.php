<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// NOTE: Placeholder login handler. Integrate with real users table later.
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($email !== '' && $password !== '') {
    $_SESSION['loggedin'] = true;
    $_SESSION['user_email'] = $email;
    if (isset($_POST['ajax'])) {
        echo '1';
        exit;
    }
    $redirect = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : '/forums/';
    header('Location: ' . $redirect);
    exit;
}

if (isset($_POST['ajax'])) {
    echo '0';
    exit;
}

$redirect = isset($_SERVER['HTTP_REFERER']) && $_SERVER['HTTP_REFERER'] !== '' ? $_SERVER['HTTP_REFERER'] : '/forums/';
header('Location: ' . $redirect);
exit;
?>

