# WP-CMS

WordPress + WooCommerce con **dos temas propios de bloques (Full Site Editing)** que comparten
la misma arquitectura. Se alterna entre ellos desde Apariencia → Temas.

| Tema | Marca | Sector | Estado |
|---|---|---|---|
| [`rejamarca/`](./rejamarca) | **Rejamarca** | Repuestos para maquinaria pesada y montacargas | 🟢 Activo |
| [`vesti/`](./vesti) | **Vestí** | Tienda de ropa | ⚪ Inactivo |

- 📋 Plan, identidades y roadmap: [`PLAN.md`](./PLAN.md)
- 🚚 Migración a hosting: [`MIGRATION.md`](./MIGRATION.md)

## Arrancar

Requiere **Docker** en marcha.

```bash
make setup
```

| | |
|---|---|
| Sitio | http://localhost:8080 |
| Admin | http://localhost:8080/wp-admin/ → `admin` / `admin` |
| phpMyAdmin | http://localhost:8081 (tras `make tools`) |

> El sitio corre en tu máquina: ábrelo en tu navegador habitual.

## Trabajar en los temas

Ambas carpetas están montadas en vivo dentro del contenedor: edita y refresca el navegador.

```bash
make refresh   # ⚠️ tras AÑADIR o RENOMBRAR un patrón (WordPress los cachea)
make wp CMD="theme activate vesti"        # cambiar a Vestí
make wp CMD="theme activate rejamarca"   # cambiar a Rejamarca
make logs      # logs de WordPress
make down      # apagar (conserva datos)
```

## Qué incluye cada tema

- **`theme.json`** — paleta, tipografía fluida, espaciado y layout de la marca
- **Tipografías auto-alojadas** (SIL OFL, sin Google Fonts en runtime)
  - Rejamarca: Barlow + Inter + IBM Plex Mono
  - Vestí: Cormorant Garamond + Inter
- **9 plantillas** — portada, entrada, página, archivo, búsqueda, 404 y 2 personalizadas
- **6 patrones** — hero, ventajas, productos destacados, categorías, CTA, entradas
- **WooCommerce** — soporte declarado, galería de producto y CSS alineado a la marca
- **Redes sociales** (Rejamarca) — Instagram, TikTok, Telegram y WhatsApp en el pie
- **Botón flotante de WhatsApp** (Rejamarca) — se configura en **Ajustes → WhatsApp**
- **Idioma** — sitio y WooCommerce en español (`es_ES`)
- **Rejilla responsive** — 1 columna en móvil · 2 en tablet · 4 en escritorio
- **Accesibilidad** — skip link y foco visible (WCAG AA)
- **Seguridad y performance** — cabeceras, versión oculta, sin emojis

## Estructura

```
WP-CMS/
├── PLAN.md · README.md · MIGRATION.md
├── docker-compose.yml · Makefile · .env
├── rejamarca/    # tema industrial (activo)
└── vesti/         # tema de moda (conservado)
```

## Skills instalados

**WordPress:** `wordpress-pro`, `wp-playground`, `blueprint`, `wp-plugin-directory-guidelines`, `wordpress-elementor`
**Marketing/SEO:** `seo-audit`, `ai-seo`, `programmatic-seo`, `seo`, `copywriting`, `digital-marketing-pro-claude-plugin`

`npx skills check` · `npx skills update`
