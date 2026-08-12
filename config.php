<?php

/**
 * Configuración de Base de Datos y Sesiones para Luminaura
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Configuración de credenciales de Base de Datos (Modificar según tu servidor local o remoto, ej: XAMPP)
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'luminaura');
define('DB_USER', 'root');
define('DB_PASS', '');

// Inicializar la variable de conexión
$pdo = null;
$db_error = null;

try {
    // Intentar conectar usando PDO con codificación UTF-8
    $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Almacenar el error para mostrar instrucciones amigables en la interfaz
    $db_error = $e->getMessage();
}

// Helper para obtener el usuario actual de la sesión
function getCurrentUser()
{
    return isset($_SESSION['current_user']) ? $_SESSION['current_user'] : null;
}

// Helper para comprobar si el usuario es administrador
function isAdmin()
{
    $user = getCurrentUser();
    return $user && isset($user['role']) && $user['role'] === 'admin';
}

// Inicializar el carrito en la sesión si no existe
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Inicializar favoritos en la sesión para usuarios no registrados (invitados)
if (!isset($_SESSION['guest_favorites'])) {
    $_SESSION['guest_favorites'] = ['velvet-gold', 'glow-veil']; // Pre-semillados igual que en React
}

// Obtener favoritos del usuario actual (si está registrado, de la BD; si es invitado, de la sesión)
function getUserFavorites($pdo)
{
    $user = getCurrentUser();
    if ($user && $pdo) {
        try {
            $stmt = $pdo->prepare("SELECT product_id FROM favorites WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    return $_SESSION['guest_favorites'];
}

function toggleArrayValue(array $items, $value)
{
    $index = array_search($value, $items, true);
    if ($index !== false) {
        unset($items[$index]);
        return array_values($items);
    }
    $items[] = $value;
    return $items;
}

// Helper para formatear precios en Euros o Dólares (Luminaura usa Euros/Dólares)
function formatPrice($price)
{
    return '$' . number_format($price, 2, '.', ',');
}

// Mensajes de notificación instantáneos (Flash Messages)
function setNotification($message)
{
    $_SESSION['notification'] = $message;
}

function getNotification()
{
    if (isset($_SESSION['notification'])) {
        $msg = $_SESSION['notification'];
        unset($_SESSION['notification']);
        return $msg;
    }
    return null;
}
