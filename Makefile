# WP-CMS — entorno WordPress en Docker.
# Uso rápido:  make setup   (levanta + instala + contenido demo)
#              make up / make down / make logs / make ps
#              make wp CMD="theme list"
#              make export   (backup para migrar a hosting)

include .env
export

DC = docker compose

.PHONY: help setup up down stop restart destroy install demo tools logs ps wp shell export clean-export refresh wait

help: ## Muestra esta ayuda
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN{FS=":.*?## "}{printf "  \033[36m%-14s\033[0m %s\n", $$1, $$2}'

setup: up wait install demo ## Todo en uno: levanta, instala WP y carga contenido de ejemplo
	@echo ""
	@echo "✅ Listo → $(SITE_URL)"
	@echo "   Admin  → $(SITE_URL)/wp-admin/  ($(WP_ADMIN_USER) / $(WP_ADMIN_PASSWORD))"

up: ## Levanta db + wordpress
	$(DC) up -d db wordpress

wait: ## Espera a que WordPress responda
	@echo "Esperando a WordPress en $(SITE_URL) ..."
	@for i in $$(seq 1 40); do \
		code=$$(curl -s -o /dev/null -w "%{http_code}" --max-time 3 $(SITE_URL) 2>/dev/null); \
		if [ "$$code" != "000" ]; then echo "  WordPress responde ($$code)"; break; fi; \
		sleep 2; \
	done

install: ## Instala WordPress y activa el tema vesti
	$(DC) run --rm wpcli core install --url="$(SITE_URL)" --title="$(WP_TITLE)" \
		--admin_user="$(WP_ADMIN_USER)" --admin_password="$(WP_ADMIN_PASSWORD)" \
		--admin_email="$(WP_ADMIN_EMAIL)" --skip-email
	$(DC) run --rm wpcli theme activate vesti
	$(DC) run --rm wpcli rewrite structure '/%postname%/' --hard
	$(DC) run --rm wpcli option update blogdescription "Tema propio de bloques"

demo: ## Crea entradas, categorías y páginas de ejemplo
	-$(DC) run --rm wpcli term create category Noticias --slug=noticias
	-$(DC) run --rm wpcli term create category Guias --slug=guias
	-$(DC) run --rm wpcli post create --post_type=post --post_status=publish --post_category=noticias --post_title="Bienvenido a WP-CMS" --post_content="<!-- wp:paragraph --><p>Primera entrada de ejemplo para probar single.html.</p><!-- /wp:paragraph -->"
	-$(DC) run --rm wpcli post create --post_type=post --post_status=publish --post_category=guias --post_title="Como personalizar el tema" --post_content="<!-- wp:paragraph --><p>Edita colores y tipografia en theme.json o en el Editor del sitio.</p><!-- /wp:paragraph -->"
	-$(DC) run --rm wpcli post create --post_type=post --post_status=publish --post_category=guias --post_title="Rendimiento y SEO" --post_content="<!-- wp:paragraph --><p>El tema trae ajustes de performance y hardening.</p><!-- /wp:paragraph -->"
	-$(DC) run --rm wpcli post create --post_type=post --post_status=publish --post_category=noticias --post_title="Bloques y patrones" --post_content="<!-- wp:paragraph --><p>Entrada para llenar la rejilla de destacados.</p><!-- /wp:paragraph -->"
	-$(DC) run --rm wpcli post create --post_type=page --post_status=publish --post_title="Acerca de" --post_content="<!-- wp:paragraph --><p>Pagina de ejemplo (page.html).</p><!-- /wp:paragraph -->"
	-$(DC) run --rm wpcli post create --post_type=page --post_status=publish --post_title="Contacto" --post_content="<!-- wp:paragraph --><p>Pagina de contacto de ejemplo.</p><!-- /wp:paragraph -->"

tools: ## Levanta phpMyAdmin en $(PMA_PORT)
	$(DC) --profile tools up -d phpmyadmin
	@echo "phpMyAdmin → http://localhost:$(PMA_PORT)"

refresh: ## Limpia caché de patrones/temas (IMPRESCINDIBLE tras añadir o renombrar un patrón)
	@$(DC) run --rm wpcli eval 'wp_clean_themes_cache(); $$t = wp_get_theme(); if (method_exists($$t,"delete_pattern_cache")) $$t->delete_pattern_cache();' >/dev/null 2>&1
	@$(DC) run --rm wpcli cache flush >/dev/null 2>&1
	@echo "✅ Caché de patrones y temas limpiada. Refresca el navegador."

logs: ## Sigue los logs de WordPress
	$(DC) logs -f wordpress

ps: ## Estado de los contenedores
	$(DC) ps

wp: ## Ejecuta WP-CLI:  make wp CMD="plugin list"
	$(DC) run --rm wpcli $(CMD)

shell: ## Abre una shell en el contenedor de WordPress
	$(DC) exec wordpress bash

stop: ## Detiene los contenedores (conserva datos)
	$(DC) stop

restart: ## Reinicia los contenedores
	$(DC) restart

down: ## Baja los contenedores (conserva volúmenes/datos)
	$(DC) down

destroy: ## Borra contenedores Y datos (¡irreversible!)
	$(DC) down -v

export: ## Exporta DB + uploads a ./_export (para migrar a hosting)
	@mkdir -p _export
	$(DC) run --rm wpcli db export /export/database.sql
	$(DC) run --rm --entrypoint sh wpcli -c "cd /var/www/html/wp-content && tar -czf /export/uploads.tgz uploads 2>/dev/null || echo 'sin uploads todavia'"
	@echo "✅ Export en ./_export (database.sql + uploads.tgz). El tema ya está en ./vesti"

clean-export: ## Borra ./_export
	rm -rf _export
