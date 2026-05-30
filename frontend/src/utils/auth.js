const API_BASE_URL = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'

export async function logoutUser() {
  try {
    await fetch(`${API_BASE_URL}/api/logout`, {
      method: 'POST',
      headers: {
        Accept: 'application/json',
      },
    })
  } catch (_) {
    // Tetap lanjut clear local session meski API gagal dipanggil.
  } finally {
    localStorage.removeItem('isAuthenticated')
    localStorage.removeItem('userRole')
    localStorage.removeItem('userData')
  }
}
