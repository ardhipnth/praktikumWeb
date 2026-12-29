import { API_BASE_URL, STORAGE_TOKEN_KEY } from './config.js';

export class ApiError extends Error {
  constructor(message, status = 0, errors = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
  }
}

// Semua request API terpusat di sini: base URL, token, JSON/FormData, dan error.
export async function apiFetch(path, options = {}) {
  const token = localStorage.getItem(STORAGE_TOKEN_KEY);
  const headers = new Headers(options.headers || {});
  headers.set('Accept', 'application/json');
  if (token) headers.set('Authorization', `Bearer ${token}`);

  const isFormData = options.body instanceof FormData;
  if (options.body && !isFormData && !headers.has('Content-Type')) {
    headers.set('Content-Type', 'application/json');
  }

  let response;
  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      ...options,
      headers,
    });
  } catch {
    throw new ApiError('Tidak dapat terhubung ke server. Pastikan backend Laravel aktif dan alamat API benar.');
  }

  const raw = await response.text();
  let payload = {};
  try { payload = raw ? JSON.parse(raw) : {}; } catch { payload = { message: raw || 'Respons server tidak valid.' }; }

  if (!response.ok) {
    throw new ApiError(payload.message || `Request gagal (${response.status}).`, response.status, payload.errors || {});
  }
  return payload;
}
