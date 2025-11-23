<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function setcookie_compat(string $name, string $value, int $expires, string $path = '/', bool $secure = false, bool $httponly = false, string $samesite = 'Lax'): void {
    if (PHP_VERSION_ID >= 70300) {
        setcookie($name, $value, [
            'expires'  => $expires,
            'path'     => $path,
            'secure'   => $secure,
            'httponly' => $httponly,
            'samesite' => $samesite
        ]);
        return;
    }
    $path_with_samesite = $path . '; samesite=' . $samesite;
    setcookie($name, $value, $expires, $path_with_samesite, '', $secure, $httponly);
}

$allowed = ['light','dark','ocean','sunset','forest'];

if (isset($_POST['reset'])) {
  // Clear theme + last_visit (set expiry in the past)
  setcookie_compat('site_theme', '', time() - 3600, '/');
  setcookie_compat('last_visit', '', time() - 3600, '/');
  header('Location: index.php');
  exit;
}

if (!isset($_POST['theme']) || !in_array($_POST['theme'], $allowed, true)) {
  header('Location: index.php');
  exit;
}

$theme = $_POST['theme'];
$expires = time() + 60*60*24*30; // 30 days
setcookie_compat('site_theme', $theme, $expires, '/');

header('Location: index.php');
exit;