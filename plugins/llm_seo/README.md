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
2. Registra `plugins/llm_seo/admin.php` en el router del panel admin (view sugerida: `llm-seo`).
3. Asegura que el cargador de plugins incluya `plugins/llm_seo/llm_seo.php`.
4. Da permisos de escritura a `plugins/llm_seo/storage/`.

## Integración visual en panel admin

Para que **sí aparezca la vista** en el panel:

1. Añade una entrada de menú en la plantilla del admin apuntando a `admincp.php?view=llm-seo`.
2. En el router admin, cuando `view=llm-seo`, incluye `plugins/llm_seo/admin.php`.
3. El archivo `views/admin_llm_seo.php` renderiza la UI y `controllers/admin_llm_seo.php` maneja guardar/generar.

Ejemplo de enlace de menú:

```html
<li><a href="admincp.php?view=llm-seo">LLM SEO</a></li>
```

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
