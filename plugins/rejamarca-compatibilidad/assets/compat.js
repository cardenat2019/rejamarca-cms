/**
 * Buscador de compatibilidad — mejora progresiva.
 * Sin este script el formulario sigue funcionando: envía ?tp_compat=<modelo>.
 */
(function () {
	'use strict';

	function init(form) {
		var brand = form.querySelector('#tp-finder-brand');
		var model = form.querySelector('#tp-finder-model');

		if (!brand || !model) {
			return;
		}

		// Guardamos todas las opciones de modelo para poder restaurarlas.
		var all = Array.prototype.slice.call(model.querySelectorAll('option[data-brand]'));

		function filter() {
			var selected = brand.value;
			var visible = 0;

			all.forEach(function (option) {
				var match = !selected || option.getAttribute('data-brand') === selected;
				option.hidden = !match;
				option.disabled = !match;
				if (match) {
					visible++;
				}
			});

			// Si el modelo elegido ya no pertenece a la marca, lo limpiamos.
			var current = model.selectedOptions[0];
			if (current && current.disabled) {
				model.value = '';
			}

			model.setAttribute(
				'aria-label',
				visible + ' modelos disponibles'
			);
		}

		brand.addEventListener('change', filter);
		filter();
	}

	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('.tp-finder').forEach(init);
	});
})();
