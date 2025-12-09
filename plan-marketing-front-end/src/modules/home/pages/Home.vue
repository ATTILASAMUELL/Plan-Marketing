<template>
  <div class="container mx-auto px-4 py-12">
    <div class="max-w-2xl mx-auto text-center">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">
        Bem-vindo ao Plan Marketing
      </h1>
      <div class="mb-8">
        <p class="text-lg text-gray-600 mb-4">
          Status da API:
        </p>
        <StatusBadge :status="apiStatus" :text="apiStatusText" />
      </div>
      <button 
        @click="checkApi" 
        class="btn-primary mb-12 flex items-center gap-2 mx-auto"
      >
        <Icon icon="mdi:api" />
        Verificar API
      </button>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
        <router-link 
          to="/projects" 
          class="card hover:shadow-lg transition-shadow duration-200 transform hover:-translate-y-1"
        >
          <Icon icon="mdi:folder-multiple" class="text-5xl text-primary mb-4 mx-auto" />
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Projetos</h3>
          <p class="text-gray-600">Gerenciar seus projetos e visualizar progresso</p>
        </router-link>
        <router-link 
          to="/tasks" 
          class="card hover:shadow-lg transition-shadow duration-200 transform hover:-translate-y-1"
        >
          <Icon icon="mdi:check-circle" class="text-5xl text-primary mb-4 mx-auto" />
          <h3 class="text-xl font-semibold text-gray-900 mb-2">Tarefas</h3>
          <p class="text-gray-600">Visualizar todas as tarefas e suas dificuldades</p>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script>
import { Icon } from '@iconify/vue'
import api from '@/shared/services/api'
import StatusBadge from '@/shared/components/StatusBadge.vue'

export default {
  name: 'Home',
  components: {
    Icon,
    StatusBadge
  },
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
