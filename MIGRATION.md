# Migrar el sitio local → hosting

Tu sitio local (Docker) tiene 3 piezas: **archivos del tema** (`./vesti`, ya en el repo),
**uploads/medios** y **base de datos**. Migrar = llevar esas 3 al hosting y **cambiar la URL**
`http://localhost:8080` por tu dominio real.

Elige un método según el tipo de hosting.

---

## Método A — Manual con WP-CLI (recomendado, control total)

Sirve para VPS, hosting con SSH, o cPanel con acceso a base de datos.

### 1. Exporta desde local
```bash
make export
# Genera ./_export/database.sql y ./_export/uploads.tgz
# El tema ya está en ./vesti
```

### 2. Sube los archivos al hosting
- Sube la carpeta `vesti/` a `wp-content/themes/vesti` (FTP/SFTP, rsync o Git).
- Sube y descomprime `uploads.tgz` en `wp-content/` (crea `wp-content/uploads`).

```bash
# Ejemplo con scp/rsync a un VPS:
rsync -az ./vesti/ usuario@tu-servidor:/ruta/wp-content/themes/vesti/
scp ./_export/uploads.tgz usuario@tu-servidor:/ruta/wp-content/
ssh usuario@tu-servidor "cd /ruta/wp-content && tar -xzf uploads.tgz && rm uploads.tgz"
```

### 3. Importa la base de datos
```bash
# En el hosting (SSH):
wp db import database.sql
# o con phpMyAdmin del hosting: Importar > database.sql
```

### 4. Cambia las URLs (¡el paso clave!)
```bash
# En el hosting, reemplaza el dominio local por el real:
wp search-replace 'http://localhost:8080' 'https://tudominio.com' --all-tables --precise
wp cache flush
wp rewrite flush --hard
```

### 5. Activa el tema y revisa
```bash
wp theme activate vesti
```
Entra al admin del hosting y verifica Apariencia → Editor.

> ⚠️ Nunca hagas un simple find/replace del dominio en el `.sql` con un editor de texto:
> WordPress guarda datos serializados y romperías la longitud de cadenas.
> `wp search-replace` lo hace de forma segura.

---

## Método B — Plugin todo-en-uno (más fácil, sin SSH)

Ideal para hosting compartido sin línea de comandos.

1. En local instala un plugin de migración:
   ```bash
   make wp CMD="plugin install all-in-one-wp-migration --activate"
   ```
2. Admin local → **All-in-One WP Migration → Export → Export to File**. Descarga el `.wpress`.
3. En el hosting instala WordPress limpio + el mismo plugin.
4. **Import** el archivo `.wpress`. El plugin migra archivos + DB + ajusta URLs automáticamente.

> Alternativas equivalentes: **Duplicator**, **Migrate Guru**, o el migrador del propio host.
> Límite de tamaño en la versión gratis (~512 MB); para sitios grandes usa el Método A.

---

## Método C — Hosting gestionado / con Git

Muchos hosts modernos (Kinsta, WP Engine, Cloudways, SpinupWP, Pantheon) permiten:

- **Push del tema por Git** (solo `vesti/` es tu código real; el resto lo gestiona el host).
- **Staging → Production** con un clic.
- Importar la DB desde su panel.

Flujo típico:
1. Sube el repo (con `vesti/`) a GitHub.
2. Conecta el repo en el panel del host apuntando el tema a `vesti/`.
3. Importa `database.sql` desde el panel y corre el search-replace de URLs.

---

## Checklist post-migración

- [ ] El dominio carga la portada con el tema `vesti` activo.
- [ ] `wp search-replace` aplicado (no queda ningún `localhost:8080`).
- [ ] Enlaces permanentes funcionando (Ajustes → Enlaces permanentes → Guardar).
- [ ] HTTPS/SSL activo y forzado.
- [ ] Imágenes/uploads visibles.
- [ ] Email saliente configurado (SMTP) si el sitio envía correos.
- [ ] Caché/CDN del host purgada.
- [ ] Copia de seguridad programada en el hosting.

## Recordatorio de seguridad para producción

El `.env` local usa credenciales de juguete. **En el hosting usa contraseñas fuertes y únicas**,
otro usuario admin (no `admin`), y desactiva `WP_DEBUG`.
