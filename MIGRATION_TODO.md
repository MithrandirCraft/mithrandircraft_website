# Migración PHP/Twig → Jekyll (GitHub Pages)

La web original era una aplicación PHP con Slim + Twig. Ahora es un sitio
estático Jekyll preparado para GitHub Pages. Este archivo documenta lo que se
migró, lo que cambió y lo que no puede funcionar en un hosting estático.

## Estado de la migración

### Migrado

- Todas las rutas y páginas públicas:
  - `/`, `/informacion`, `/comojugar`, `/staff`, `/normas`, `/comandos`,
    `/rangos`, `/descargas`, `/faq`, `/contribucion`, `/votar`, `/imagenes`
  - `/survival`, `/clanes`, `/comandosSurvival`, `/economia`,
    `/rankingsurvival`, `/rankingguilds`, `/marry`, `/secretos`
  - `/boxpvp`
  - `/factions`, `/comandosFactions`, `/economiaFactions`,
    `/jefesFactions`, `/rankingfactions`, `/marryFactions`
  - `/changelog`
- Partials (`header`, `navbar`, `nav`, `nav-survival`, `nav-factions`,
  `nav-boxpvp`, `banner`, `footer`) convertidos a `_includes` y `_layouts`.
- CSS, fuentes, iconos, imágenes, galería, thumbnails y markdown copiados a la
  raíz del sitio.
- Galería de `/imagenes`: ahora usa `_data/gallery.json` y se renderiza con
  Liquid. Se conserva PhotoSwipe + Masonry.
- Estado del servidor Minecraft en portada e `/informacion`: la consulta PHP
  `xPaw/MinecraftPing` se sustituyó por una llamada de navegador a
  `api.mcsrvstat.us` (configurable en `_data/endpoints.yml`).
- Rankings, clanes y bodas: los proxies PHP (`/guilds`, `/factionsstats`,
  `/consultas`) se eliminan y el navegador llama directamente a los endpoints
  originales (configurables en `_data/endpoints.yml`).
- `/secretos`: el POST PHP se sustituyó por un desbloqueo en cliente con hash
  SHA-256 y renderizado Markdown con `marked`.
- Página 404 estática (`404.html`), lista para GitHub Pages.
- Workflow de despliegue para GitHub Pages en `.github/workflows/pages.yml`.

### Páginas ocultas temporalmente

Estas páginas no se publican (`published: false`) y sus enlaces se han quitado
de las navegaciones porque dependen de servicios que no funcionan plenamente en
GitHub Pages. Los archivos se conservan para cuando se resuelva cada caso.

- `/changelog` (Discord)
- `/rankingsurvival`
- `/rankingguilds`
- `/rankingfactions`
- `/marry`
- `/marryFactions`
- `/secretos`

Para volver a publicar una página, elimina `published: false` de su front
matter y vuelve a añadir el enlace en `_includes/nav-survival.html` o
`_includes/nav-factions.html` cuando corresponda.

### Requiere acción / no soportado en GitHub Pages

- [ ] **Changelog de Discord**: la versión PHP usaba un bot token privado para
      leer un canal de Discord. GitHub Pages no ejecuta código de servidor y el
      token no puede exponerse. Se dejó una página informativa con enlace/widget
      de Discord. Opciones:
      1. Generar el changelog en CI con un secret de GitHub y un script Node/PHP.
      2. Usar una función serverless/Cloudflare Worker que haga de proxy.
      3. Mantener una página estática actualizada manualmente.

- [ ] **APIs de rankings/clanes/bodas**: `_data/endpoints.yml` apunta a los
      servicios originales (`play.mithrandircraft.es:8001` y `:4000`). Se
      comprobó que responden por HTTP y sin cabeceras CORS, así que el navegador
      los bloqueará al cargar el sitio desde GitHub Pages (HTTPS + CORS).
      Opciones:
      - Montar un reverse proxy HTTPS con CORS (Cloudflare, nginx, Worker) y
        actualizar `_data/endpoints.yml`.
      - Generar los JSON en CI con GitHub Secrets y servirlos como datos
        estáticos (build programado).
      - Sustituir el fetch por tablas estáticas actualizadas manualmente.

- [ ] **Despliegue**: activar GitHub Pages → Source: "GitHub Actions". El
      workflow `.github/workflows/pages.yml` construye y publica el sitio. Si se
      usa el dominio propio `www.mithrandircraft.es`, añadir un archivo `CNAME`
      o configurarlo en Settings → Pages.

