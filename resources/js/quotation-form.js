import { requestJson } from './http';

/**
 * Formulario de cotización: conceptos dinámicos, cálculo de totales y buscador de refacciones.
 *
 * La vista (cotizaciones/_form.blade.php) entrega la configuración en atributos data- del formulario:
 * - data-search-url: búsqueda de ofertas para el vehículo de la orden.
 * - data-details-url: detalles técnicos de una oferta (opcional).
 * - data-offer-add-url: agrega una oferta al borrador (solo al editar una cotización existente).
 * - data-field-labels: etiquetas por tipo de concepto, las mismas reglas que aplica el servidor.
 */

const money = (value) => new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN' }).format(value || 0);

// Mismo cálculo que el servidor: centésimas enteras y redondeo half-up al centavo.
const hundredths = (value) => {
	const [whole, fraction = ''] = String(value || '0').trim().split('.');
	return (Number.parseInt(whole, 10) || 0) * 100 + (Number.parseInt((fraction + '00').slice(0, 2), 10) || 0);
};

const lineCents = (quantity, price) => {
	const product = hundredths(quantity) * hundredths(price);
	return Math.floor(product / 100) + ((product % 100) >= 50 ? 1 : 0);
};

const formatTotal = (cents) => money(cents / 100).replace('MX$', '$').replace('MXN', '') + ' MXN';

const badge = (text, tone) => {
	const element = document.createElement('p');
	const tones = {
		success: 'border-emerald-200 bg-emerald-50 text-emerald-800',
		warning: 'border-amber-200 bg-amber-50 text-amber-800',
		neutral: 'border-slate-200 bg-slate-50 text-slate-600',
	};
	element.className = `mt-2 rounded-md border px-2 py-1 text-xs ${tones[tone] || tones.neutral}`;
	element.textContent = text;
	return element;
};

const parseFieldLabels = (form) => {
	try {
		return JSON.parse(form.dataset.fieldLabels || '{}');
	} catch {
		return {};
	}
};

