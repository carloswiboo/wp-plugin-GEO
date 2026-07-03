# Cómo publicar una actualización de GEO SEO Suite

Este documento es la checklist a seguir **cada vez** que quieras que los sitios
que ya tienen el plugin instalado reciban una actualización automática.

El plugin usa la librería [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker)
apuntando a los **Releases de GitHub**. WordPress revisa periódicamente ese
repositorio y, si encuentra un Release más nuevo que la versión instalada,
muestra el aviso de actualización estándar en Escritorio → Plugins.

---

## 0. Configuración inicial (solo la primera vez)

Antes del primer release necesitas:

1. Crear un repositorio **público** en GitHub, por ejemplo `geo-seo-suite`.
2. Reemplazar `TU-USUARIO-GITHUB` por tu usuario/organización real de GitHub en:
   - [geo-seo-suite/geo-seo-suite.php](geo-seo-suite/geo-seo-suite.php) (cabecera `Plugin URI`, `Update URI`, y la constante `GEO_SEO_UPDATE_REPO`)
3. Subir el proyecto:
   ```bash
   git remote add origin https://github.com/TU-USUARIO-GITHUB/geo-seo-suite.git
   git add -A
   git commit -m "Versión inicial 1.0.0"
   git push -u origin main
   ```
4. Confirmar que el workflow `.github/workflows/release.yml` está en el repo (ya viene incluido) — es el que arma el ZIP y lo adjunta automáticamente a cada Release cuando subes un tag `vX.Y.Z`.

A partir de aquí, cada actualización sigue los pasos 1-8 de abajo.

---

## 1. Decide el número de versión

Usa [versionado semántico](https://semver.org/lang/es/): `MAJOR.MINOR.PATCH`.

- **PATCH** (1.0.0 → 1.0.1): corrección de bugs, sin cambios de funcionalidad.
- **MINOR** (1.0.0 → 1.1.0): nueva funcionalidad compatible con lo anterior.
- **MAJOR** (1.0.0 → 2.0.0): cambios que rompen compatibilidad (ej. cambia estructura de ajustes guardados).

## 2. Actualiza la versión en 3 lugares (deben coincidir exactamente)

| Archivo | Qué cambiar |
|---|---|
| [geo-seo-suite/geo-seo-suite.php](geo-seo-suite/geo-seo-suite.php) | La línea `Version:` en la cabecera del plugin |
| [geo-seo-suite/geo-seo-suite.php](geo-seo-suite/geo-seo-suite.php) | La constante `define( 'GEO_SEO_VERSION', '...' );` |
| [geo-seo-suite/readme.txt](geo-seo-suite/readme.txt) | `Stable tag:` y una nueva entrada en `== Changelog ==` describiendo qué cambió |

Si no coinciden, WordPress puede no detectar la actualización correctamente.

## 3. Prueba localmente antes de publicar

En un sitio WordPress de prueba (local o staging) con `WP_DEBUG` activo en `wp-config.php`:

```php
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
```

- Activa el plugin (o recarga si ya estaba activo) y navega el sitio.
- Revisa `wp-content/debug.log` — no debe haber errores ni warnings nuevos.
- Verifica rápidamente: una entrada (meta tags + JSON-LD en el `<head>`/`<footer>`), `/llms.txt`, `/robots.txt`, la pantalla de Ajustes → GEO SEO.

## 4. Commit de los cambios

```bash
git add -A
git commit -m "Release vX.Y.Z"
```

## 5. Crea el tag y súbelo

```bash
git tag vX.Y.Z
git push origin main --tags
```

> El tag **debe** empezar con `v` (ej. `v1.0.1`) porque así lo espera el workflow de GitHub Actions.

## 6. Deja que GitHub Actions arme el Release

Al detectar el push del tag, `.github/workflows/release.yml` automáticamente:
- Empaqueta la carpeta `geo-seo-suite/` en un ZIP limpio (sin `.git`, `.github`, etc.).
- Crea un Release en GitHub con ese tag y adjunta el ZIP como asset.

Ve a la pestaña **Releases** del repo en GitHub y confirma que el Release
`vX.Y.Z` apareció con el archivo `geo-seo-suite.zip` adjunto.

Si prefieres hacerlo a mano (o el Action falla): comprime la carpeta
`geo-seo-suite/` (sin `.git`) en un ZIP y súbelo manualmente en
GitHub → Releases → "Draft a new release" → selecciona el tag → adjunta el ZIP → "Publish release".

## 7. Verifica la actualización en un sitio real

En un sitio WordPress donde el plugin ya esté instalado con una versión anterior:

1. Escritorio → Plugins (o Escritorio → Actualizaciones) → "Buscar actualizaciones" (o espera al chequeo automático de WordPress, cada 12h).
2. Confirma que aparece el aviso de nueva versión disponible.
3. Actualiza y confirma que el sitio sigue funcionando con normalidad (sin errores 500, sin pantalla en blanco).

## 8. Plan de rollback

Si algo sale mal después de actualizar:

1. Conserva siempre el ZIP de la versión anterior (los assets de cada Release quedan disponibles en GitHub indefinidamente, en la pestaña Releases).
2. En el sitio afectado: Plugins → Añadir nuevo → Subir plugin → sube el ZIP de la versión anterior → Instalar → "Reemplazar actual con la versión subida".
3. Corrige el problema en el código, sube una nueva versión siguiendo los pasos 1-7, y vuelve a intentar.

---

## Resumen rápido (una vez ya configurado el paso 0)

```bash
# 1. Editar versión en geo-seo-suite.php (x2) y readme.txt
# 2. Probar en local con WP_DEBUG activo
git add -A
git commit -m "Release vX.Y.Z"
git tag vX.Y.Z
git push origin main --tags
# 3. Confirmar en GitHub → Releases que el ZIP se adjuntó
# 4. Verificar en un sitio real que WordPress ofrece la actualización
```
