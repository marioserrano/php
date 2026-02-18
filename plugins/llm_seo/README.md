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
- **Wizard/autoinstalador** integrado en admin.
- Autocreación de tabla `llm_seo_settings` y carpeta `storage`.
- Configuración desde panel admin (activar/desactivar fuentes y límites).
- Generación de archivos JSON por tipo en `plugins/llm_seo/storage/`.
- `manifest.json` con resumen de lotes generados.

## Instalación (Wizard / Autoinstalador)

### Opción 1: Autoinstalación al entrar al plugin

1. Abre el panel del plugin en admin.
2. Si no está instalado, el controlador ejecuta instalación automática.
3. También puedes forzar instalación con acción `install`.

### Opción 2: Wizard explícito

1. Entra a `admincp.php?view=plugins&plugin=llm_seo&action=install&step=run`.
2. El wizard valida requisitos y ejecuta instalación/reinstalación.

## Integración en panel admin

1. En el router admin, cuando `view=llm-seo` (o `view=plugins&plugin=llm_seo` según tu core), incluye `plugins/llm_seo/admin.php`.
2. Añade una entrada de menú admin hacia `admincp.php?view=llm-seo`.

Ejemplo:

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

- Solo admin puede ejecutar wizard, guardar configuración y generar corpus.
- Sanitiza salida HTML en la vista de administración y wizard.
