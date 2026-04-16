// Fungsi untuk mengecek token
export function checkAuth() {
    const token = localStorage.getItem('token');
    if (!token) {
        window.location.href = '/login';
        return false;
    }
    return token;
}

// Set default axios config
axios.defaults.baseURL = 'http://127.0.0.1:8000'; 