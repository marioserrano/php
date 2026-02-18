# Plugin Sngine: LLM SEO

Plugin para generar un corpus JSON orientado a indexación por LLMs con contenido del sitio:

- Posts
- Comentarios
- Videos
- Imágenes
- Blog
- Marketplace

## Características

- Administración **solo para admin** (`assertAdmin`).
- Configuración desde panel admin (activar/desactivar fuentes y límites).
- Generación de archivos JSON por tipo en `plugins/llm_seo/storage/`.
- `manifest.json` con resumen de lotes generados.

## Instalación

1. Ejecuta `plugins/llm_seo/sql/install.sql` en la base de datos de Sngine.
2. Registra `plugins/llm_seo/controllers/admin_llm_seo.php` en el router del panel admin.
3. Asegura que el cargador de plugins incluya `plugins/llm_seo/llm_seo.php`.
4. Da permisos de escritura a `plugins/llm_seo/storage/`.

## Endpoints/artefactos sugeridos

Publicar estáticamente (vía Nginx/Apache) los archivos JSON de `storage` bajo una ruta como:

- `/llm/manifest.json`
- `/llm/posts.json`
- `/llm/comments.json`
- `/llm/videos.json`
- `/llm/images.json`
- `/llm/blogs.json`
- `/llm/marketplace.json`

## Seguridad

- No expone acciones de guardado/generación fuera de panel admin.
- Sanitiza salida HTML en la vista de administración.
