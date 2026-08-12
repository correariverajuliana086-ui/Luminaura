<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

unset($_SESSION['current_user']);
$_SESSION['notification'] = 'Sesión cerrada con éxito.';

header('Location: profile.php');
exit;
