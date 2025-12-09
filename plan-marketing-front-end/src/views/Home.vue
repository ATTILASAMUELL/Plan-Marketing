<template>
  <div class="home">
    <h1>Bem-vindo ao Plan Marketing</h1>
    <p>Status da API: <span :class="apiStatus">{{ apiStatusText }}</span></p>
    <button @click="checkApi">Verificar API</button>
  </div>
</template>

<script>
import api from '../services/api'

export default {
  name: 'Home',
  data() {
    return {
      apiStatus: 'loading',
      apiStatusText: 'Verificando...'
    }
  },
  mounted() {
    this.checkApi()
  },
  methods: {
    async checkApi() {
      try {
        this.apiStatus = 'loading'
        this.apiStatusText = 'Verificando...'
        const response = await api.get('/health')
        this.apiStatus = 'success'
        this.apiStatusText = 'Conectado'
        console.log('API Response:', response.data)
      } catch (error) {
        this.apiStatus = 'error'
        this.apiStatusText = 'Desconectado'
        console.error('Erro ao conectar com API:', error)
      }
    }
  }
}
</script>

<style scoped>
.home {
  padding: 20px;
}

h1 {
  color: #42b983;
}

span.success {
  color: green;
  font-weight: bold;
}

span.error {
  color: red;
  font-weight: bold;
}

span.loading {
  color: orange;
  font-weight: bold;
}

button {
  margin-top: 20px;
  padding: 10px 20px;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}

button:hover {
  background-color: #35a372;
}
</style>

