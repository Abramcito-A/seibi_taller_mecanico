/**
 * Llamadas JSON a los endpoints internos de SEIBI con un manejo de errores uniforme.
 *
 * Todas las peticiones envían «Accept: application/json» para que Laravel responda errores en JSON (y no una
 * página HTML); las que modifican datos llevan además el token CSRF. Cualquier fallo se convierte en un
 * HttpError con un mensaje en español listo para mostrarse al usuario.
 */

const NETWORK_ERROR_MESSAGE = 'No hay conexión con el servidor. Revisa tu red e inténtalo de nuevo.';
const SESSION_ENDED_MESSAGE = 'Tu sesión terminó. Inicia sesión de nuevo para continuar.';
const PAGE_EXPIRED_MESSAGE = 'La página estuvo abierta demasiado tiempo. Recárgala para continuar.';
const SERVER_ERROR_MESSAGE = 'Ocurrió un error en el servidor. Inténtalo de nuevo en unos minutos.';
const INVALID_RESPONSE_MESSAGE = 'La respuesta del servidor no es válida. Recarga la página e inténtalo de nuevo.';

export class HttpError extends Error {
	/**
	 * @param {string} message Mensaje para el usuario.
	 * @param {number} status Código HTTP (0 si no hubo respuesta).
	 */
	constructor(message, status) {
		super(message);
		this.name = 'HttpError';
		this.status = status;
	}
}

const csrfTokenFromPage = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

/**
 * @param {string} url
 * @param {object} [options]
 * @param {string} [options.method] GET por defecto.
 * @param {object} [options.body] Se envía como JSON.
 * @param {Record<string, string>} [options.headers] Encabezados adicionales.
 * @param {string} [options.csrfToken] Token CSRF; por defecto el de <meta name="csrf-token">.
 * @param {AbortSignal} [options.signal]
 * @param {RequestCache} [options.cache]
 * @param {string} [options.errorMessage] Mensaje si el servidor no explica el error.
 * @returns {Promise<any>} El cuerpo JSON de la respuesta.
 */
export async function requestJson(url, {
	method = 'GET',
	body,
	headers = {},
	csrfToken,
	signal,
	cache,
	errorMessage = 'No fue posible completar la operación.',
} = {}) {
	const isWrite = method.toUpperCase() !== 'GET';
	const requestHeaders = {
		Accept: 'application/json',
		'X-Requested-With': 'XMLHttpRequest',
		...(isWrite ? { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken ?? csrfTokenFromPage() } : {}),
		...headers,
	};

	let response;
	try {
		response = await fetch(url, {
			method,
			headers: requestHeaders,
			body: body === undefined ? undefined : JSON.stringify(body),
			credentials: 'same-origin',
			signal,
			cache,
		});
	} catch (error) {
		if (error?.name === 'AbortError') {
			throw error;
		}
		throw new HttpError(NETWORK_ERROR_MESSAGE, 0);
	}

	const payload = await response.json().catch(() => null);

	if (response.ok) {
		if (payload === null) {
			throw new HttpError(INVALID_RESPONSE_MESSAGE, response.status);
		}
		return payload;
	}

	const serverMessage = typeof payload?.message === 'string' ? payload.message.trim() : '';
	const message = {
		401: serverMessage || SESSION_ENDED_MESSAGE,
		419: serverMessage || PAGE_EXPIRED_MESSAGE,
	}[response.status]
		// En un 5xx el mensaje del servidor es genérico o técnico: no se muestra.
		?? (response.status >= 500 ? SERVER_ERROR_MESSAGE : serverMessage || errorMessage);

	throw new HttpError(message, response.status);
}