- [ ] **`/secretos` no es realmente secreto**: el contenido Markdown está en
      el repositorio y cualquiera puede abrir `markdown/monopotito.md`. El hash
      solo evita mostrar el código en claro. Si se necesita privacidad real,
      mover el contenido a un servicio serverless con autenticación.

- [ ] **Resource packs (712 MB)**: no se copiaron a la raíz del sitio para no
      superar los límites de GitHub. La página de descargas ya enlaza a Google
      Drive/clientes externos. Si se quieren alojar aquí:
      - Publicarlos como GitHub Release y enlazar los assets, o
      - usar un CDN/almacenamiento externo.

- [ ] **Analytics**: se conservó el snippet antiguo de Google Analytics
      (`UA-53895125-1`). Universal Analytics está retirado; migrar a GA4 si se
      quiere seguir midiendo.

- [ ] **Dominio/baseurl**: el sitio usa rutas absolutas (`/images/...`,
      `/assets/...`) porque está pensado para publicarse en la raíz
      (`https://www.mithrandircraft.es` o `usuario.github.io`).
      Si se publica en `usuario.github.io/nombre-repo`, hay que definir
      `baseurl: "/nombre-repo"` y prefijar las rutas absolutas del contenido.

- [ ] **Enlaces antiguos sin barra final**: las páginas se generan como
      directorios (`/informacion/`, `/survival/`). Los enlaces del contenido
      que apuntan a `/informacion` dependen del redirect de GitHub Pages a la
      barra final. Si se quiere evitar el redirect, normalizar esos enlaces.

- [ ] **Iframes de terceros**: Discord widget, reloj de timeanddate, PayPal y
      vídeos de YouTube pueden fallar según cookies, bloqueadores o políticas
      del proveedor. No hay nada que migrar, pero conviene revisarlos.

## Seguridad: secretos expuestos

- [ ] **Rotar el Discord bot token**. Estaba escrito en claro en el
      `www/index.php` original (eliminado durante la limpieza posterior a la
      migración). Debe considerarse comprometido y regenerarse en el Discord
      Developer Portal. No volver a commitearlo: usar un GitHub Secret + CI o un
      proxy serverless.

- [ ] **Rotar/revisar la API key de consultas**. Se ha movido a
      `_data/endpoints.yml` y, como el navegador la necesita, aparece en el HTML
      generado. No puede considerarse secreta en un sitio estático. Si el
      servicio la valida como credencial, mover las llamadas a un proxy y
      rotarla.

- [ ] **PayPal client-id**: es un identificador público de cliente, pero
      conviene confirmar que el plan de suscripción y el client-id siguen
      activos.

## Cómo añadir imágenes a la galería

1. Copiar la imagen a `gallery/`.
2. Crear el thumbnail `thumbnails/<nombre-sin-extension>.200x200.jpg` (200×200).
3. Regenerar `_data/gallery.json` (por ejemplo con `php` y `getimagesize`, o
   adaptando el script usado durante la migración).

Si falta el thumbnail, la galería usa la imagen original como fallback.

## Desarrollo local

Jekyll y `github-pages` requieren Ruby >= 3.0. El Ruby del sistema en macOS es
2.6 y falla al instalar `ffi`. Instala un Ruby moderno con Homebrew:

```bash
brew install ruby@3.3
export PATH="/opt/homebrew/opt/ruby@3.3/bin:$PATH"
ruby -v
bundle install
bundle exec jekyll serve
```

Abrir `http://127.0.0.1:4000/`.

Para que el PATH persista, añade el `export` a `~/.zshrc`.

## Estructura

- `_config.yml`: configuración de Jekyll.
- `_data/`: banners, endpoints y manifiesto de galería.
- `_includes/`: header, navbar, navegaciones, banner y footer.
- `_layouts/`: layout general y layout de portada.
- `assets/`, `images/`, `gallery/`, `thumbnails/`, `markdown/`: contenido
  estático migrado.
- `www/resourcepacks/`: resource packs originales (712 MB), no migrados y
  excluidos del build de GitHub Pages.
- El antiguo `www/index.php`, `www/.htaccess`, las plantillas Twig de
  `templates/` y el resto de assets duplicados ya se eliminaron.
