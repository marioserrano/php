<?php

declare(strict_types=1);
?>
<div class="card">
    <div class="card-header">
        <h3>LLM SEO</h3>
        <p>Wizard/autoinstalador + gestión SEO para LLMs (solo admin).</p>
    </div>
    <div class="card-body">
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($installStatus)): ?>
            <div class="alert alert-info">
                Estado instalación: <?= !empty($installStatus['installed']) ? 'OK' : 'Pendiente' ?>
                (storage: <?= htmlspecialchars((string)($installStatus['storage_path'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)
            </div>
        <?php endif; ?>

        <form method="post" action="?view=plugins&plugin=llm_seo&action=install" style="margin-bottom: 16px;">
            <button type="submit" class="btn btn-warning">Ejecutar wizard/autoinstalador</button>
        </form>

        <form method="post" action="?view=plugins&plugin=llm_seo&action=save">
            <label>
                <input type="checkbox" name="enabled" <?= !empty($settings['enabled']) ? 'checked' : '' ?>>
                Activar plugin LLM SEO
            </label><br><br>

            <label>Base URL pública</label><br>
            <input type="text" name="public_base_url" value="<?= htmlspecialchars((string)($settings['public_base_url'] ?? '/'), ENT_QUOTES, 'UTF-8') ?>" style="width: 100%;"><br><br>

            <label>Máximo de items por tipo</label><br>
            <input type="number" min="1" max="5000" name="max_items_per_type" value="<?= (int)($settings['max_items_per_type'] ?? 500) ?>"><br><br>

            <?php
            $flags = [
                'include_posts' => 'Posts',
                'include_comments' => 'Comentarios',
                'include_videos' => 'Videos',
                'include_images' => 'Imágenes',
                'include_blogs' => 'Blog',
                'include_marketplace' => 'Marketplace',
            ];
            ?>

            <strong>Fuentes de contenido:</strong><br>
            <?php foreach ($flags as $key => $label): ?>
                <label>
                    <input type="checkbox" name="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>" <?= !empty($settings[$key]) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                </label><br>
            <?php endforeach; ?>
            <br>

            <button type="submit" class="btn btn-primary">Guardar configuración</button>
        </form>

        <hr>

        <form method="post" action="?view=plugins&plugin=llm_seo&action=generate">
            <button type="submit" class="btn btn-success">Generar corpus LLM</button>
        </form>
    </div>
</div>
