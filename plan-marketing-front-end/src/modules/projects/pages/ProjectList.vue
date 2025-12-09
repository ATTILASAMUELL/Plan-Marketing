<template>
  <div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
        <Icon icon="mdi:folder-multiple" class="text-primary" />
        Projetos
      </h1>
      <button 
        @click="showCreateModal = true" 
        class="btn-primary flex items-center gap-2"
      >
        <Icon icon="mdi:plus" />
        Novo Projeto
      </button>
    </div>

    <LoadingSpinner v-if="projectStore.loading && !isCreating" />
    
    <div 
      v-if="projectStore.error" 
      class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg"
    >
      {{ projectStore.error }}
    </div>

    <div v-if="(!projectStore.loading || isCreating) && !projectStore.error" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div 
        v-for="project in projectStore.projects" 
        :key="project.id"
        class="card hover:shadow-lg transition-all duration-200 transform hover:-translate-y-1"
        :class="{ 'cursor-pointer': editingProjectId !== project.id }"
        @click="editingProjectId !== project.id ? goToProject(project.id) : null"
      >
        <div class="flex justify-between items-start mb-3" @click.stop>
          <div class="flex-1">
            <h3 
              v-if="editingProjectId !== project.id"
              class="text-xl font-semibold text-gray-900"
              @dblclick.stop="startEditingProject(project)"
            >
              {{ project.name }}
            </h3>
            <input
              v-else
              v-model="editingProjectName"
              type="text"
              class="text-xl font-semibold text-gray-900 w-full px-2 py-1 border-2 border-primary rounded"
              @keyup.enter="saveProjectName(project.id)"
              @keyup.esc="cancelEditingProject"
              @blur="saveProjectName(project.id)"
              ref="projectNameInput"
            />
          </div>
          <div class="flex items-center gap-2">
            <button
              v-if="editingProjectId !== project.id"
              @click.stop="startEditingProject(project)"
              class="text-gray-500 hover:text-primary p-1"
              title="Editar nome"
            >
              <Icon icon="mdi:pencil" class="w-4 h-4" />
            </button>
          </div>
        </div>
        
        <!-- Progresso -->
        <div class="mb-4">
          <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-medium text-gray-700">Progresso</span>
            <span class="text-sm font-bold text-primary">{{ getProjectProgress(project) }}%</span>
          </div>
          <div class="w-full bg-gray-200 rounded-full h-2">
            <div 
              class="bg-gradient-to-r from-primary to-primary-dark h-2 rounded-full transition-all duration-300"
              :style="{ width: getProjectProgress(project) + '%' }"
            ></div>
          </div>
        </div>

        <!-- Informações das tarefas -->
        <div class="flex items-center justify-between text-sm text-gray-600">
          <span v-if="project.tasks && project.tasks.length > 0">
            {{ project.tasks.length }} tarefa(s)
          </span>
          <span v-else class="text-gray-400">Nenhuma tarefa</span>
          <span v-if="project.tasks && project.tasks.length > 0" class="text-gray-500">
            {{ getCompletedTasksCount(project) }} concluída(s)
          </span>
        </div>
      </div>
    </div>

    <!-- Modal de criação -->
    <div 
      v-if="showCreateModal" 
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click="showCreateModal = false"
    >
      <div 
        class="bg-white rounded-lg shadow-xl p-8 max-w-md w-full mx-4"
        @click.stop
      >
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Criar Novo Projeto</h2>
        <form @submit.prevent="handleCreate">
          <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Nome do Projeto
            </label>
            <input 
              v-model="newProject.name" 
              type="text" 
              required 
              placeholder="Digite o nome do projeto"
              class="input"
            />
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
import { useProjectStore } from '../store/projectStore'
import { calculateProgress } from '@/shared/utils/helpers'
import LoadingSpinner from '@/shared/components/LoadingSpinner.vue'

export default {
  name: 'ProjectList',
  components: {
    Icon,
    LoadingSpinner
  },
  data() {
    return {
      showCreateModal: false,
      isCreating: false,
      editingProjectId: null,
      editingProjectName: '',
      isSavingProject: false,
      newProject: {
        name: ''
      }
    }
  },
  setup() {
    const projectStore = useProjectStore()
    return { projectStore }
  },
  mounted() {
    this.projectStore.fetchProjects()
  },
  methods: {
    getProjectProgress(project) {
      if (project.tasks && project.tasks.length > 0) {
        return calculateProgress(project.tasks)
      }
      return 0
    },
    getCompletedTasksCount(project) {
      if (!project.tasks) return 0
      return project.tasks.filter(task => task.completed).length
    },
    async handleCreate() {
      this.isCreating = true
      try {
        await this.projectStore.createProject(this.newProject)
        this.showCreateModal = false
        this.newProject = { name: '' }
      } catch (error) {
        // Erro já tratado no store
      } finally {
        this.isCreating = false
      }
    },
    goToProject(id) {
      this.$router.push(`/projects/${id}`)
    },
    startEditingProject(project) {
      this.editingProjectId = project.id
      this.editingProjectName = project.name
      this.$nextTick(() => {
        if (this.$refs.projectNameInput && this.$refs.projectNameInput[0]) {
          this.$refs.projectNameInput[0].focus()
          this.$refs.projectNameInput[0].select()
        }
      })
    },
    cancelEditingProject() {
      this.editingProjectId = null
      this.editingProjectName = ''
    },
    async saveProjectName(projectId) {
      if (!this.editingProjectName.trim()) {
        this.cancelEditingProject()
        return
      }

      const project = this.projectStore.projects.find(p => p.id === projectId)
      if (!project || project.name === this.editingProjectName.trim()) {
        this.cancelEditingProject()
        return
      }

      this.isSavingProject = true
      try {
        await this.projectStore.updateProject(projectId, {
          name: this.editingProjectName.trim()
        })
        this.cancelEditingProject()
      } catch (error) {
        console.error('Erro ao atualizar projeto:', error)
      } finally {
        this.isSavingProject = false
      }
    }
  }
}
</script>
