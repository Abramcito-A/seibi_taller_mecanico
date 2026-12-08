import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import { animate } from 'motion';
import { initClientSearch } from './client-search';
import { requestJson } from './http';
import { initPhotoUploaders } from './photo-uploader';
import { initQuotationForm } from './quotation-form';
import {
	ArrowLeft,
	ArrowRight,
	CarFront,
	Camera,
	ChevronDown,
	ClipboardList,
	Clock,
	CircleAlert,
	CircleCheck,
	Eye,
	EyeOff,
	FileText,
	ImagePlus,
	Info,
	KeyRound,
	Laptop,
	LayoutDashboard,
	ArrowUpRight,
	LogOut,
	Lock,
	LockKeyhole,
	List,
	Mail,
	Menu,
	MonitorSmartphone,
	Phone,
	Plus,
	Save,
	Search,
	SearchX,
	ServerCrash,
	ShieldCheck,
	Smartphone,
	TriangleAlert,
	UserCog,
	UserPlus,
	Users,
	Wrench,
	X,
	createIcons,
} from 'lucide';

Alpine.plugin(focus);
Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();

initPhotoUploaders();
initQuotationForm();
initClientSearch();

document.addEventListener('click', (event) => {
	const button = event.target.closest('[data-back-button]');
	if (!button) {
		return;
	}

	event.preventDefault();

	// «Volver» sube un nivel en la jerarquía (expediente → listado, formulario → su ficha), nunca regresa a un
	// formulario ya enviado. Solo se usa el historial cuando la página anterior es exactamente ese destino,
	// para conservar sus filtros, página y posición de scroll.
	let target = null;
	try {
		target = button.dataset.fallback ? new URL(button.dataset.fallback, window.location.origin) : null;
	} catch {
		target = null;
	}

	if (target === null || target.origin !== window.location.origin || target.pathname === window.location.pathname) {
		return;
	}

	let previous = null;
	try {
		previous = document.referrer ? new URL(document.referrer) : null;
	} catch {
		previous = null;
	}

	const previousIsTarget = previous !== null
		&& previous.origin === target.origin
		&& previous.pathname === target.pathname
		&& (target.search === '' || previous.search === target.search)
		&& window.history.length > 1;

	if (previousIsTarget) {
		window.history.back();
		return;
	}

	window.location.assign(target.href);
});

document.addEventListener('submit', (event) => {
	const completedForm = event.target.matches('[data-completed="true"]');
	if (completedForm) {
		event.preventDefault();
		return;
	}
	const submitButton = event.target.querySelector('[data-submit-diagnosis]');
	if (!submitButton) {
		return;
	}
	submitButton.disabled = true;
	submitButton.setAttribute('aria-disabled', 'true');
	submitButton.classList.add('cursor-wait', 'opacity-60');
	submitButton.textContent = 'Guardando...';
});

const checkProcessedDiagnosisForm = async (form) => {
	if (!form || form.dataset.statusChecked === 'true' || form.dataset.statusChecking === 'true') {
		return;
	}

	const statusUrl = form.dataset.statusUrl;
	const envioUuid = form.dataset.envioUuid;
	if (!statusUrl || !envioUuid) {
		return;
	}
	form.dataset.statusChecking = 'true';

	const statusIndicator = document.getElementById('diagnosis-check-status');
	const completedAlert = document.getElementById('diagnosis-completed-alert');
	if (statusIndicator) {
		statusIndicator.textContent = 'Comprobando si este formulario ya fue procesado...';
		statusIndicator.className = 'mb-4 rounded-lg border border-seibi-border bg-seibi-workspace px-4 py-3 text-sm text-slate-600';
		statusIndicator.classList.remove('hidden');
	}

	const url = new URL(window.location.href);
	url.searchParams.set('envio_uuid', envioUuid);
	window.history.replaceState(window.history.state, '', url);

	try {
		const controller = new AbortController();
		const timeout = window.setTimeout(() => controller.abort(), 8000);
		const result = await requestJson(statusUrl, {
			cache: 'no-store',
			signal: controller.signal,
			errorMessage: 'No se pudo consultar el estado del formulario.',
		}).finally(() => window.clearTimeout(timeout));

		if (statusIndicator) {
			statusIndicator.classList.add('hidden');
		}

		if (!result.processed || !result.diagnosis) {
			form.dataset.statusChecking = 'false';
			return;
		}
		form.dataset.statusChecked = 'true';
		form.dataset.statusChecking = 'false';

		const diagnosis = result.diagnosis;
		if (!form.elements.titulo.value) {
			form.elements.titulo.value = diagnosis.titulo ?? '';
		}
		if (!form.elements.descripcion.value) {
			form.elements.descripcion.value = diagnosis.descripcion ?? '';
		}
		if (!form.elements.recomendacion.value) {
			form.elements.recomendacion.value = diagnosis.recomendacion ?? '';
		}
		if (!form.elements.severidad.value && diagnosis.severidad) {
			form.elements.severidad.value = diagnosis.severidad;
		}

		form.dataset.completed = 'true';
		form.querySelectorAll('input, select, textarea, button[type="submit"]').forEach((control) => {
			control.disabled = true;
			control.setAttribute('aria-disabled', 'true');
		});

		if (completedAlert) {
			completedAlert.classList.remove('hidden');
			const registeredLink = document.getElementById('diagnosis-registered-link');
			if (registeredLink && diagnosis.url) {
				registeredLink.href = diagnosis.url;
			}
			completedAlert.scrollIntoView({ block: 'start', behavior: 'smooth' });
		}
	} catch {
		form.dataset.statusChecking = 'false';
		if (statusIndicator) {
			statusIndicator.textContent = 'No fue posible comprobar el estado. Conserva esta página hasta que la conexión esté disponible.';
			statusIndicator.className = 'mb-4 rounded-lg border border-seibi-border bg-seibi-workspace px-4 py-3 text-sm text-slate-600';
		}
	}
};

const initializeDiagnosisSubmissionCheck = () => {
	const form = document.getElementById('diagnosis-create-form');
	checkProcessedDiagnosisForm(form);
};

window.addEventListener('DOMContentLoaded', initializeDiagnosisSubmissionCheck);
window.addEventListener('pageshow', initializeDiagnosisSubmissionCheck);

createIcons({
	icons: {
		ArrowLeft,
		ArrowRight,
		CarFront,
		Camera,
		ChevronDown,
		ClipboardList,
		Clock,
		CircleAlert,
		CircleCheck,
		Eye,
		EyeOff,
		FileText,
		ImagePlus,
		Info,
		KeyRound,
		Laptop,
		LayoutDashboard,
		ArrowUpRight,
		LogOut,
		Lock,
		LockKeyhole,
		List,
		Mail,
		Menu,
		MonitorSmartphone,
		Phone,
		Plus,
		Save,
		Search,
		SearchX,
		ServerCrash,
		ShieldCheck,
		Smartphone,
		TriangleAlert,
		UserCog,
		UserPlus,
		Users,
		Wrench,
		X,
	},
});

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
	document.querySelectorAll('[data-motion="enter"]').forEach((element) => {
		animate(element, { opacity: [0, 1], y: [8, 0] }, { duration: 0.22, easing: 'ease-out' });
	});
}
