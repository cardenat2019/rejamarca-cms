# WP-CMS — Plan del proyecto

Proyecto WordPress con **dos temas propios de bloques (FSE)** que comparten la misma
arquitectura y sistema de tokens. Se cambia de uno a otro desde **Apariencia → Temas**.

| Tema | Marca | Sector | Estado |
|---|---|---|---|
| `titanparts/` | **TitanParts** | Repuestos para maquinaria pesada y montacargas (B2B industrial) | 🟢 **Activo** |
| `vesti/` | **Vestí** | Tienda de ropa (boutique atemporal) | ⚪ Inactivo (conservado) |

---

## 1. Arquitectura compartida

Ambos temas son idénticos en estructura; solo cambian **tokens de diseño, textos y catálogo**.

```
<tema>/
├── style.css · theme.json · functions.php · readme.txt
├── inc/          setup (+WooCommerce), performance, security
├── templates/    index, front-page, single, page, archive, search, 404 + 2 personalizadas
├── parts/        header, footer
├── patterns/     hero · value-props · featured-products · collections-grid · cta · featured-posts
└── assets/       css, js, fonts (auto-alojadas, SIL OFL)
```

**Portada (mismo esqueleto en ambos):** hero → ventajas → productos destacados → categorías → CTA.

| Decisión | Elección |
|---|---|
| Tipo de tema | Block Theme (FSE), `theme.json` como fuente única de diseño |
| E-commerce | WooCommerce 10.9 |
| Entorno local | Docker (WordPress + MariaDB + WP-CLI + phpMyAdmin) |
| PHP | 8.3 · Estándares WPCS |

---

## 2. Identidades

### TitanParts — industrial B2B

| Token | Hex | Uso |
|---|---|---|
| `primary` | `#1C1F24` | Grafito — texto, hero, pie |
| `secondary` | `#3A424C` | Acero |
| `accent` | `#E2600A` | **Naranja seguridad** — CTAs, enlaces |
| `warning` | `#F0A500` | Ámbar — etiquetas de oferta |
| `success` | `#1B7F4B` | Verde — estado de stock |
| `base` / `base-alt` | `#FFFFFF` / `#F4F5F7` | Fondos |
| `border` / `muted` | `#CBD0D6` / `#6A727C` | Bordes y texto secundario |

**Tipografía:** Barlow 600/700 (títulos, mayúsculas) · Inter 400/500/600 (texto) · **IBM Plex Mono** 400/500 (SKU, precios tabulares, especificaciones, marcas).

### Vestí — boutique atemporal

Tinta `#14100E` · Blanco hueso `#FAF7F2` · **Terracota `#B4552D`** · Arena, marfil, piedra.
Cormorant Garamond (títulos serif) + Inter (texto).

---

## 3. Catálogo actual (TitanParts)

**6 categorías:** Montacargas · Hidráulica · Motor y transmisión · Filtros y lubricantes · Tren de rodaje · Eléctrico

**14 productos** con SKU tipo `TP-XX-0000`, stock gestionado y 4 en oferta.

> Los 11 productos de ropa de Vestí quedaron en **borrador** (no eliminados). Para recuperarlos:
> `make wp CMD="post list --post_type=product --post_status=draft --format=ids"` y publicarlos.

---

## 4. Roadmap

### ✅ Completado
- **Fase 0** — Estructura y tema base (block theme completo)
- **Fase 2** — Entorno Docker persistente + `blueprint.json` para Playground
- **Fase 1** — Identidad Vestí + WooCommerce (11 productos, 3 categorías)
- **Fase 1b** — Tema TitanParts: identidad industrial, catálogo de repuestos, navegación y página de cotización

### ✅ Fase 3a — Compatibilidad por marca y modelo
Plugin propio [`plugins/titanparts-compatibilidad/`](./plugins/titanparts-compatibilidad)
(ver su [README](./plugins/titanparts-compatibilidad/README.md)).