export function initQuotationForm() {
	const form = document.querySelector('[data-cotizacion-form]');
	if (!form) {
		return;
	}

	const list = form.querySelector('[data-detail-list]');
	const template = document.querySelector('[data-detail-template]');
	const searchUrl = form.dataset.searchUrl || null;
	const detailsUrl = form.dataset.detailsUrl || null;
	const offerAddUrl = form.dataset.offerAddUrl || null;
	const fieldLabels = parseFieldLabels(form);
	let nextIndex = list.querySelectorAll('[data-detail-row]').length;

	const adjustQuantityInput = (row) => {
		const type = row.querySelector('[data-detail-type]');
		const quantity = row.querySelector('[data-quantity-input]');
		const label = row.querySelector('[data-quantity-label]');
		if (!type || !quantity || !label) {
			return;
		}
		const kind = type.value;
		const labels = fieldLabels[kind] || fieldLabels.otro || {};

		row.querySelector('[data-description-label]').textContent = labels.descripcion;
		row.querySelector('[data-description-input]').placeholder = labels.placeholder;
		row.querySelector('[data-price-label]').textContent = labels.precio;

		// Marca, número de parte y datos de compra: solo piezas. Los campos ocultos no se envían.
		row.querySelectorAll('[data-piece-only]').forEach((section) => {
			section.classList.toggle('hidden', kind !== 'pieza');
			section.querySelectorAll('input').forEach((input) => { input.disabled = kind !== 'pieza'; });
		});
		row.querySelectorAll('[data-service-only]').forEach((note) => note.classList.toggle('hidden', kind !== 'servicio'));

		// Servicio: se cobra una vez, sin cantidad.
		const quantityWrapper = row.querySelector('[data-quantity-wrapper]');
		const descriptionWrapper = row.querySelector('[data-description-wrapper]');
		quantityWrapper.classList.toggle('hidden', kind === 'servicio');
		descriptionWrapper.classList.toggle('md:col-span-7', kind === 'servicio');
		descriptionWrapper.classList.toggle('md:col-span-5', kind !== 'servicio');

		if (kind === 'mano_obra') {
			label.textContent = 'Horas';
			quantity.min = '0.01';
			quantity.max = '9999.99';
			quantity.step = '0.01';
			quantity.inputMode = 'decimal';
		} else {
			// Piezas, servicios y otros: solo unidades enteras.
			label.textContent = 'Cantidad';
			quantity.min = '1';
			quantity.max = '9999';
			quantity.step = '1';
			quantity.inputMode = 'numeric';
			if (kind === 'servicio') {
				quantity.value = '1';
			} else if (quantity.value !== '') {
				const number = Number(quantity.value);
				quantity.value = String(Number.isFinite(number) ? Math.max(1, Math.round(number)) : 1);
			}
		}
	};

	const isIntegerQuantity = (input) => input?.matches('[data-quantity-input]')
		&& input.closest('[data-detail-row]')?.querySelector('[data-detail-type]')?.value !== 'mano_obra';

	const recalculate = () => {
		let subtotalCents = 0;
		list.querySelectorAll('[data-detail-row]').forEach((row) => {
			const cents = lineCents(row.querySelector('[name$="[cantidad]"]').value, row.querySelector('[name$="[precio_unitario]"]').value);
			row.querySelector('[data-line-total]').textContent = money(cents / 100);
			subtotalCents += cents;
		});
		form.querySelector('[data-subtotal]').textContent = formatTotal(subtotalCents);
		form.querySelector('[data-total]').textContent = formatTotal(subtotalCents);
	};

	const isBlankRow = (row) => !row.dataset.detailId
		&& row.querySelector('[name$="[descripcion]"]').value.trim() === ''
		&& hundredths(row.querySelector('[name$="[precio_unitario]"]').value) === 0;

	const insertRow = (html) => {
		list.querySelectorAll('[data-detail-row]').forEach((row) => { if (isBlankRow(row)) row.remove(); });
		list.insertAdjacentHTML('beforeend', html.replaceAll('__INDEX__', String(nextIndex++)));
		adjustQuantityInput(list.lastElementChild);
		recalculate();
	};

	list.querySelectorAll('[data-detail-row]').forEach(adjustQuantityInput);

	const submitButton = form.querySelector('[data-submit-quotation]');
	form.addEventListener('submit', (event) => {
		if (form.dataset.submitting === '1') {
			event.preventDefault();
			return;
		}
		form.dataset.submitting = '1';
		if (submitButton) {
			submitButton.disabled = true;
			submitButton.setAttribute('aria-busy', 'true');
		}
	});
	window.addEventListener('pageshow', () => {
		form.dataset.submitting = '0';
		if (submitButton) {
			submitButton.disabled = false;
			submitButton.removeAttribute('aria-busy');
		}
	});

	// En «Cantidad» no se puede escribir punto, coma, signo ni notación científica.
	form.addEventListener('keydown', (event) => {
		if (isIntegerQuantity(event.target) && ['.', ',', 'e', 'E', '-', '+'].includes(event.key)) {
			event.preventDefault();
		}
	});
	form.addEventListener('input', (event) => {
		if (isIntegerQuantity(event.target) && /[^\d]/.test(event.target.value)) {
			event.target.value = event.target.value.replace(/[^\d]/g, '');
		}
		recalculate();
	});
	form.addEventListener('change', (event) => {
		const type = event.target.closest('[data-detail-type]');
		if (type) {
			adjustQuantityInput(type.closest('[data-detail-row]'));
			recalculate();
		}
	});
	form.addEventListener('click', (event) => {
		if (event.target.closest('[data-add-detail]')) {
			list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
			adjustQuantityInput(list.lastElementChild);
			recalculate();
		}
		const remove = event.target.closest('[data-remove-detail]');
		if (remove) {
			if (list.querySelectorAll('[data-detail-row]').length === 1) {
				return;
			}
			remove.closest('[data-detail-row]').remove();
			list.querySelectorAll('[data-detail-row]').forEach(adjustQuantityInput);
			recalculate();
		}
	});

	const searchPanel = form.querySelector('[data-part-search]');
	if (searchPanel && searchUrl) {
		initPartSearch({ form, searchPanel, list, searchUrl, detailsUrl, offerAddUrl, insertRow });
	}

	recalculate();
}

