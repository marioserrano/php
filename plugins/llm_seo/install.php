<?php

declare(strict_types=1);

require_once __DIR__ . '/llm_seo.php';

if (!isset($db) || !$db instanceof PDO) {
    throw new RuntimeException('El instalador LLM SEO requiere la instancia PDO en $db.');
}

$plugin = new LLMSeoPlugin($db, __DIR__ . '/storage');
$plugin->assertAdmin($user ?? null);

$step = $_GET['step'] ?? 'check';
$message = null;
$error = null;
$status = [
    'php_version' => PHP_VERSION,
    'pdo_mysql' => extension_loaded('pdo_mysql'),
    'installed' => $plugin->isInstalled(),
    'storage_writable' => is_dir(__DIR__ . '/storage') ? is_writable(__DIR__ . '/storage') : is_writable(__DIR__),
];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === 'run') {
        $result = $plugin->install();
        $status['installed'] = (bool)$result['installed'];
        $message = 'Instalación completada correctamente.';
    }
} catch (Throwable $throwable) {
    $error = $throwable->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>LLM SEO Installer</title>
</head>
<body>
    <h1>LLM SEO - Wizard de instalación</h1>

    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <ul>
        <li>PHP: <?= htmlspecialchars($status['php_version'], ENT_QUOTES, 'UTF-8') ?></li>
        <li>PDO MySQL: <?= $status['pdo_mysql'] ? 'OK' : 'Falta extensión' ?></li>
        <li>Storage writable: <?= $status['storage_writable'] ? 'OK' : 'Sin permisos' ?></li>
        <li>Plugin installed: <?= $status['installed'] ? 'Sí' : 'No' ?></li>
    </ul>

    <form method="post" action="?view=plugins&plugin=llm_seo&action=install&step=run">
        <button type="submit">Instalar / Reinstalar</button>
    </form>

    <p><a href="?view=plugins&plugin=llm_seo">Ir al panel del plugin</a></p>
</body>
</html>
