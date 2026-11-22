
const API_BASE_URL = import.meta.env.VITE_API_URL;

export async function apiRequest(
  endpoint: string,
  options: RequestInit = {},
): Promise<any> {
  const token = localStorage.getItem('token');

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  });

  const data = await response.json();

  if (!response.ok) {
    const message = data.message ||
      (data.errors ? Object.values(data.errors).flat().join('\n') : null) ||
      'Terjadi kesalahan pada server.';

    throw new Error(String(message));
  }

  return data;
}
