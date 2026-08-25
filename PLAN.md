# WP-CMS — Plan del proyecto

Proyecto WordPress con **dos temas propios de bloques (FSE)** que comparten la misma
arquitectura y sistema de tokens. Se cambia de uno a otro desde **Apariencia → Temas**.

| Tema | Marca | Sector | Estado |
|---|---|---|---|
| `rejamarca/` | **Rejamarca** | Repuestos para maquinaria pesada y montacargas (B2B industrial) | 🟢 **Activo** |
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

### Rejamarca — industrial B2B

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

## 3. Catálogo actual (Rejamarca)

**66 productos publicados · 62 con foto real · 9 categorías · 48 imágenes de galería.**
SKU unificado `RJ-<AREA>-<NNNN>` (los 14 originales pasaron de `TP-` a `RJ-`).

| Categoría | Productos |
|---|---|
| Motor y transmisión | 24 |
| Eléctrico | 11 |
| Accesorios y cabina | 8 |
| Hidráulica | 5 |
| Tren de rodaje | 5 |
| Frenos | 4 |
| Montacargas | 3 |
| Sistema de gas (LPG) | 3 |
| Filtros y lubricantes | 3 |

**Sin foto (4):** zapata de cadena · rodillo inferior D6 · turbocompresor GT2256 ·
rueda de carga 180x100.

> ⚠️ **Precios, descripciones y stock son de demostración** — los inventé para poblar la
> tienda. Los **números de parte OEM y la compatibilidad solo existen en los 14 productos
> originales**; los 52 nuevos se crearon **sin OEM ni compatibilidad a propósito**: son datos
> reales que solo Rejamar C.A. puede aportar, y una referencia inventada haría que un cliente
> pidiera la pieza equivocada.

> Los 11 productos de ropa de Vestí quedaron en **borrador** (no eliminados). Para recuperarlos:
> `make wp CMD="post list --post_type=product --post_status=draft --format=ids"` y publicarlos.

---

## 4. Roadmap

### ✅ Completado
- **Fase 0** — Estructura y tema base (block theme completo)
- **Fase 2** — Entorno Docker persistente + `blueprint.json` para Playground
- **Fase 1** — Identidad Vestí + WooCommerce (11 productos, 3 categorías)
- **Fase 1b** — Tema Rejamarca: identidad industrial, catálogo de repuestos, navegación y página de cotización

### ✅ Fase 3a — Compatibilidad por marca y modelo
Plugin propio [`plugins/rejamarca-compatibilidad/`](./plugins/rejamarca-compatibilidad)
(ver su [README](./plugins/rejamarca-compatibilidad/README.md)).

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

- [x] **Buscador de la cabecera legible** — el `<form>` es el elemento flex de la fila y
      WordPress aplica `max-width:100%` al wrapper interno, así que al comprimirse recortaba
      el placeholder. Resuelto con `flex: 0 0 auto` sobre `.tp-search`.
- [x] **Redes sociales en el pie** — Instagram, TikTok, Telegram y WhatsApp con el bloque
      nativo «Iconos sociales». Se editan visualmente en Apariencia → Editor.
- [x] **Botón flotante de WhatsApp** — visible en todas las páginas, abajo a la derecha.
      Configurable en **Ajustes → WhatsApp** (número, mensaje inicial y activar/desactivar).
      En móvil se reduce a solo el icono.

### ✅ Rejilla de productos responsive + idioma

- [x] **Colapso responsive de la rejilla.** El bloque `woocommerce/product-new` sale con
      `has-4-columns` y mantenía 4 columnas hasta ~600 px, dejando tarjetas de 167 px en
      tablet. Ahora: **1 columna ≤600 px · 2 columnas 601–781 px · 4 columnas en escritorio.**
- [x] **Sitio en español (`es_ES`).** WooCommerce + WordPress traducidos: «Añadir al carrito»,
      «Oferta», «Resultados de búsqueda», etc.

> **Corrección de un diagnóstico previo.** En esta misma sesión anoté un supuesto
> «desbordamiento horizontal en móvil». **No existe.** Medido con Puppeteer sobre el
> Chrome real: `scrollWidth == clientWidth == 390 px`, con y sin el CSS nuevo. Lo que
> parecía contenido cortado era un artefacto de capturar con `--window-size=390x5200`:
> un viewport así de alto no se comporta como un móvil. El CSS sí aporta —pero por la
> mejora de columnas en tablet, no por arreglar ningún desbordamiento.

**Por qué `es_ES` y no `es_VE` ni `es_MX`:**

| Locale | Última revisión de WooCommerce | Cobertura observada |
|---|---|---|
| `es_VE` | 2024-02-02 (2 años) | descartado por desactualizado |
| `es_MX` | 2026-07-29 | deja en inglés el splash de tienda y los `aria-label` |
| **`es_ES`** | **2026-07-30** | **completa** |

Las cadenas que ve el cliente son idénticas entre `es_ES` y `es_MX` («Añadir al carrito»,
«Carrito», «Tienda»); la diferencia está solo en la cobertura. Para cambiar:
`make wp CMD="option update WPLANG es_MX"`.

### Modo «Próximamente» de WooCommerce — actualmente **desactivado**

