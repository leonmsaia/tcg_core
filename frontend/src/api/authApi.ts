/**
 * Authentication API functions
 */
import { post, get, setAuthToken, clearAuthToken } from './httpClient';
import type { AuthResponse, UserDto } from '../types';

/**
 * Register a new user
 */
export async function register(
  name: string,
  email: string,
  password: string,
  password_confirmation: string
): Promise<AuthResponse> {
  const response = await post<AuthResponse>(
    '/register',
    { name, email, password, password_confirmation },
    false
  );
  setAuthToken(response.token);
  return response;
}

/**
 * Login with email and password
 */
export async function login(email: string, password: string): Promise<AuthResponse> {
  const response = await post<AuthResponse>('/login', { email, password }, false);
  setAuthToken(response.token);
  return response;
}

/**
 * Logout current user
 */
export async function logout(): Promise<void> {
  try {
    await post('/logout');
  } finally {
    clearAuthToken();
  }
}

/**
 * Get current authenticated user
 */
export async function getCurrentUser(): Promise<{ user: UserDto }> {
  return get<{ user: UserDto }>('/me');
}

