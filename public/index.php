<?php

declare(strict_types=1);

/**
 * Minimal demo application for the managed-site pilot.
 *
 * It prints everything the real-host checklist needs to see from a browser:
 * the release label, the SHA the panel actually serves (written into every
 * release as `.compose-panel/revision.php`), the PHP runtime identity and the
 * bound gateway port.
 */

$releaseSha = 'unknown';
$revisionFile = dirname(__DIR__) . '/.compose-panel/revision.php';
if (is_file($revisionFile)) {
    ob_start();
    require $revisionFile;
    $releaseSha = trim((string) ob_get_clean()) ?: 'unknown';
}

$label = 'v1';
$labelFile = dirname(__DIR__) . '/VERSION';
if (is_file($labelFile)) {
    $label = trim((string) file_get_contents($labelFile)) ?: 'v1';
}

$rows = [
    'Release label' => $label,
    'Served SHA' => $releaseSha,
    'PHP version' => PHP_VERSION,
    'SAPI' => PHP_SAPI,
    'Server port' => $_SERVER['SERVER_PORT'] ?? 'unknown',
    'Host header' => $_SERVER['HTTP_HOST'] ?? 'unknown',
    'Client address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'X-Forwarded-For' => $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 'absent',
    'X-Forwarded-Proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? 'absent',
    'Request time' => gmdate('c'),
];

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Compose Panel demo site</title>
<style>
    :root { color-scheme: light dark; }
    body { margin: 0; font: 16px/1.5 system-ui, sans-serif; background: Canvas; color: CanvasText; }
    main { max-width: 42rem; margin: 0 auto; padding: 3rem 1.25rem; }
    h1 { font-size: 1.5rem; margin: 0 0 .25rem; }
    p.lead { margin: 0 0 2rem; opacity: .7; }
    dl { display: grid; grid-template-columns: max-content 1fr; gap: .5rem 1.5rem; margin: 0; }
    dt { font-weight: 600; }
    dd { margin: 0; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; overflow-wrap: anywhere; }
    .badge { display: inline-block; padding: .15rem .5rem; border-radius: .4rem; background: #2563eb; color: #fff; font-weight: 600; }
</style>
</head>
<body>
<main>
    <h1>Compose Panel demo site</h1>
    <p class="lead">Served from an immutable release by the managed-site pilot.</p>
    <p><span class="badge"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span></p>
    <dl>
        <?php foreach ($rows as $term => $value): ?>
            <dt><?= htmlspecialchars($term, ENT_QUOTES, 'UTF-8') ?></dt>
            <dd><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></dd>
        <?php endforeach; ?>
    </dl>
</main>
</body>
</html>
