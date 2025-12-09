<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
        <Icon icon="mdi:check-circle" class="text-primary" />
        Tarefas
      </h1>
      <button 
        @click="showCreateModal = true" 
        class="btn-primary flex items-center gap-2"
      >
        <Icon icon="mdi:plus" />
        Nova Tarefa
      </button>
    </div>

    <LoadingSpinner v-if="taskStore.loading && !isCreating" />
    
    <div 
      v-if="taskStore.error" 
      class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg"
    >
      {{ taskStore.error }}
    </div>

    <div v-if="(!taskStore.loading || isCreating) && !taskStore.error">
      <div v-if="taskStore.tasks.length === 0" class="text-center py-12">
        <p class="text-lg text-gray-500">Nenhuma tarefa cadastrada</p>
      </div>

      <div v-else class="space-y-3">
        <div 
          v-for="task in taskStore.tasks" 
          :key="task.id"
          class="card hover:shadow-md transition-shadow"
          :class="{ 'opacity-60 bg-gray-50': task.completed }"
        >
          <div class="flex items-start space-x-4">
            <input 
              type="checkbox" 
              :checked="task.completed"
              @change="handleToggleTask(task.id)"
              class="w-5 h-5 text-primary rounded focus:ring-primary cursor-pointer mt-1"
            />
            <div class="flex-1">
              <div class="flex items-center gap-2 mb-2">
                <h3 
                  class="text-lg font-semibold text-gray-900"
                  :class="{ 'line-through text-gray-500': task.completed }"
                >
                  {{ task.title }}
                </h3>
              </div>
              
              <div class="flex items-center gap-4 flex-wrap">
                <div class="flex items-center gap-2">
                  <span class="text-sm text-gray-600">Projeto:</span>
                  <span class="text-sm font-medium text-gray-900">
                    {{ task.project?.name || 'Sem projeto' }}
                  </span>
                </div>
                
                <div class="flex items-center gap-2">
                  <span class="text-sm text-gray-600">Dificuldade:</span>
                  <span 
                    class="inline-block px-2 py-1 text-xs font-semibold rounded"
                    :class="difficultyClasses[task.difficulty]"
                  >
                    {{ getDifficultyLabel(task.difficulty) }}
                  </span>
                </div>

                <div class="flex items-center gap-2">
                  <span class="text-sm text-gray-600">Status:</span>
                  <StatusBadge 
                    :status="task.completed ? 'success' : 'warning'"
                    :text="task.completed ? 'Concluída' : 'Pendente'"
                  />
                </div>
              </div>
            </div>
            
            <button 
              @click="goToProject(task.project_id)" 
              class="btn-primary text-sm py-1 px-3 mr-2 flex items-center gap-1"
              v-if="task.project_id"
            >
              <Icon icon="mdi:folder-open" />
              Ver Projeto
            </button>
            
            <button 
              @click="deleteTask(task.id)" 
              class="btn-danger text-sm py-1 px-3 flex items-center gap-1"
            >
              <Icon icon="mdi:delete" />
              Excluir
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de criação de tarefa -->
    <div 
      v-if="showCreateModal" 
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click="showCreateModal = false"
    >
      <div 
        class="bg-white rounded-lg shadow-xl p-8 max-w-md w-full mx-4"
        @click.stop
      >
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Nova Tarefa</h2>
        <form @submit.prevent="handleCreateTask">
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Título
            </label>
            <input 
              v-model="newTask.title" 
              type="text" 
              required 
              placeholder="Digite o título da tarefa"
              class="input"
            />
          </div>
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Dificuldade
            </label>
            <select v-model="newTask.difficulty" required class="select">
              <option value="">Selecione...</option>
              <option value="baixa">Baixa</option>
              <option value="média">Média</option>
              <option value="alta">Alta</option>
            </select>
          </div>
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Projeto
            </label>
            <select v-model="newTask.project_id" required class="select">
              <option value="">Selecione um projeto...</option>
              <option 
                v-for="project in projectStore.projects" 
                :key="project.id" 
                :value="project.id"
              >
                {{ project.name }}
              </option>
            </select>
          </div>
          <div class="flex justify-end space-x-3">
            <button 
              type="button" 
              @click="showCreateModal = false" 
              class="btn-secondary"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="btn-primary flex items-center gap-2" 
              :disabled="isCreating"
            >
              <Icon 
                v-if="isCreating" 
                icon="mdi:loading" 
                class="w-4 h-4 animate-spin" 
              />
              <span v-if="isCreating">Criando...</span>
              <span v-else>Criar</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { Icon } from '@iconify/vue'
