import axios from 'axios'

const api = axios.create({
  baseURL: process.env.VUE_APP_API_URL || 'http://localhost:8000/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

// Interceptor para tratamento de erros
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response) {
      // Erro com resposta do servidor
      console.error('API Error:', error.response.data)
    } else if (error.request) {
      // Requisição feita mas sem resposta
      console.error('Network Error:', error.request)
    } else {
      // Erro ao configurar a requisição
      console.error('Error:', error.message)
    }
    return Promise.reject(error)
  }
)

export default api

