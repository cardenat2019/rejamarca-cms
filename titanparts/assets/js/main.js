/**
 * TitanParts — JS del front (progresivo, sin dependencias).
 */
(function () {
	'use strict';

	// Inyecta un skip-link al inicio del <body> para accesibilidad.
	document.addEventListener('DOMContentLoaded', function () {
		if (document.querySelector('.skip-link')) {
			return;
		}
		var main = document.querySelector('main');
		if (!main) {
			return;
		}
		if (!main.id) {
			main.id = 'contenido';
		}
		var link = document.createElement('a');
		link.className = 'skip-link';
		link.href = '#' + main.id;
		link.textContent = 'Saltar al contenido';
		document.body.insertBefore(link, document.body.firstChild);
	});
})();
