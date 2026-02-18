<?php

declare(strict_types=1);

/**
 * Punto de entrada para panel admin de Sngine.
 *
 * Ejemplo de uso en router admin existente:
 * if ($view === 'llm-seo') {
 *   require 'plugins/llm_seo/admin.php';
 *   return;
 * }
 */

require_once __DIR__ . '/controllers/admin_llm_seo.php';