import { useTaskStore } from '../store/taskStore'
import { useProjectStore } from '@/modules/projects/store/projectStore'
import { getDifficultyLabel } from '@/shared/utils/helpers'
import LoadingSpinner from '@/shared/components/LoadingSpinner.vue'
import StatusBadge from '@/shared/components/StatusBadge.vue'
import Swal from 'sweetalert2'

export default {
  name: 'TaskList',
  components: {
    Icon,
    LoadingSpinner,
    StatusBadge
  },
  data() {
    return {
      showCreateModal: false,
      isCreating: false,
      newTask: {
        title: '',
        difficulty: '',
        project_id: null
      },
      difficultyClasses: {
        baixa: 'bg-green-100 text-green-800',
        média: 'bg-yellow-100 text-yellow-800',
        alta: 'bg-red-100 text-red-800'
      }
    }
  },
  setup() {
    const taskStore = useTaskStore()
    const projectStore = useProjectStore()
    return { taskStore, projectStore }
  },
  async mounted() {
    await this.taskStore.fetchTasks()
    // Carregar projetos para o select
    if (this.projectStore.projects.length === 0) {
      await this.projectStore.fetchProjects()
    }
  },
  methods: {
    getDifficultyLabel,
    async handleToggleTask(taskId) {
      try {
        await this.taskStore.toggleTask(taskId)
        // Recarrega a lista de tarefas para atualizar
        await this.taskStore.fetchTasks()
      } catch (error) {
        console.error('Erro ao atualizar tarefa:', error)
      }
    },
    async deleteTask(taskId) {
      const result = await Swal.fire({
        title: 'Tem certeza?',
        text: 'Esta ação não pode ser desfeita!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'
      })

      if (result.isConfirmed) {
        try {
          await this.taskStore.deleteTask(taskId)
          Swal.fire({
            title: 'Excluído!',
            text: 'A tarefa foi excluída com sucesso.',
            icon: 'success',
            confirmButtonColor: '#3085d6'
          })
        } catch (error) {
          Swal.fire({
            title: 'Erro!',
            text: 'Não foi possível excluir a tarefa.',
            icon: 'error',
            confirmButtonColor: '#3085d6'
          })
          console.error('Erro ao excluir tarefa:', error)
        }
      }
    },
    goToProject(projectId) {
      this.$router.push(`/projects/${projectId}`)
    },
    async handleCreateTask() {
      // Valida se a dificuldade foi selecionada
      if (!this.newTask.difficulty) {
        alert('Por favor, selecione a dificuldade da tarefa')
        return
      }

      // Valida se o projeto foi selecionado
      if (!this.newTask.project_id) {
        alert('Por favor, selecione um projeto')
        return
      }

      this.isCreating = true
      try {
        await this.taskStore.createTask({
          title: this.newTask.title,
          difficulty: this.newTask.difficulty,
          project_id: parseInt(this.newTask.project_id)
        })
        
        this.showCreateModal = false
        this.newTask = {
          title: '',
          difficulty: '',
          project_id: null
        }
        
        // Recarrega a lista de tarefas
        await this.taskStore.fetchTasks()
      } catch (error) {
        // Erro já tratado no store
        console.error('Erro ao criar tarefa:', error)
      } finally {
        this.isCreating = false
      }
    }
  }
}
</script>

