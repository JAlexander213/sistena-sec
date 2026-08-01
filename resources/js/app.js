import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Daltonismo mode: toggle and persist in localStorage
(function () {
	const STORAGE_KEY = 'daltonismoMode';
	const btn = () => document.getElementById('daltonismo-toggle');
	const icon = () => document.getElementById('daltonismo-icon');

	function isEnabled() {
		return localStorage.getItem(STORAGE_KEY) === '1';
	}

	function apply(enabled) {
		const root = document.documentElement || document.body;
		if (enabled) {
			root.classList.add('daltonismo');
			const b = btn(); if (b) { b.setAttribute('aria-pressed', 'true'); b.title = 'Desactivar modo daltonismo'; }
		} else {
			root.classList.remove('daltonismo');
			const b = btn(); if (b) { b.setAttribute('aria-pressed', 'false'); b.title = 'Activar modo daltonismo'; }
		}
		// update icon color (optional)
		const ic = icon(); if (ic) { ic.style.color = enabled ? '#fde047' : ''; }
	}

	function toggle() {
		const next = !isEnabled();
		localStorage.setItem(STORAGE_KEY, next ? '1' : '0');
		apply(next);
	}

	document.addEventListener('DOMContentLoaded', function () {
		// attach handler
		const b = btn();
		if (b) {
			b.addEventListener('click', function (e) {
				e.preventDefault();
				toggle();
			});
			// make button visible on small+ screens, but keep in DOM for accessibility
			b.classList.remove('hidden');
		}

		// apply saved preference
		apply(isEnabled());
	});
})();
