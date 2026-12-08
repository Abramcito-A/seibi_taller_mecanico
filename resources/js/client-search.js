import { requestJson } from './http';

/**
 * Combobox accesible para buscar al cliente en la recepción (ordenes/create.blade.php).
 *
 * El contenedor #cliente-combobox entrega:
 * - data-search-url: endpoint JSON de búsqueda de clientes.
 * - data-reset-url: recepción sin cliente seleccionado (botón «Limpiar»).
 */
export function initClientSearch() {
	const combobox = document.getElementById('cliente-combobox');
	const input = document.getElementById('cliente_busqueda');
	const results = document.getElementById('cliente_resultados');
	const status = document.getElementById('cliente_estado');
	const clearButton = document.getElementById('limpiar_cliente');
	const searchUrl = combobox?.dataset.searchUrl;

	if (!combobox || !input || !results || !status || !searchUrl) {
		return;
	}

	let timer;
	let highlighted = -1;
	let matches = [];

	const closeResults = () => {
		results.classList.add('hidden');
		input.setAttribute('aria-expanded', 'false');
		highlighted = -1;
	};

	const selectClient = (cliente) => {
		closeResults();
		const url = new URL(window.location.href);
		url.searchParams.set('cliente', cliente.id);
		window.location.assign(url.toString());
	};

	const renderResults = (items) => {
		matches = items;
		results.replaceChildren();
		highlighted = -1;

		if (items.length === 0) {
			status.textContent = input.value.trim() ? 'Sin resultados.' : '';
			closeResults();
			return;
		}

		items.forEach((cliente, index) => {
			const item = document.createElement('li');
			item.id = `cliente-opcion-${index}`;
			item.setAttribute('role', 'option');
			item.className = 'cursor-pointer px-3 py-2.5 text-sm hover:bg-seibi-workspace';
			const name = document.createElement('span');
			name.className = 'block font-semibold text-seibi-ink';
			name.textContent = cliente.nombre_completo;
			const contact = document.createElement('span');
			contact.className = 'mt-0.5 block text-xs text-slate-500';
			contact.textContent = [cliente.telefono, cliente.correo].filter(Boolean).join(' · ');
			item.append(name, contact);
			item.addEventListener('mousedown', (event) => {
				event.preventDefault();
				selectClient(cliente);
			});
			results.appendChild(item);
		});

		status.textContent = `${items.length} resultado${items.length === 1 ? '' : 's'} encontrado${items.length === 1 ? '' : 's'}.`;
		results.classList.remove('hidden');
		input.setAttribute('aria-expanded', 'true');
	};

	const searchClients = async () => {
		const term = input.value.trim();
		if (term.length < 1) {
			matches = [];
			closeResults();
			status.textContent = '';
			return;
		}

		status.textContent = 'Cargando...';
		try {
			const payload = await requestJson(`${searchUrl}?q=${encodeURIComponent(term)}`, {
				errorMessage: 'Error al consultar clientes.',
			});
			renderResults(payload.data || []);
		} catch (error) {
			closeResults();
			status.textContent = error.message || 'Error al consultar clientes.';
		}
	};

	input.addEventListener('input', () => {
		clearTimeout(timer);
		timer = setTimeout(searchClients, 250);
	});

	input.addEventListener('keydown', (event) => {
		const visibleOptions = Array.from(results.children);
		if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
			if (visibleOptions.length === 0) {
				return;
			}
			event.preventDefault();
			const direction = event.key === 'ArrowDown' ? 1 : -1;
			highlighted = (highlighted + direction + visibleOptions.length) % visibleOptions.length;
			visibleOptions.forEach((option, index) => option.classList.toggle('bg-seibi-workspace', index === highlighted));
			input.setAttribute('aria-activedescendant', visibleOptions[highlighted].id);
		} else if (event.key === 'Enter' && highlighted >= 0) {
			event.preventDefault();
			selectClient(matches[highlighted]);
		} else if (event.key === 'Escape') {
			closeResults();
		}
	});

	clearButton?.addEventListener('click', () => {
		if (combobox.dataset.resetUrl) {
			window.location.assign(combobox.dataset.resetUrl);
		}
	});

	document.addEventListener('click', (event) => {
		if (!combobox.contains(event.target)) {
			closeResults();
		}
	});
}
