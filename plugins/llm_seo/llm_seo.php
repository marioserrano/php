<?php

declare(strict_types=1);

/**
 * Sngine Plugin: LLM SEO
 */
class LLMSeoPlugin
{
    private PDO $db;
    private string $storagePath;

    public function __construct(PDO $db, string $storagePath)
    {
        $this->db = $db;
        $this->storagePath = rtrim($storagePath, '/');
    }

    public function assertAdmin($user): void
    {
        $isAdmin = false;

        if (is_object($user)) {
            $isAdmin = (bool)($user->_is_admin ?? false);
            if (!$isAdmin && isset($user->_data['user_group']) && (int)$user->_data['user_group'] === 1) {
                $isAdmin = true;
            }
        }

        if (!$isAdmin) {
            http_response_code(403);
            throw new RuntimeException('Acceso denegado: solo administradores.');
        }
    }

    public function isInstalled(): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM information_schema.tables
             WHERE table_schema = DATABASE() AND table_name = :table_name'
        );
        $stmt->execute([':table_name' => 'llm_seo_settings']);

        return (int)$stmt->fetchColumn() > 0;
    }

    public function install(): array
    {
        $this->db->exec(
            'CREATE TABLE IF NOT EXISTS `llm_seo_settings` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `setting_key` VARCHAR(128) NOT NULL,
              `setting_value` LONGTEXT NULL,
              `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uniq_setting_key` (`setting_key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;'
        );

        $defaults = [
            'enabled' => true,
            'public_base_url' => '/',
            'max_items_per_type' => 500,
            'include_comments' => true,
            'include_posts' => true,
            'include_videos' => true,
            'include_images' => true,
            'include_blogs' => true,
            'include_marketplace' => true,
        ];

        $this->saveSettings($defaults);

        if (!is_dir($this->storagePath) && !mkdir($concurrentDirectory = $this->storagePath, 0775, true) && !is_dir($concurrentDirectory)) {
            throw new RuntimeException('No se pudo crear el directorio de storage del plugin.');
        }

        return [
            'installed' => $this->isInstalled(),
            'storage_path' => $this->storagePath,
        ];
    }

    public function getSettings(): array
    {
        $defaults = [
            'enabled' => true,
            'public_base_url' => '/',
            'max_items_per_type' => 500,
            'include_comments' => true,
            'include_posts' => true,
            'include_videos' => true,
            'include_images' => true,
            'include_blogs' => true,
            'include_marketplace' => true,
        ];

        if (!$this->isInstalled()) {
            return $defaults;
        }

        $stmt = $this->db->query('SELECT setting_key, setting_value FROM llm_seo_settings');
        $rows = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

        foreach ($rows as $row) {
            $value = json_decode((string)$row['setting_value'], true);
            $defaults[$row['setting_key']] = $value === null ? $row['setting_value'] : $value;
        }

        return $defaults;
    }

    public function saveSettings(array $settings): void
    {
        if (!$this->isInstalled()) {
            $this->install();
        }

        $allowedKeys = [
            'enabled',
            'public_base_url',
            'max_items_per_type',
            'include_comments',
            'include_posts',
            'include_videos',
            'include_images',
            'include_blogs',
            'include_marketplace',
        ];

        $stmt = $this->db->prepare(
            'INSERT INTO llm_seo_settings (setting_key, setting_value) VALUES (:key, :value)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );

        foreach ($allowedKeys as $key) {
            if (!array_key_exists($key, $settings)) {
                continue;
            }
            $stmt->execute([
                ':key' => $key,
                ':value' => json_encode($settings[$key], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            ]);
        }
    }

    public function generateCorpus(): array
    {
        if (!$this->isInstalled()) {
            $this->install();
        }

        $settings = $this->getSettings();
        if (empty($settings['enabled'])) {
            return ['status' => 'disabled'];
        }

        if (!is_dir($this->storagePath) && !mkdir($concurrentDirectory = $this->storagePath, 0775, true) && !is_dir($concurrentDirectory)) {
            throw new RuntimeException('No se pudo crear el directorio de salida LLM SEO.');
        }

        $max = max(1, (int)$settings['max_items_per_type']);
        $manifest = [
            'generated_at' => gmdate('c'),
            'files' => [],
        ];

        $types = [
            'posts' => (bool)$settings['include_posts'],
            'comments' => (bool)$settings['include_comments'],
            'videos' => (bool)$settings['include_videos'],
            'images' => (bool)$settings['include_images'],
            'blogs' => (bool)$settings['include_blogs'],
            'marketplace' => (bool)$settings['include_marketplace'],
        ];

        foreach ($types as $type => $enabled) {
            if (!$enabled) {
                continue;
            }

            $records = $this->fetchContentType($type, $max);
            $targetFile = sprintf('%s/%s.json', $this->storagePath, $type);
            file_put_contents($targetFile, json_encode($records, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            $manifest['files'][$type] = [
                'count' => count($records),
                'path' => basename($targetFile),
            ];
        }

        file_put_contents(
            $this->storagePath . '/manifest.json',
            json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );

        return $manifest;
    }

    private function fetchContentType(string $type, int $limit): array
    {
        $queries = [
            'posts' => 'SELECT post_id AS id, text, time AS created_at FROM posts ORDER BY post_id DESC LIMIT :limit',
            'comments' => 'SELECT comment_id AS id, text, time AS created_at FROM posts_comments ORDER BY comment_id DESC LIMIT :limit',
            'videos' => 'SELECT video_id AS id, title, source, time AS created_at FROM posts_videos ORDER BY video_id DESC LIMIT :limit',
            'images' => 'SELECT photo_id AS id, source, time AS created_at FROM posts_photos ORDER BY photo_id DESC LIMIT :limit',
            'blogs' => 'SELECT post_id AS id, title, text, time AS created_at FROM blogs_posts ORDER BY post_id DESC LIMIT :limit',
            'marketplace' => 'SELECT product_id AS id, name, price, time AS created_at FROM posts_products ORDER BY product_id DESC LIMIT :limit',
        ];

        if (!isset($queries[$type])) {
            return [];
        }

        if (!$this->isTableAvailableForType($type)) {
            return [];
        }

        $stmt = $this->db->prepare($queries[$type]);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        foreach ($rows as &$row) {
            $row['type'] = $type;
        }

        return $rows;
    }

    private function isTableAvailableForType(string $type): bool
    {
        $tablesByType = [
            'posts' => 'posts',
            'comments' => 'posts_comments',
            'videos' => 'posts_videos',
            'images' => 'posts_photos',
            'blogs' => 'blogs_posts',
            'marketplace' => 'posts_products',
        ];

        if (!isset($tablesByType[$type])) {
            return false;
        }

        $stmt = $this->db->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table_name');
        $stmt->execute([':table_name' => $tablesByType[$type]]);

        return (int)$stmt->fetchColumn() > 0;
    }
}
