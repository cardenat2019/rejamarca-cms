# TitanParts — Compatibilidad

Plugin que gestiona la **compatibilidad de repuestos por marca y modelo**.

> Vive en un **plugin**, no en el tema, porque es dato de negocio: al cambiar de tema
> la taxonomía seguiría registrada y los datos visibles. Separación estándar de
> WordPress — datos en plugin, apariencia en tema.

## Modelo de datos

Taxonomía jerárquica `tp_compat` sobre el post type `product`:

```
Caterpillar (padre = marca)
├── 320       (hijo = modelo)  ← se asigna a los productos
├── 336
└── D6
Komatsu
├── PC200
└── PC300
```

**A los productos se les asigna siempre el término hijo (modelo).** Esto mantiene unido
el par marca+modelo. Si se guardaran marca y modelo como dos taxonomías independientes,
un repuesto compatible con «CAT 320» y «Komatsu PC200» parecería servir también para un
inexistente «CAT PC200».

URLs generadas (jerárquicas, buenas para SEO):

```
/compatibilidad/caterpillar/            → todos los repuestos de la marca
/compatibilidad/caterpillar/cat-320/    → repuestos para ese modelo concreto
```

## Qué aporta

| Elemento | Dónde |
|---|---|
| Tabla «Compatibilidad» agrupada por marca | Ficha de producto (pestaña de WooCommerce + respaldo tras el resumen) |
| Buscador marca → modelo | Shortcode `[tp_buscador_compatibilidad]` · patrón `titanparts/compat-finder` |
| Tabla suelta | Shortcode `[tp_compatibilidad id="123"]` |
| Archivos por marca y modelo | Automáticos vía taxonomía |
| Admin | Productos → Compatibilidad (+ columna en el listado, Quick Edit y REST) |

## Buscador sin JavaScript

El formulario envía por GET la query var nativa de la taxonomía:

```
/?tp_compat=komatsu-pc200   →  301  →  /compatibilidad/komatsu/komatsu-pc200/
```

Funciona sin JS. El script `assets/compat.js` solo **mejora** la experiencia: filtra los
modelos según la marca elegida.

## Añadir marcas y modelos

Desde el admin (Productos → Compatibilidad) o por WP-CLI:

```bash
# Marca
make wp CMD="term create tp_compat 'Linde' --slug=linde"

# Modelo (hijo de la marca)
PID=$(make wp CMD="term list tp_compat --slug=linde --field=term_id")
make wp CMD="term create tp_compat 'H30D' --slug=linde-h30d --parent=$PID"

# Asignar a un producto (usa slugs de MODELO, no de marca)
make wp CMD="post term set 123 tp_compat linde-h30d cat-320"
```

---

## Referencias OEM buscables

Cada producto puede llevar una lista de **números de parte originales** a los que sustituye.
Se guardan como meta del producto (no taxonomía: serían cientos de valores casi únicos sin
archivos útiles).

| Meta | Contenido |
|---|---|
| `_tp_oem` | Texto libre, una referencia por línea — es lo que se muestra |
| `_tp_oem_index` | Versión normalizada delimitada por `\|` — es lo que se busca |

**Normalización:** mayúsculas y solo alfanuméricos. Por eso `1r-0750`, `1R 0750` y `1R0750`
encuentran el mismo repuesto. El índice se regenera solo al guardar la meta (también por
REST o WP-CLI).

### Dónde se usa

| Elemento | Dónde |
|---|---|
| Campo de edición | Producto → Datos del producto → **Inventario** → «Referencias OEM» |
| Listado en la ficha | Pestaña «Compatibilidad», bajo la tabla |
| Shortcode | `[tp_oem id="123"]` |
| Búsqueda | Buscador de la cabecera, campo del buscador de compatibilidad, o `/?s=<referencia>` |

### Cómo funciona la búsqueda

Se amplía la consulta principal de búsqueda con tres filtros (`posts_join`, `posts_search`,
`posts_distinct`) para mirar también el índice OEM y el SKU, además de título y contenido.

**Nota de implementación:** en `search_where()` no se usa `$wpdb->prepare()`. Convierte los `%`
del patrón `LIKE` en su *placeholder escape* interno y ese marcador no se deshace bien al
inyectarlo desde el filtro, con lo que la comparación nunca coincidía. El término ya viene
normalizado a `[A-Z0-9]` por `normalize_ref()`, así que no hay vector de inyección; aun así se
pasa por `esc_sql()`.

**Comportamiento esperado:** si la referencia identifica un solo repuesto, WordPress redirige
(302) directamente a su ficha — el comportamiento ideal para quien llega con el número en la
mano. Con varios resultados muestra el listado.

### Cargar referencias por WP-CLI

```bash
make wp CMD="post meta update 31 _tp_oem '1R-0750
705-11-33210
20/925338'"
```

El índice normalizado se reconstruye automáticamente.

## Extensiones previstas

- Rangos de año y número de serie por combinación producto+modelo
- Importación masiva desde CSV
- Filtro de compatibilidad en el catálogo (bloque de WooCommerce)
