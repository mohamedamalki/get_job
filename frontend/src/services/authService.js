import api from "../api/api"

export async function register(formData) {
    const {data} = await api.post('register', formData)
    localStorage.setItem('access_token', data.access_token)
    return data.user
}

export async function login(credentials) {
    const {data} = await api.post('login', credentials)
    localStorage.setItem('access_token', data.access_token)
    return data.user
}

export async function getProfile() {
    const {data} = await api.get('profile')
    return data.user
}

export async function  logout() {
    await api.post('logout')
    localStorage.removeItem('access_token')
}
