/**
 * Selector de fotografías con cámara para los formularios que piden evidencias.
 *
 * - «Tomar foto» abre la cámara trasera nativa en celulares y tabletas; en computadoras con cámara abre una vista
 *   previa en vivo dentro del formulario (requiere HTTPS o localhost).
 * - «Elegir de galería» conserva la selección de archivos de siempre.
 * - Las fotos se acumulan, se pueden quitar y se reducen en el navegador antes de enviarse: una foto de celular
 *   pesa varios MB y el servidor acepta como máximo 5 MB por imagen (y PHP suele limitar todavía menos).
 *
 * El input real (`[data-photo-input]`, con `name`) siempre refleja la lista visible, así que el formulario se envía
 * de forma normal y el servidor valida igual que antes.
 */

const ACCEPTED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
const MAX_DIMENSION = 1600;
const JPEG_QUALITY = 0.82;
const OPTIMIZE_ABOVE_BYTES = 900 * 1024;
const MAX_UPLOAD_BYTES = 5 * 1024 * 1024;

const plural = (count, singular, pluralForm) => (count === 1 ? singular : pluralForm);

const loadImage = async (file) => {
	if ('createImageBitmap' in window) {
		try {
			return await createImageBitmap(file, { imageOrientation: 'from-image' });
		} catch {
			// Algunos navegadores no aceptan opciones; se intenta con un <img>.
		}
	}

	return new Promise((resolve, reject) => {
		const url = URL.createObjectURL(file);
		const image = new Image();
		image.onload = () => {
			URL.revokeObjectURL(url);
			resolve(image);
		};
		image.onerror = () => {
			URL.revokeObjectURL(url);
			reject(new Error('No se pudo leer la imagen.'));
		};
		image.src = url;
	});
};

const canvasToJpeg = (canvas, name) => new Promise((resolve) => {
	canvas.toBlob(
		(blob) => resolve(blob ? new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }) : null),
		'image/jpeg',
		JPEG_QUALITY,
	);
});

const jpegName = (name) => `${(name || 'foto').replace(/\.[^.]+$/, '')}.jpg`;

const drawToCanvas = (source, width, height) => {
	const scale = Math.min(1, MAX_DIMENSION / Math.max(width, height));
	const canvas = document.createElement('canvas');
	canvas.width = Math.max(1, Math.round(width * scale));
	canvas.height = Math.max(1, Math.round(height * scale));
	const context = canvas.getContext('2d');
	context.fillStyle = '#FFFFFF';
	context.fillRect(0, 0, canvas.width, canvas.height);
	context.drawImage(source, 0, 0, canvas.width, canvas.height);

	return canvas;
};

/**
 * Reduce la foto a 1600 px por lado como máximo y la convierte a JPEG. Si ya es ligera y compatible, se deja igual.
 */
const optimizePhoto = async (file) => {
	let source = null;
	try {
		source = await loadImage(file);
		const width = source.naturalWidth || source.width;
		const height = source.naturalHeight || source.height;
		const fitsAlready = Math.max(width, height) <= MAX_DIMENSION && file.size <= OPTIMIZE_ABOVE_BYTES;
		if (fitsAlready && ACCEPTED_TYPES.includes(file.type)) {
			return file;
		}

		const optimized = await canvasToJpeg(drawToCanvas(source, width, height), jpegName(file.name));
		if (!optimized) {
			return file;
		}

		return ACCEPTED_TYPES.includes(file.type) && optimized.size >= file.size ? file : optimized;
	} catch {
		return file;
	} finally {
		source?.close?.();
	}
};

const timestampName = () => {
	const now = new Date();
	const pad = (value) => String(value).padStart(2, '0');

	return `camara-${now.getFullYear()}${pad(now.getMonth() + 1)}${pad(now.getDate())}-${pad(now.getHours())}${pad(now.getMinutes())}${pad(now.getSeconds())}.jpg`;
};

const prefersNativeCamera = () => window.matchMedia('(pointer: coarse)').matches
	|| !window.isSecureContext
	|| typeof navigator.mediaDevices?.getUserMedia !== 'function';

const cameraErrorMessage = (error) => {
	switch (error?.name) {
		case 'NotAllowedError':
		case 'SecurityError':
			return 'El navegador no dio permiso para usar la cámara. Actívalo en la configuración del sitio o usa «Elegir de galería».';
		case 'NotFoundError':
		case 'OverconstrainedError':
			return 'No se encontró una cámara en este equipo. Usa «Elegir de galería».';
		case 'NotReadableError':
			return 'La cámara está en uso por otra aplicación. Ciérrala e inténtalo de nuevo.';
		default:
			return 'No fue posible abrir la cámara. Usa «Elegir de galería».';
	}
};