- [x] Taxonomía jerárquica `tp_compat` — **Marca > Modelo**, en plugin (no en el tema) para que
      los datos sobrevivan a un cambio de tema
- [x] 7 marcas · 18 modelos · los **14 productos** con compatibilidad asignada
- [x] Tabla «Compatibilidad» agrupada por marca en la ficha de producto
- [x] Buscador marca → modelo en la portada, **funcional sin JavaScript**
- [x] Archivos SEO por marca y modelo (`/compatibilidad/komatsu/komatsu-pc200/`)
- [x] **Referencias OEM buscables** — 14 productos con sus números de parte originales,
      búsqueda tolerante al formato (`1r-0750` = `1R 0750` = `1R0750`), también por SKU propio.
      Campo en Producto → Inventario. Si la referencia identifica un único repuesto,
      WordPress lleva directo a su ficha.

### 🔜 Fase 3b — Contenido real
- [ ] Logo y favicon
- [ ] Fotografía de producto (hoy los productos no tienen imagen)
- [ ] Rangos de año y número de serie en la compatibilidad
- [ ] Plantilla de resultados de búsqueda con formato de producto (imagen + precio),
      hoy usa el formato genérico de entrada
- [ ] Importación masiva de compatibilidad desde CSV
- [ ] Fichas técnicas descargables (PDF) y atributos de producto
- [ ] Página "Quiénes somos" y condiciones para distribuidores

### 🔜 Fase 4 — SEO técnico + performance
- [ ] Auditoría con `seo-audit`
- [ ] Datos estructurados: Product, Organization, BreadcrumbList
- [ ] Core Web Vitals · `ai-seo` (`llms.txt`)

### 🔜 Fase 5 — Marketing y lanzamiento
- [ ] Copy de conversión (`copywriting`) · precios por volumen / cuenta B2B
- [ ] Pasarela de pago, envíos e impuestos reales
- [ ] Analítica y consentimiento de cookies · accesibilidad WCAG AA
- [ ] Migración a hosting → [`MIGRATION.md`](./MIGRATION.md)

---

## 5. Comandos

```bash
make setup      # primera vez: levanta + instala + demo
make up/down    # arranca / apaga (conserva datos)
make refresh    # limpia caché de patrones — TRAS AÑADIR O RENOMBRAR UN PATRÓN
make wp CMD="theme list"     # cualquier comando WP-CLI
make tools      # phpMyAdmin en :8081
make export     # backup DB + uploads para migrar
```

### ⚠️ Dos trampas de los temas de bloques (FSE)

**1. Caché de patrones.** WordPress cachea los patrones del tema. Al **añadir, renombrar o cambiar
el título** de un archivo en `patterns/`, el cambio no aparece hasta ejecutar `make refresh`.
Editar el *contenido* de un patrón existente sí se ve al instante.

**2. Los shortcodes NO se ejecutan en plantillas FSE.** Un `<!-- wp:shortcode -->[algo]<!-- /wp:shortcode -->`
dentro de una plantilla o patrón sale vacío, porque el filtro `the_content` no se aplica al markup
de plantilla. Soluciones:

- Bloque nativo equivalente — p. ej. `woocommerce/product-new` en lugar de `[products]`
- Llamar la función PHP en el patrón y volcar el HTML en un bloque `core/html`
  (así funciona `patterns/compat-finder.php`)

En el *contenido de una entrada o página* los shortcodes sí funcionan con normalidad.

### Cambiar de tema

```bash
make wp CMD="theme activate vesti"        # → Vestí (moda)
make wp CMD="theme activate titanparts"   # → TitanParts (industrial)
```

Recuerda que el **catálogo vive en la base de datos**, no en el tema: al cambiar de tema los
productos siguen siendo los mismos (hoy, repuestos).

---

## 6. Accesos locales

| | |
|---|---|
| Sitio | http://localhost:8080 |
| Admin | http://localhost:8080/wp-admin/ (`admin` / `admin`) |
| phpMyAdmin | http://localhost:8081 (tras `make tools`) |
