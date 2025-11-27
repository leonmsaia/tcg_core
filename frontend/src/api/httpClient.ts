/**
 * HTTP client for API requests.
 * Wraps fetch with base URL and authentication headers.
 */

const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8080/api';

/**
 * Get the stored auth token
 */
function getAuthToken(): string | null {
  return localStorage.getItem('tcg_auth_token');
}

/**
 * Set the auth token
 */
export function setAuthToken(token: string): void {
  localStorage.setItem('tcg_auth_token', token);
}

/**
 * Clear the auth token
 */
export function clearAuthToken(): void {
  localStorage.removeItem('tcg_auth_token');
}

/**
 * Check if user is authenticated
 */
export function isAuthenticated(): boolean {
  return !!getAuthToken();
}

/**
 * Build headers for API requests
 */
function buildHeaders(includeAuth: boolean = true): HeadersInit {
  const headers: HeadersInit = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  if (includeAuth) {
    const token = getAuthToken();
    if (token) {
      headers['Authorization'] = `Bearer ${token}`;
    }
  }

  return headers;
}

/**
 * Custom error class for API errors
 */
export class ApiError extends Error {
  constructor(
    message: string,
    public status: number,
    public data?: Record<string, unknown>
  ) {
    super(message);
    this.name = 'ApiError';
  }
}

/**
 * Make an HTTP request to the API
 */
async function request<T>(
  endpoint: string,
  options: RequestInit = {},
  includeAuth: boolean = true
): Promise<T> {
  const url = `${API_BASE_URL}${endpoint}`;
  
  const response = await fetch(url, {
    ...options,
    headers: {
      ...buildHeaders(includeAuth),
      ...options.headers,
    },
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    throw new ApiError(
      data.message || `HTTP error ${response.status}`,
      response.status,
      data
    );
  }

  return data as T;
}

/**
 * HTTP GET request
 */
export async function get<T>(endpoint: string, includeAuth: boolean = true): Promise<T> {
  return request<T>(endpoint, { method: 'GET' }, includeAuth);
}

/**
 * HTTP POST request
 */
export async function post<T>(
  endpoint: string,
  body?: unknown,
  includeAuth: boolean = true
): Promise<T> {
  return request<T>(
    endpoint,
    {
      method: 'POST',
      body: body ? JSON.stringify(body) : undefined,
    },
    includeAuth
  );
}

/**
 * HTTP PUT request
 */
export async function put<T>(
  endpoint: string,
  body?: unknown,
  includeAuth: boolean = true
): Promise<T> {
  return request<T>(
    endpoint,
    {
      method: 'PUT',
      body: body ? JSON.stringify(body) : undefined,
    },
    includeAuth
  );
}

/**
 * HTTP DELETE request
 */
export async function del<T>(endpoint: string, includeAuth: boolean = true): Promise<T> {
  return request<T>(endpoint, { method: 'DELETE' }, includeAuth);
}