const initPhotoUploader = (root) => {
	const input = root.querySelector('[data-photo-input]');
	if (!input || root.dataset.photoUploaderReady === 'true') {
		return;
	}
	root.dataset.photoUploaderReady = 'true';

	const form = input.form;
	const cameraInput = root.querySelector('[data-photo-camera-input]');
	const cameraButton = root.querySelector('[data-photo-camera]');
	const galleryButton = root.querySelector('[data-photo-gallery]');
	const preview = root.querySelector('[data-photo-preview]');
	const count = root.querySelector('[data-photo-count]');
	const feedback = root.querySelector('[data-photo-feedback]');
	const webcam = root.querySelector('[data-photo-webcam]');
	const video = root.querySelector('[data-photo-webcam-video]');
	const webcamStatus = root.querySelector('[data-photo-webcam-status]');
	const captureButton = root.querySelector('[data-photo-webcam-capture]');
	const closeButton = root.querySelector('[data-photo-webcam-close]');
	const max = Number(root.dataset.max) || 0;
	const withDescriptions = root.hasAttribute('data-descriptions');
	const descriptionName = root.dataset.descriptionName || 'descripciones_fotografias';
	const fieldId = input.id || 'fotografias';

	let items = [];
	let stream = null;
	let streamWatcher = null;
	let processing = 0;
	let lockedSubmitButtons = [];

	const showFeedback = (message) => {
		feedback.textContent = message;
		feedback.hidden = message === '';
	};

	const syncInput = () => {
		const transfer = new DataTransfer();
		items.forEach((item) => transfer.items.add(item.file));
		input.files = transfer.files;
	};

	const setProcessing = (isProcessing) => {
		processing += isProcessing ? 1 : -1;
		const busy = processing > 0;
		root.toggleAttribute('data-busy', busy);

		if (busy && lockedSubmitButtons.length === 0 && form) {
			lockedSubmitButtons = Array.from(form.querySelectorAll('button[type="submit"]')).filter((button) => !button.disabled);
			lockedSubmitButtons.forEach((button) => { button.disabled = true; });
		}
		if (!busy) {
			lockedSubmitButtons.forEach((button) => { button.disabled = false; });
			lockedSubmitButtons = [];
		}
	};

	const updateControls = () => {
		const isFull = items.length >= max;
		[cameraButton, galleryButton].forEach((button) => {
			if (button) {
				button.disabled = isFull || input.disabled;
			}
		});
		if (captureButton) {
			captureButton.disabled = isFull || stream === null;
		}

		if (processing > 0) {
			count.textContent = 'Preparando fotografías…';
			return;
		}

		const selected = `${items.length} ${plural(items.length, 'fotografía seleccionada', 'fotografías seleccionadas')}`;
		count.textContent = isFull && max > 0 ? `${selected} · llegaste al máximo de ${max}.` : `${selected}.`;
	};

	const buildCard = (item, index) => {
		const card = document.createElement('div');
		card.className = 'overflow-hidden rounded-lg border border-seibi-border bg-white';

		const image = document.createElement('img');
		image.className = 'aspect-[4/3] w-full object-cover';
		image.alt = item.description || `Fotografía ${index + 1}`;
		image.src = item.url;

		const body = document.createElement('div');
		body.className = 'space-y-2 p-2';

		if (withDescriptions) {
			const label = document.createElement('label');
			label.className = 'block text-xs font-semibold text-seibi-ink';
			label.htmlFor = `${fieldId}-descripcion-${index}`;
			label.textContent = `Descripción de la foto ${index + 1}`;

			const description = document.createElement('input');
			description.id = `${fieldId}-descripcion-${index}`;
			description.name = `${descriptionName}[${index}]`;
			description.required = true;
			description.maxLength = 255;
			description.placeholder = 'Ej. Rasguño en defensa delantera';
			description.className = 'ui-input min-h-9 py-1.5 text-xs';
			description.value = item.description;
			description.addEventListener('input', () => {
				item.description = description.value;
				image.alt = description.value || `Fotografía ${index + 1}`;
			});

			body.append(label, description);
		}

		const footer = document.createElement('div');
		footer.className = 'flex items-center justify-between gap-2';

		const name = document.createElement('span');
		name.className = 'min-w-0 flex-1 truncate text-[0.6875rem] text-slate-500';
		name.textContent = item.file.name;

		const remove = document.createElement('button');
		remove.type = 'button';
		remove.className = 'text-xs font-semibold text-status-error';
		remove.textContent = 'Quitar';
		remove.setAttribute('aria-label', `Quitar fotografía ${index + 1}`);
		remove.addEventListener('click', () => {
			URL.revokeObjectURL(item.url);
			items.splice(index, 1);
			redraw();
			(cameraButton ?? galleryButton)?.focus();
		});

		footer.append(name, remove);
		body.append(footer);
		card.append(image, body);

		return card;
	};

	const redraw = () => {
		syncInput();
		preview.replaceChildren(...items.map(buildCard));
		updateControls();
	};

	const addFiles = async (files) => {
		const incoming = Array.from(files || []);
		if (incoming.length === 0) {
			return;
		}

		const available = Math.max(0, max - items.length);
		if (available === 0) {
			showFeedback(`Solo puedes adjuntar hasta ${max} ${plural(max, 'fotografía', 'fotografías')}. Quita alguna para agregar otra.`);
			return;
		}

		const accepted = incoming.slice(0, available);
		const messages = [];
		if (incoming.length > available) {
			messages.push(`Se agregaron ${available} de ${incoming.length}: el máximo es ${max}.`);
		}

		setProcessing(true);
		updateControls();
		try {
			for (const file of accepted) {
				const photo = await optimizePhoto(file);
				if (!ACCEPTED_TYPES.includes(photo.type)) {
					messages.push(`«${file.name}» no es una imagen JPEG, PNG o WebP.`);
					continue;
				}
				if (photo.size > MAX_UPLOAD_BYTES) {
					messages.push(`«${file.name}» pesa más de 5 MB incluso después de reducirla.`);
					continue;
				}
				items.push({ file: photo, url: URL.createObjectURL(photo), description: '' });
			}
		} finally {
			setProcessing(false);
		}

		showFeedback(messages.join(' '));
		redraw();
		if (withDescriptions) {
			Array.from(preview.querySelectorAll('input')).find((field) => field.value === '')?.focus();
		}
	};

	const stopWebcam = () => {
		window.clearInterval(streamWatcher);
		streamWatcher = null;
		stream?.getTracks().forEach((track) => track.stop());
		stream = null;
		if (video) {
			video.srcObject = null;
		}
		if (webcam) {
			webcam.hidden = true;
		}
		updateControls();
	};

	const openWebcam = async () => {
		if (!webcam || !video) {
			cameraInput?.click();
			return;
		}

		showFeedback('');
		webcam.hidden = false;
		webcamStatus.textContent = 'Solicitando acceso a la cámara…';
		captureButton.disabled = true;

		try {
			stream = await navigator.mediaDevices.getUserMedia({
				video: { facingMode: { ideal: 'environment' }, width: { ideal: 1920 }, height: { ideal: 1080 } },
				audio: false,
			});
			video.srcObject = stream;
			await video.play();
			webcamStatus.textContent = 'Encuadra la zona y presiona «Capturar». Puedes tomar varias.';
			updateControls();
			captureButton.focus();

			// Si el formulario se oculta (por ejemplo, se cierra el modal), se apaga la cámara.
			streamWatcher = window.setInterval(() => {
				if (!root.isConnected || root.offsetParent === null) {
					stopWebcam();
				}
			}, 1000);
		} catch (error) {
			stopWebcam();
			showFeedback(cameraErrorMessage(error));
		}
	};

	const captureFromWebcam = async () => {
		if (!stream || !video.videoWidth) {
			return;
		}

		captureButton.disabled = true;
		const canvas = drawToCanvas(video, video.videoWidth, video.videoHeight);
		const photo = await canvasToJpeg(canvas, timestampName());
		if (!photo) {
			showFeedback('No se pudo capturar la foto. Inténtalo de nuevo.');
			updateControls();
			return;
		}

		await addFiles([photo]);
		webcamStatus.textContent = `Foto agregada (${items.length} de ${max}).`;
		if (items.length >= max) {
			stopWebcam();
		}
	};

	cameraButton?.addEventListener('click', () => {
		showFeedback('');
		if (prefersNativeCamera()) {
			cameraInput?.click();
			return;
		}
		openWebcam();
	});

	galleryButton?.addEventListener('click', () => {
		showFeedback('');
		input.click();
	});

	input.addEventListener('change', () => {
		const picked = Array.from(input.files || []);
		// El navegador reemplaza la selección; se restaura la lista acumulada antes de agregar lo nuevo.
		syncInput();
		addFiles(picked);
	});

	cameraInput?.addEventListener('change', () => {
		const taken = Array.from(cameraInput.files || []);
		cameraInput.value = '';
		addFiles(taken);
	});

	captureButton?.addEventListener('click', captureFromWebcam);
	closeButton?.addEventListener('click', () => {
		stopWebcam();
		cameraButton?.focus();
	});

	form?.addEventListener('submit', stopWebcam);
	window.addEventListener('pagehide', stopWebcam);
	document.addEventListener('visibilitychange', () => {
		if (document.visibilityState === 'hidden') {
			stopWebcam();
		}
	});

	redraw();
};

export const initPhotoUploaders = (scope = document) => {
	scope.querySelectorAll('[data-photo-uploader]').forEach(initPhotoUploader);
};
