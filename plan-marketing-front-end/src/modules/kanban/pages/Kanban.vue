<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
        <Icon icon="mdi:view-column" class="text-primary" />
        Kanban
      </h1>
      <div class="flex items-center gap-4">
        <select 
          v-model="selectedProjectId" 
          @change="loadProjectTasks"
          class="select max-w-xs"
        >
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
    </div>

    <LoadingSpinner v-if="projectStore.loading || taskStore.loading" />
    
    <div 
      v-if="projectStore.error || taskStore.error" 
      class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg"
    >
      {{ projectStore.error || taskStore.error }}
    </div>

    <div v-if="!selectedProjectId" class="text-center py-12">
      <Icon icon="mdi:folder-question" class="text-6xl text-gray-400 mb-4 mx-auto" />
      <p class="text-lg text-gray-500">Selecione um projeto para visualizar o quadro Kanban</p>
    </div>

    <div v-else-if="selectedProject" class="space-y-6">
      <!-- Informações do Projeto -->
      <div class="card">
        <div class="flex justify-between items-center">
          <div>
            <h2 class="text-2xl font-semibold text-gray-900 mb-2">{{ selectedProject.name }}</h2>
            <div class="flex items-center gap-4 text-sm text-gray-600">
              <span>{{ tasks.length }} tarefa(s)</span>
              <span>{{ completedTasksCount }} concluída(s)</span>
              <span class="font-semibold">Progresso: {{ progress }}%</span>
            </div>
          </div>
          <div class="w-48">
            <div class="w-full bg-gray-200 rounded-full h-4">
              <div 
                class="bg-gradient-to-r from-primary to-primary-dark h-4 rounded-full flex items-center justify-center text-white font-semibold text-xs transition-all duration-300"
                :style="{ width: progress + '%' }"
              >
                {{ progress }}%
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quadro Kanban -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Coluna: Pendentes -->
        <div 
          class="bg-amber-50 rounded-lg p-4 min-h-[500px] border-2 border-amber-200 transition-colors"
          @dragover.prevent="handleDragOver($event, 'pending')"
          @drop="handleDrop($event, 'pending')"
          @dragleave="isDraggingOver = null"
          :class="{ 'border-amber-400 bg-amber-100 shadow-lg': isDraggingOver === 'pending' }"
        >
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
              <Icon icon="mdi:clock-outline" class="text-yellow-600" />
              Pendentes
            </h3>
            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full">
              {{ pendingTasks.length }}
            </span>
          </div>
          <div class="space-y-3">
            <div
              v-for="task in pendingTasks"
              :key="task.id"
              class="card cursor-move hover:shadow-lg transition-all bg-white border-2 border-transparent hover:border-amber-300"
              draggable="true"
              @dragstart="handleDragStart($event, task)"
              @dragend="handleDragEnd"
              :class="{ 'opacity-50': draggedTask && draggedTask.id === task.id }"
            >
              <div class="flex items-start justify-between mb-2">
                <h4 class="font-semibold text-gray-900">{{ task.title }}</h4>
                <button
                  @click="deleteTask(task.id)"
                  class="text-red-500 hover:text-red-700"
                >
                  <Icon icon="mdi:delete" class="w-4 h-4" />
                </button>
              </div>
              <div class="flex items-center gap-2">
                <span 
                  class="inline-block px-2 py-1 text-xs font-semibold rounded"
                  :class="difficultyClasses[task.difficulty]"
                >
                  {{ getDifficultyLabel(task.difficulty) }}
                </span>
              </div>
            </div>
            <div v-if="pendingTasks.length === 0" class="text-center py-8 text-gray-400">
              <p class="text-sm">Nenhuma tarefa pendente</p>
            </div>
          </div>
        </div>

        <!-- Coluna: Em Progresso -->
        <div 
          class="bg-amber-50 rounded-lg p-4 min-h-[500px] border-2 border-amber-200 transition-colors"
          @dragover.prevent="handleDragOver($event, 'in_progress')"
          @drop="handleDrop($event, 'in_progress')"
          @dragleave="isDraggingOver = null"
          :class="{ 'border-amber-400 bg-amber-100 shadow-lg': isDraggingOver === 'in_progress' }"
        >
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
              <Icon icon="mdi:progress-clock" class="text-blue-600" />
              Em Progresso
            </h3>
            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
              {{ inProgressTasks.length }}
            </span>
          </div>
          <div class="space-y-3">
            <div
              v-for="task in inProgressTasks"
              :key="task.id"
              class="card cursor-move hover:shadow-lg transition-all bg-white border-2 border-transparent hover:border-amber-300"
              draggable="true"
              @dragstart="handleDragStart($event, task)"
              @dragend="handleDragEnd"
              :class="{ 'opacity-50': draggedTask && draggedTask.id === task.id }"
            >
              <div class="flex items-start justify-between mb-2">
                <h4 class="font-semibold text-gray-900">{{ task.title }}</h4>
                <button
                  @click="deleteTask(task.id)"
                  class="text-red-500 hover:text-red-700"
                >
                  <Icon icon="mdi:delete" class="w-4 h-4" />
                </button>
              </div>
              <div class="flex items-center gap-2">
                <span 
                  class="inline-block px-2 py-1 text-xs font-semibold rounded"
                  :class="difficultyClasses[task.difficulty]"
                >
                  {{ getDifficultyLabel(task.difficulty) }}
                </span>
              </div>
            </div>
            <div v-if="inProgressTasks.length === 0" class="text-center py-8 text-gray-400">
              <p class="text-sm">Nenhuma tarefa em progresso</p>
            </div>
          </div>
        </div>

        <!-- Coluna: Concluídas -->
        <div 
          class="bg-amber-50 rounded-lg p-4 min-h-[500px] border-2 border-amber-200 transition-colors"
          @dragover.prevent="handleDragOver($event, 'completed')"
          @drop="handleDrop($event, 'completed')"
          @dragleave="isDraggingOver = null"
          :class="{ 'border-amber-400 bg-amber-100 shadow-lg': isDraggingOver === 'completed' }"
        >
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
              <Icon icon="mdi:check-circle" class="text-green-600" />
              Concluídas
            </h3>
            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
              {{ completedTasks.length }}
            </span>
          </div>
          <div class="space-y-3">
            <div
              v-for="task in completedTasks"
              :key="task.id"
              class="card cursor-move hover:shadow-lg transition-all bg-white border-2 border-transparent hover:border-amber-300 opacity-75"
              draggable="true"
              @dragstart="handleDragStart($event, task)"
              @dragend="handleDragEnd"
              :class="{ 'opacity-50': draggedTask && draggedTask.id === task.id }"
            >
              <div class="flex items-start justify-between mb-2">
                <h4 class="font-semibold text-gray-500 line-through">{{ task.title }}</h4>
                <button
                  @click="deleteTask(task.id)"
                  class="text-red-500 hover:text-red-700"
                >
                  <Icon icon="mdi:delete" class="w-4 h-4" />
                </button>
              </div>
              <div class="flex items-center gap-2">
                <span 
                  class="inline-block px-2 py-1 text-xs font-semibold rounded"
                  :class="difficultyClasses[task.difficulty]"
                >
                  {{ getDifficultyLabel(task.difficulty) }}
                </span>
              </div>
            </div>
            <div v-if="completedTasks.length === 0" class="text-center py-8 text-gray-400">
              <p class="text-sm">Nenhuma tarefa concluída</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Icon } from '@iconify/vue'
