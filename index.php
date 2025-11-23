<?php
// index.php (safe version)
// 1) Show errors during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 2) Set timezone (ok on any PHP)
date_default_timezone_set('Asia/Baghdad');

// 3) Cookie helper compatible with old PHP (<7.3) and new (>=7.3)
function setcookie_compat(string $name, string $value, int $expires, string $path = '/', bool $secure = false, bool $httponly = false, string $samesite = 'Lax'): void {
    // New array syntax available on PHP 7.3+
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
    // Older PHP: append SameSite to path (common workaround)
    $path_with_samesite = $path . '; samesite=' . $samesite;
    setcookie($name, $value, $expires, $path_with_samesite, '', $secure, $httponly);
}

// 4) THEME
$allowed = ['light','dark','ocean','sunset','forest'];
$default = 'light';
$theme = $default;
if (isset($_COOKIE['site_theme']) && in_array($_COOKIE['site_theme'], $allowed, true)) {
  $theme = $_COOKIE['site_theme'];
}

// 5) LAST VISIT (read old, then set new)
// Read previous if present
$last_visit = isset($_COOKIE['last_visit']) ? (int) $_COOKIE['last_visit'] : null;
// Set/update for next time (30 days)
$lv_expires = time() + 60*60*24*30;
setcookie_compat('last_visit', (string) time(), $lv_expires, '/');

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Theme Cookie Test</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root { --bg:#f7f7fb; --fg:#111; --accent:#3b82f6; }
    body { margin:0; font-family:system-ui, Arial; background:var(--bg); color:var(--fg); }
    .wrap { max-width:720px; margin:2rem auto; padding:0 1rem; }
    .card { padding:1rem; border-radius:.75rem; border:1px solid #ddd; background:#fff; }
    button { padding:.6rem 1rem; border:0; border-radius:.5rem; background:var(--accent); color:#fff; cursor:pointer; }
    .themes { display:grid; grid-template-columns:repeat(auto-fit,minmax(120px,1fr)); gap:.5rem; margin:1rem 0; }
    .themes label { display:flex; gap:.5rem; align-items:center; padding:.5rem; background:#eee; border-radius:.5rem; }
    .theme-light  { --bg:#f7f7fb; --fg:#111;   --accent:#3b82f6; }
    .theme-dark   { --bg:#0f172a; --fg:#e5e7eb;--accent:#8b5cf6; }
    .theme-ocean  { --bg:#031a25; --fg:#d9f0ff;--accent:#22d3ee; }
    .theme-sunset { --bg:#2a0e12; --fg:#ffe8e1;--accent:#f97316; }
    .theme-forest { --bg:#0f1a14; --fg:#e6ffed;--accent:#22c55e; }
  </style>
</head>
<body class="theme-<?php echo htmlspecialchars($theme, ENT_QUOTES); ?>">
  <div class="wrap">
    <h1>Theme Cookie Test</h1>
    <p>Current theme: <strong><?php echo htmlspecialchars($theme, ENT_QUOTES); ?></strong></p>

    <?php if ($last_visit): ?>
      <p>Last visited: <strong><?php echo date('Y-m-d H:i:s', $last_visit); ?></strong></p>
    <?php else: ?>
      <p><strong>First time here!</strong></p>
    <?php endif; ?>

    <form action="set-theme.php" method="post" class="card">
      <h2>Pick a theme</h2>
      <div class="themes">
        <label><input type="radio" name="theme" value="light"  required> Light</label>
        <label><input type="radio" name="theme" value="dark">   Dark</label>
        <label><input type="radio" name="theme" value="ocean">  Ocean</label>
        <label><input type="radio" name="theme" value="sunset"> Sunset</label>
        <label><input type="radio" name="theme" value="forest"> Forest</label>
      </div>
      <button type="submit">Apply Theme</button>
    </form>

    <form action="set-theme.php" method="post" style="margin-top:1rem;">
      <input type="hidden" name="reset" value="1">
      <button type="submit">Reset to default</button>
    </form>
  </div>
</body>
</html>