/**
 * Buscador de refacciones: consulta ofertas, muestra sus datos y agrega la elegida al borrador.
 */
function initPartSearch({ form, searchPanel, list, searchUrl, detailsUrl, offerAddUrl, insertRow }) {
	const searchInput = searchPanel.querySelector('#part-search-input');
	const status = searchPanel.querySelector('[data-search-status]');
	const warning = searchPanel.querySelector('[data-search-warning]');
	const results = searchPanel.querySelector('[data-search-results]');
	const uncertainResults = searchPanel.querySelector('[data-uncertain-results]');
	const toggleUncertain = searchPanel.querySelector('[data-toggle-uncertain]');
	const summary = searchPanel.querySelector('[data-search-summary]');
	const revisionInput = form.querySelector('[data-revision-input]');
	const searchButton = searchPanel.querySelector('[data-search-parts]');

	const showStatus = (message) => {
		status.textContent = message;
		status.classList.remove('hidden');
	};

	// Deja el buscador vacío tras agregar una pieza; conserva el mensaje de resultado.
	const clearSearch = () => {
		searchInput.value = '';
		results.replaceChildren();
		uncertainResults.replaceChildren();
		uncertainResults.classList.add('hidden');
		toggleUncertain.classList.add('hidden');
		summary.classList.add('hidden');
		warning.classList.add('hidden');
	};

	// Lleva al mecánico al concepto agregado y lo resalta un momento.
	const showConcept = (row) => {
		const target = row || form.querySelector('#conceptos');
		target.scrollIntoView({ behavior: 'smooth', block: 'center' });
		if (row) {
			row.classList.add('ring-2', 'ring-seibi-navy/40', 'bg-seibi-navy/5');
			window.setTimeout(() => row.classList.remove('ring-2', 'ring-seibi-navy/40', 'bg-seibi-navy/5'), 2500);
			row.querySelector('[data-quantity-input]')?.focus({ preventScroll: true });
		}
	};

	searchInput.addEventListener('keydown', (event) => {
		if (event.key === 'Enter') {
			event.preventDefault();
			searchButton.click();
		}
	});

	toggleUncertain.addEventListener('click', () => {
		const hidden = uncertainResults.classList.toggle('hidden');
		toggleUncertain.textContent = hidden
			? `Mostrar ${uncertainResults.childElementCount} resultado(s) sin evidencia automotriz`
			: 'Ocultar resultados sin evidencia automotriz';
	});

	const offerCard = (offer) => {
		const card = document.createElement('article');
		card.className = 'flex flex-col rounded-lg border border-seibi-border bg-white p-3';

		// ── Imagen del producto ─────────────────────────────────────────────────
		if (offer.image_url) {
			const image = document.createElement('img');
			image.src = offer.image_url;
			image.alt = '';
			image.className = 'mb-3 h-32 w-full rounded-md object-contain';
			card.appendChild(image);
		}

		// ── Título ──────────────────────────────────────────────────────────────
		const title = document.createElement('h3');
		title.className = 'text-sm font-bold text-seibi-ink';
		title.textContent = offer.title;
		card.appendChild(title);

		// ── Comercio (source = tienda que publica, no fabricante) ───────────────
		const store = document.createElement('p');
		store.className = 'mt-1 text-xs text-slate-500';
		store.textContent = offer.store_name || 'Comercio no disponible';
		card.appendChild(store);

		// ── Marca del fabricante (solo si el proveedor la proporciona) ──────────
		const brand = document.createElement('p');
		brand.className = 'mt-1 text-xs text-slate-600';
		if (offer.brand) {
			brand.textContent = `Marca: ${offer.brand}`;
			card.appendChild(brand);
		}

		// ── Número de parte (solo si el proveedor lo proporciona) ───────────────
		const partNumber = document.createElement('p');
		partNumber.className = 'mt-1 text-xs text-slate-600';
		if (offer.part_number) {
			partNumber.textContent = `Número de parte: ${offer.part_number}`;
			card.appendChild(partNumber);
		}

		// ── Relevancia y compatibilidad (nunca se marca como confirmada) ─────────
		if (offer.relevance?.status === 'uncertain') {
			card.appendChild(badge('Sin evidencia automotriz suficiente en la publicación.', 'neutral'));
		}
		if (offer.compatibility) {
			const tone = offer.compatibility.status === 'mentioned' ? 'success'
				: (offer.compatibility.status === 'conflict' ? 'warning' : 'neutral');
			card.appendChild(badge(offer.compatibility.label, tone));
		}

		// ── Precio ──────────────────────────────────────────────────────────────
		const price = document.createElement('p');
		price.className = 'mt-2 text-sm font-bold text-seibi-navy';
		price.textContent = offer.price_display || 'Precio no disponible';
		card.appendChild(price);

		// ── Enlace de publicación (URL de compra, no la imagen) ─────────────────
		let publicationLink = null;
		if (offer.url) {
			const link = document.createElement('a');
			link.href = offer.url;
			link.target = '_blank';
			link.rel = 'noopener noreferrer';
			link.className = 'mt-2 text-xs font-semibold text-seibi-navy hover:underline';
			link.textContent = 'Ver publicación del comercio';
			card.appendChild(link);
			publicationLink = link;
		}

		// ── Ficha de Google Shopping (no es la publicación del comercio) ─────────
		if (offer.shopping_url) {
			const shoppingLink = document.createElement('a');
			shoppingLink.href = offer.shopping_url;
			shoppingLink.target = '_blank';
			shoppingLink.rel = 'noopener noreferrer';
			shoppingLink.className = 'mt-1 text-xs text-slate-500 hover:underline';
			shoppingLink.textContent = 'Ver en Google Shopping';
			card.appendChild(shoppingLink);
		}

		// ── Botón "Ver detalles técnicos" ───────────────────────────────────────
		const detailsButton = document.createElement('button');
		detailsButton.type = 'button';
		detailsButton.className = 'mt-2 text-xs font-semibold text-seibi-navy hover:underline';
		detailsButton.textContent = 'Ver detalles técnicos';
		const detailsPanel = document.createElement('div');
		detailsPanel.className = 'mt-2 hidden rounded-md border border-seibi-border bg-seibi-workspace/40 p-2 text-xs text-slate-600';
		let technicalDetailsLoaded = false;

		// Rellena el panel con los datos disponibles de la oferta
		const populateDetailsPanel = (source) => {
			detailsPanel.replaceChildren();
			const appendParagraph = (label, value) => {
				const paragraph = document.createElement('p');
				const strong = document.createElement('strong');
				strong.textContent = `${label}: `;
				paragraph.append(strong, document.createTextNode(value));
				detailsPanel.appendChild(paragraph);
			};
			if (source.brand) appendParagraph('Marca', source.brand);
			if (source.manufacturer) appendParagraph('Fabricante', source.manufacturer);
			if (source.part_number) appendParagraph('Número de parte', source.part_number);
			if (source.store_name) appendParagraph('Comercio', source.store_name);

			const appendTechnicalList = (items, label) => {
				if (!Array.isArray(items) || items.length === 0) return;
				const heading = document.createElement('p');
				heading.className = 'mt-2 font-semibold';
				heading.textContent = label;
				const ul = document.createElement('ul');
				ul.className = 'list-disc pl-4';
				items.forEach((item) => {
					const row = document.createElement('li');
					if (typeof item === 'string') {
						row.textContent = item;
					} else {
						const itemTitle = item.title || item.name || '';
						const itemValue = item.value || item.description || '';
						row.textContent = itemTitle ? `${itemTitle}: ${itemValue}` : itemValue;
					}
					ul.appendChild(row);
				});
				detailsPanel.append(heading, ul);
			};
			const td = source.technical_details || {};
			if (td.description) appendParagraph('Descripción', td.description);
			appendTechnicalList(td.features, 'Características');
			if (detailsPanel.childElementCount === 0) {
				const empty = document.createElement('p');
				empty.textContent = 'El proveedor no proporcionó detalles técnicos adicionales.';
				detailsPanel.appendChild(empty);
			}
		};

		detailsButton.addEventListener('click', async () => {
			if (technicalDetailsLoaded) {
				const isHidden = detailsPanel.classList.toggle('hidden');
				detailsButton.textContent = isHidden ? 'Ver detalles técnicos' : 'Ocultar detalles técnicos';
				return;
			}

			// Si no hay URL de detalles o el producto no tiene token/id que enriquecer,
			// mostramos la información local disponible sin hacer petición adicional.
			const hasEnrichmentToken = !!(offer.provider_product_id || offer.page_token);
			if (!detailsUrl || !hasEnrichmentToken) {
				populateDetailsPanel(offer);
				technicalDetailsLoaded = true;
				detailsPanel.classList.remove('hidden');
				detailsButton.textContent = 'Ocultar detalles técnicos';
				return;
			}

			detailsButton.disabled = true;
			detailsButton.textContent = 'Consultando detalles...';
			try {
				const params = new URLSearchParams({
					search_id: offer.search_id,
					offer_id: offer.offer_id,
				});
				const detailsPayload = await requestJson(`${detailsUrl}?${params.toString()}`, {
					errorMessage: 'No fue posible consultar los detalles.',
				});

				const enriched = detailsPayload.offer || offer;

				// Actualizar marca en la tarjeta si el enriquecimiento la proporciona
				if (enriched.brand) {
					brand.textContent = `Marca: ${enriched.brand}`;
					if (!brand.isConnected) card.insertBefore(brand, partNumber.isConnected ? partNumber : price);
				}
				// Actualizar número de parte en la tarjeta si está disponible
				if (enriched.part_number) {
					partNumber.textContent = `Número de parte: ${enriched.part_number}`;
					if (!partNumber.isConnected) card.insertBefore(partNumber, price);
				}
				// Actualizar enlace de publicación (URL de compra, no imagen)
				if (enriched.url) {
					if (!publicationLink) {
						publicationLink = document.createElement('a');
						publicationLink.target = '_blank';
						publicationLink.rel = 'noopener noreferrer';
						publicationLink.className = 'mt-2 text-xs font-semibold text-seibi-navy hover:underline';
						card.insertBefore(publicationLink, detailsButton);
					}
					publicationLink.href = enriched.url;
					publicationLink.textContent = 'Ver publicación del comercio';
				}

				populateDetailsPanel(enriched);
				technicalDetailsLoaded = true;
				detailsPanel.classList.remove('hidden');
				detailsButton.disabled = false;
				detailsButton.textContent = 'Ocultar detalles técnicos';
			} catch (error) {
				detailsButton.disabled = false;
				detailsButton.textContent = 'Ver detalles técnicos';
				showStatus(error.message || 'No fue posible consultar los detalles técnicos.');
			}
		});
		card.append(detailsButton, detailsPanel);

		// ── Botón "Agregar a cotización" ────────────────────────────────────────
		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'mt-auto pt-3 text-sm font-semibold text-seibi-navy disabled:cursor-not-allowed disabled:text-slate-400';
		const numericPrice = Number.parseFloat(offer.price_numeric);
		const priceOk = Number.isFinite(numericPrice) && numericPrice >= 0 && offer.currency === 'MXN';
		const canAdd = priceOk && !!offerAddUrl;
		button.disabled = !canAdd;
		if (!priceOk) {
			button.textContent = (!Number.isFinite(numericPrice) || numericPrice < 0)
				? 'Sin precio confiable'
				: 'Moneda no disponible';
		} else if (!offerAddUrl) {
			// No hay cotización activa aún (situación transitoria)
			button.textContent = 'Cotización no disponible';
		} else {
			button.textContent = 'Agregar a cotización';
		}
		button.addEventListener('click', async () => {
			if (!offerAddUrl) return;
			button.disabled = true;
			button.textContent = 'Agregando...';
			const idempotencyKey = globalThis.crypto?.randomUUID?.()
				?? `${Date.now()}-${Math.random().toString(36).slice(2)}`;

			try {
				const result = await requestJson(offerAddUrl, {
					method: 'POST',
					csrfToken: form.querySelector('input[name="_token"]')?.value,
					headers: { 'X-Idempotency-Key': idempotencyKey },
					body: {
						search_id: offer.search_id,
						offer_id: offer.offer_id,
						idempotency_key: idempotencyKey,
					},
					errorMessage: 'No fue posible agregar la refacción.',
				});
				showStatus(result.message);
				button.textContent = 'Agregada';
				if (revisionInput && result.revision) {
					revisionInput.value = result.revision;
				}
				if (result.row_html && !list.querySelector(`[data-detail-id="${result.detail_id}"]`)) {
					insertRow(result.row_html);
				}
				clearSearch();
				showConcept(list.querySelector(`[data-detail-id="${result.detail_id}"]`) || list.lastElementChild);
			} catch (error) {
				button.disabled = false;
				button.textContent = 'Agregar a cotización';
				showStatus(error.message || 'No fue posible agregar la refacción.');
			}
		});
		card.appendChild(button);

		return card;
	};

	searchButton.addEventListener('click', async () => {
		const query = searchInput.value.trim();
		const mode = searchPanel.querySelector('input[name="search_mode"]:checked')?.value || 'compatible';
		if (query.length < 2) {
			showStatus('Ingresa al menos 2 caracteres para buscar.');
			return;
		}

		showStatus('Consultando ofertas...');
		warning.classList.add('hidden');
		summary.classList.add('hidden');
		toggleUncertain.classList.add('hidden');
		uncertainResults.classList.add('hidden');
		results.replaceChildren();
		uncertainResults.replaceChildren();

		try {
			const payload = await requestJson(`${searchUrl}?q=${encodeURIComponent(query)}&mode=${encodeURIComponent(mode)}`, {
				errorMessage: 'No fue posible consultar el proveedor comercial.',
			});
			const adjusted = payload.query && payload.attempted_queries?.length && payload.query !== payload.attempted_queries[0]
				? ` (se ajustó porque "${payload.attempted_queries[0]}" no devolvió resultados)`
				: '';
			status.textContent = payload.message || (payload.status === 'success' ? `Consulta enviada al proveedor: ${payload.query}${adjusted}` : '');

			if (payload.summary && payload.summary.received > 0) {
				summary.textContent = `${payload.summary.received} resultados del proveedor: ${payload.summary.automotive} automotrices, `
					+ `${payload.summary.uncertain} sin evidencia suficiente (ocultos) y ${payload.summary.excluded} descartados por no ser automotrices.`;
				summary.classList.remove('hidden');
			}

			if (payload.status !== 'success' || !Array.isArray(payload.offers)) {
				return;
			}

			warning.classList.remove('hidden');
			payload.offers.forEach((offer) => {
				(offer.relevance?.status === 'uncertain' ? uncertainResults : results).appendChild(offerCard(offer));
			});
			if (uncertainResults.childElementCount > 0) {
				toggleUncertain.textContent = `Mostrar ${uncertainResults.childElementCount} resultado(s) sin evidencia automotriz`;
				toggleUncertain.classList.remove('hidden');
			}
		} catch (error) {
			showStatus(error.message || 'No fue posible consultar el proveedor comercial.');
		}
	});
}