import { useProjectStore } from '@/modules/projects/store/projectStore'
import { useTaskStore } from '@/modules/tasks/store/taskStore'
import { getDifficultyLabel, calculateProgress } from '@/shared/utils/helpers'
import LoadingSpinner from '@/shared/components/LoadingSpinner.vue'
import Swal from 'sweetalert2'

export default {
  name: 'Kanban',
  components: {
    Icon,
    LoadingSpinner
  },
  data() {
    return {
      selectedProjectId: null,
      draggedTask: null,
      isDraggingOver: null,
      difficultyClasses: {
        baixa: 'bg-green-100 text-green-800',
        média: 'bg-yellow-100 text-yellow-800',
        alta: 'bg-red-100 text-red-800'
      }
    }
  },
  setup() {
    const projectStore = useProjectStore()
    const taskStore = useTaskStore()
    return { projectStore, taskStore }
  },
  computed: {
    selectedProject() {
      if (!this.selectedProjectId) return null
      return this.projectStore.projects.find(p => p.id === parseInt(this.selectedProjectId))
    },
    tasks() {
      if (!this.selectedProject || !this.selectedProject.tasks) return []
      return this.selectedProject.tasks
    },
    pendingTasks() {
      return this.tasks.filter(task => 
        task.status === 'pendente' || (!task.status && !task.completed)
      )
    },
    inProgressTasks() {
      return this.tasks.filter(task => task.status === 'em_progresso')
    },
    completedTasks() {
      return this.tasks.filter(task => 
        task.status === 'concluida' || (!task.status && task.completed)
      )
    },
    completedTasksCount() {
      return this.completedTasks.length
    },
    progress() {
      if (this.tasks.length === 0) return 0
      return calculateProgress(this.tasks)
    }
  },
  async mounted() {
    if (this.projectStore.projects.length === 0) {
      await this.projectStore.fetchProjects()
    }
    // Se houver apenas um projeto, seleciona automaticamente
    if (this.projectStore.projects.length === 1) {
      this.selectedProjectId = this.projectStore.projects[0].id
      await this.loadProjectTasks()
    }
  },
  methods: {
    getDifficultyLabel,
    async loadProjectTasks() {
      if (!this.selectedProjectId) return
      await this.projectStore.fetchProjectById(parseInt(this.selectedProjectId))
    },
    handleDragStart(event, task) {
      this.draggedTask = task
      event.dataTransfer.effectAllowed = 'move'
      event.dataTransfer.setData('text/plain', task.id.toString())
      // Adiciona classe ao elemento sendo arrastado
      event.target.style.opacity = '0.5'
    },
    handleDragEnd(event) {
      event.target.style.opacity = '1'
      this.draggedTask = null
      this.isDraggingOver = null
    },
    handleDragOver(event, status) {
      event.preventDefault()
      event.dataTransfer.dropEffect = 'move'
      this.isDraggingOver = status
    },
    async handleDrop(event, status) {
      event.preventDefault()
      this.isDraggingOver = null
      
      if (!this.draggedTask) return

      // Mapeia status do Kanban para status do backend
      const statusMap = {
        'pending': 'pendente',
        'in_progress': 'em_progresso',
        'completed': 'concluida'
      }

      const newStatus = statusMap[status]
      const currentStatus = this.draggedTask.status || (this.draggedTask.completed ? 'concluida' : 'pendente')

      // Só atualiza se o status mudou
      if (newStatus && newStatus !== currentStatus) {
        try {
          const updatedTask = await this.taskStore.updateTaskStatus(this.draggedTask.id, newStatus)
          
          // Atualiza o estado local do projeto imediatamente
          if (this.projectStore.currentProject && this.projectStore.currentProject.tasks) {
            // Substitui o array inteiro para garantir reatividade do Vue
            const updatedTasks = this.projectStore.currentProject.tasks.map(task => 
              task.id === this.draggedTask.id ? updatedTask : task
            )
            this.projectStore.currentProject.tasks = updatedTasks
            
            // Atualiza também na lista de projetos se estiver lá
            const projectIndex = this.projectStore.projects.findIndex(
              p => p.id === this.projectStore.currentProject.id
            )
            if (projectIndex !== -1 && this.projectStore.projects[projectIndex].tasks) {
              const updatedProjectTasks = this.projectStore.projects[projectIndex].tasks.map(task =>
                task.id === this.draggedTask.id ? updatedTask : task
              )
              this.projectStore.projects[projectIndex].tasks = updatedProjectTasks
            }
          }
        } catch (error) {
          console.error('Erro ao atualizar status da tarefa:', error)
        }
      }

      this.draggedTask = null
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
          await this.loadProjectTasks()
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
    }
  }
}
</script>