WooCommerce trae `woocommerce_coming_soon = yes` por defecto en instalaciones nuevas: el
visitante anónimo ve un splash en `/tienda/`, categorías, fichas y carrito (la portada no,
porque no cuenta como página de tienda). **Se desactivó el 2026-07-31** para poder revisar
el catálogo. Para volver a ocultar la tienda antes de estar listos:

```bash
make wp CMD="option update woocommerce_coming_soon yes"
```

### ✅ Fotografía de producto (2026-07-31)

**10 de 14 productos con foto real**, importadas desde `Images/` (las de `Images/Productos/`
llevan la marca de agua de Rejamar C.A.). Varias con galería de 2-3 tomas.

Cada imagen se verificó **visualmente** antes de asignarla: en un catálogo de repuestos una
foto equivocada lleva a pedir la pieza incorrecta. Dos candidatas se descartaron por eso:
`turbina1.jpg` es un convertidor de par, no un turbocompresor; `Kit de Reparacion.jpg` son
bujes y resortes de suspensión, no sellos hidráulicos.

**Ampliación del catálogo (2026-07-31):** +52 productos creados a partir de las fotos
restantes, con 3 categorías nuevas (Frenos · Sistema de gas LPG · Accesorios y cabina).
La navegación pasó a **Catálogo (desplegable con las 9 categorías) · Compatibilidad · Cotizar**
para no ensanchar la cabecera.

**Sin foto (4)** — hacen falta o hay que sustituir el producto por otro que sí tengamos:
zapata de cadena · rodillo inferior D6 · turbocompresor GT2256 · rueda de carga 180x100.

Ajustes que trajo consigo:
- **Caja de producto 4:3** (no 1:1) + `object-fit: contain`, **sin recortar la pieza**.
  Medido sobre las 111 imágenes: **62 tienen proporción 1.56** (apaisadas). En caja cuadrada
  solo llenaban el **64 %** del alto y dejaban bandas blancas; en 4:3 llegan al **85 %**.
  Rango de llenado del catálogo: **85–100 %** (antes 35–100 %).
- WooCommerce escribe `object-fit:cover` **inline** en el `<img>`, así que hay que vencerlo
  con `!important` — es el caso donde está justificado.
- Margen interior uniforme (`padding: 4% 5%`) para dar aire a la pieza.
- Un único panorámico (batería, proporción 3.80) se recortó a 4:3: pasó de llenar 35 % a 100 %.
- **Logotipo a 240 px** en escritorio (antes 175), acotado a 165 px por debajo de 782 px
  para que la navegación no baje a una segunda fila.

### ✅ Reencuadre de las fotos con marco (2026-07-31)

Las de `Images/Productos/` traían el marco de Rejamarca (barras naranja/azul + marca de agua)
y **una copia difuminada del mismo repuesto como fondo**. Ningún umbral ni recorte de márgenes
las separa: su «contenido» medía 100 % × 100 %. Se resolvió con **segmentación real**
(`rembg` / U²-Net, en un entorno Python aislado, solo local).

Proceso: detectar la franja azul del marco → `rembg` → recortar al sujeto → lienzo 4:3 blanco
con 6 % de aire → sustituir el archivo y regenerar miniaturas.

- **63 fotos reencuadradas**; las 47 sin marco no se tocaron.
- **Respaldo previo** de `uploads` en `_export/uploads-backup.tgz` antes de sobrescribir nada.
- Llenado de la caja: de 85–100 % a **100 % en todas** (las fotos quedaron ya en 4:3).

**2 segmentaciones fallidas, detectadas y revertidas:**

| Foto | Qué pasó | Solución |
|---|---|---|
| Aspa de ventilador | El modelo tomó las aspas oscuras por fondo y dejó solo el buje | Se restauró el archivo y se promovió la otra toma (limpia) a imagen destacada |
| Juego de empacaduras (2.ª toma) | Quedó reducido a una mancha | Restaurado desde el respaldo |

Se revisaron **las 65 imágenes una a una** en hojas de contactos, más una métrica automática
(proporción de píxeles con contenido antes/después) como red de seguridad. Las piezas delgadas
—cables, distribuidor— bajan mucho en esa métrica sin estar mal: **la revisión visual manda**.
- Miniaturas `uncropped`: recortar a 1:1 en el archivo cortaría la pieza.
- Rejilla de `/tienda/` responsive (usa `.wc-block-product-template`, distinto del bloque
  de la portada): **1 columna ≤600 px · 2 columnas 601–781 px · 3 en escritorio**.
- «Category:» → «Categoría:». No era una cadena traducible: WooCommerce la pasa como
  prefijo fijo de un bloque `core/post-terms` en su plantilla. Resuelto con un filtro
  `render_block` en `inc/setup.php`, sin apropiarnos de la plantilla de WooCommerce.

### 🔜 Fase 3b — Contenido real
- [ ] **Sustituir precios, descripciones y stock de demostración por los reales**
- [ ] **Cargar OEM y compatibilidad de los 52 productos nuevos** (hoy solo los 14 originales)
- [ ] Fotos para los 4 repuestos que faltan
- [ ] Favicon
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
make wp CMD="theme activate rejamarca"   # → Rejamarca (industrial)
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
