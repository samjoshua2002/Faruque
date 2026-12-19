<?php
// Standalone 500 page: no database, no shared includes, so it still works when something is broken.
// Used by the PHP exception handler (includes/bootstrap.php) and by Apache's ErrorDocument 500.
if (!headers_sent()) {
    http_response_code(500);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
}
$base = defined('BASE_URL') ? BASE_URL : '/' . trim(explode('/errors/', $_SERVER['SCRIPT_NAME'] ?? '/')[0], '/') . '/';
$base = preg_replace('~/+~', '/', $base);
$h = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>500 · Something went wrong | Vibration Control and Energy Harvesting Lab</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{min-height:100vh;display:flex;flex-direction:column;font-family:'DM Sans',system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;color:#1c1c1c;background:#fdfdfd}
  .bar{background:#205a28;color:#fff;padding:18px max(24px,calc((100% - 1272px)/2));font-weight:700}
  .bar a{color:#fff;text-decoration:none;display:inline-flex;align-items:center;gap:12px}
  .bar img{width:44px;height:44px}
  main{flex:1;width:min(1272px,100% - 48px);margin:0 auto;padding:120px 0 140px}
  .code{display:inline-block;border-left:3px solid #c72b32;padding:2px 10px;font-size:14px;font-weight:600;letter-spacing:1.2px;text-transform:uppercase;color:#c72b32}
  h1{margin-top:18px;font-size:36px;line-height:1.28}
  p{margin-top:8px;max-width:520px;font-size:18px;line-height:1.45;color:#5a5a5a}
  .link{display:inline-block;margin-top:28px;margin-right:24px;font-size:16px;font-weight:500;color:#205a28;text-decoration:none;border-bottom:1px solid currentColor;padding-bottom:2px;background:none;border-top:0;border-left:0;border-right:0;cursor:pointer;font-family:inherit}
  .link:hover{color:#c72b32}
  pre{margin-top:24px;max-width:760px;white-space:pre-wrap;background:#fff3f3;border:1px solid #f3a6a6;padding:12px;border-radius:6px;font-size:13px}
  @media(max-width:800px){main{padding:56px 0 72px}h1{font-size:24px}p{font-size:15px}.bar{padding:14px 14px;font-size:14px}.bar img{width:36px;height:36px}}
</style>
</head>
<body>
<header class="bar"><a href="<?= $h($base) ?>"><img src="<?= $h($base) ?>assets/images/logo.svg" alt="">Vibration Control and Energy Harvesting Lab</a></header>
<main>
  <p class="code">Error 500</p>
  <h1>Something went wrong</h1>
  <p>An unexpected problem occurred. Please try again in a moment.</p>
  <button class="link" onclick="location.reload()">Try again</button>
  <a class="link" href="<?= $h($base) ?>">&larr; Back to home</a>
  <?php if (!empty($debugMessage)): ?><pre><?= $h($debugMessage) ?></pre><?php endif; ?>
</main>
</body>
</html>
