<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/llm_seo.php';

if (!isset($db) || !$db instanceof PDO) {
    throw new RuntimeException('El plugin LLM SEO requiere la instancia PDO en $db.');
}

$plugin = new LLMSeoPlugin($db, dirname(__DIR__) . '/storage');
$plugin->assertAdmin($user ?? null);

$action = $_REQUEST['action'] ?? null;
$message = null;
$error = null;
$installStatus = null;

try {
    if (!$plugin->isInstalled() || $action === 'install') {
        $installStatus = $plugin->install();
        $message = 'Plugin instalado/autoinstalado correctamente.';
    }

    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $plugin->saveSettings([
            'enabled' => isset($_POST['enabled']),
            'public_base_url' => trim((string)($_POST['public_base_url'] ?? '/')),
            'max_items_per_type' => (int)($_POST['max_items_per_type'] ?? 500),
            'include_comments' => isset($_POST['include_comments']),
            'include_posts' => isset($_POST['include_posts']),
            'include_videos' => isset($_POST['include_videos']),
            'include_images' => isset($_POST['include_images']),
            'include_blogs' => isset($_POST['include_blogs']),
            'include_marketplace' => isset($_POST['include_marketplace']),
        ]);
        $message = 'Configuración guardada correctamente.';
    }

    if ($action === 'generate') {
        $manifest = $plugin->generateCorpus();
        $message = 'Corpus generado con éxito: ' . json_encode($manifest, JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $throwable) {
    $error = $throwable->getMessage();
}

$settings = $plugin->getSettings();

include dirname(__DIR__) . '/views/admin_llm_seo.php';
