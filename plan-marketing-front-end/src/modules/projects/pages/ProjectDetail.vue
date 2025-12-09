<template>
  <div class="container mx-auto px-4 py-8">
    <div class="mb-6">
      <button 
        @click="$router.push('/projects')" 
        class="text-gray-600 hover:text-gray-900 flex items-center mb-4"
      >
        <Icon icon="mdi:arrow-left" class="w-5 h-5 mr-2" />
        Voltar
      </button>
      <div v-if="projectStore.currentProject" class="flex items-center gap-4">
        <h1 v-if="!isEditing" class="text-3xl font-bold text-gray-900 flex items-center gap-2">
          <Icon icon="mdi:folder" class="text-primary" />
          {{ projectStore.currentProject.name }}
        </h1>
        <div v-else class="flex items-center gap-2 flex-1">
          <input
            v-model="editedName"
            type="text"
            class="input text-3xl font-bold"
            @keyup.enter="handleSave"
            @keyup.esc="handleCancel"
            ref="nameInput"
          />
        </div>
        <div class="flex items-center gap-2">
          <button
            v-if="!isEditing"
            @click="startEditing"
            class="btn-primary flex items-center gap-2"
          >
            <Icon icon="mdi:pencil" />
            Editar Nome
          </button>
          <template v-else>
            <button
              @click="handleSave"
              class="btn-primary flex items-center gap-2"
              :disabled="isSaving"
            >
              <Icon 
                v-if="isSaving" 
                icon="mdi:loading" 
                class="w-4 h-4 animate-spin" 
              />
              <Icon v-else icon="mdi:check" />
              Salvar
            </button>
            <button
              @click="handleCancel"
              class="btn-secondary flex items-center gap-2"
              :disabled="isSaving"
            >
              <Icon icon="mdi:close" />
              Cancelar
            </button>
          </template>
        </div>
      </div>
    </div>

    <LoadingSpinner v-if="projectStore.loading" />
    
    <div 
      v-if="projectStore.error" 
      class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg"
    >
      {{ projectStore.error }}
    </div>

    <div v-if="!projectStore.loading && projectStore.currentProject" class="space-y-6">
      <!-- Progresso -->
      <div class="card">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4 flex items-center gap-2">
          <Icon icon="mdi:progress-check" class="text-primary" />
          Progresso
        </h2>
        <div class="w-full bg-gray-200 rounded-full h-8 mb-2">
          <div 
            class="bg-gradient-to-r from-primary to-primary-dark h-8 rounded-full flex items-center justify-center text-white font-semibold text-sm transition-all duration-300"
            :style="{ width: progress + '%' }"
          >
            {{ progress }}%
          </div>
        </div>
      </div>

      <!-- Tarefas -->
      <div class="card">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-2xl font-semibold text-gray-900 flex items-center gap-2">
            <Icon icon="mdi:check-circle" class="text-primary" />
            Tarefas
          </h2>
          <button 
            @click="showCreateTaskModal = true" 
            class="btn-primary flex items-center gap-2"
          >
            <Icon icon="mdi:plus" />
            Nova Tarefa
          </button>
        </div>

        <div v-if="tasks.length === 0" class="text-center py-12 text-gray-500">
          <p class="text-lg">Nenhuma tarefa cadastrada</p>
        </div>

        <div v-else class="space-y-3">
          <div 
            v-for="task in tasks" 
            :key="task.id"
            class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"
            :class="{ 'opacity-60 bg-gray-50': task.completed }"
          >
            <input 
              type="checkbox" 
              :checked="task.completed"
              @change="handleToggleTask(task.id)"
              class="w-5 h-5 text-primary rounded focus:ring-primary cursor-pointer"
            />
            <div class="flex-1">
              <div class="flex items-center gap-2 mb-1">
                <h4 
                  class="font-medium text-gray-900"
                  :class="{ 'line-through text-gray-500': task.completed }"
                >
                  {{ task.title }}
                </h4>
              </div>
              <div class="flex items-center gap-2">
                <span 
                  class="inline-block px-2 py-1 text-xs font-semibold rounded"
                  :class="difficultyClasses[task.difficulty]"
                >
                  {{ getDifficultyLabel(task.difficulty) }}
                </span>
                <span class="text-xs text-gray-500">
                  Projeto: {{ projectStore.currentProject?.name }}
                </span>
              </div>
            </div>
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
      v-if="showCreateTaskModal" 
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click="showCreateTaskModal = false"
    >
      <div 
        class="bg-white rounded-lg shadow-xl p-8 max-w-md w-full mx-4"
        @click.stop
      >
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
          <Icon icon="mdi:plus-circle" class="text-primary" />
          Nova Tarefa
        </h2>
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
          <div class="flex justify-end space-x-3">
            <button 
              type="button" 
              @click="showCreateTaskModal = false" 
              class="btn-secondary"
            >
              Cancelar
            </button>
            <button 
              type="submit" 
              class="btn-primary flex items-center gap-2" 
              :disabled="taskStore.loading"
            >
              <Icon icon="mdi:check" />
              Criar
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
import { useTaskStore } from '@/modules/tasks/store/taskStore'
import { getDifficultyLabel, calculateProgress } from '@/shared/utils/helpers'
import LoadingSpinner from '@/shared/components/LoadingSpinner.vue'
import Swal from 'sweetalert2'

export default {
  name: 'ProjectDetail',
  components: {
    Icon,
    LoadingSpinner
  },
  data() {
    return {
      isEditing: false,
      editedName: '',
      isSaving: false,
      showCreateTaskModal: false,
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
    const projectStore = useProjectStore()
    const taskStore = useTaskStore()
    return { projectStore, taskStore }
  },
  computed: {
    tasks() {
      return this.projectStore.currentProject?.tasks || []
    },
    progress() {
      if (this.projectStore.currentProject?.progress !== undefined) {
        return this.projectStore.currentProject.progress
      }
      return calculateProgress(this.tasks)
    }
  },
  async mounted() {
    const projectId = parseInt(this.$route.params.id)
    await this.projectStore.fetchProjectById(projectId)
    this.newTask.project_id = projectId
  },
  methods: {
    getDifficultyLabel,
    startEditing() {
      this.isEditing = true
      this.editedName = this.projectStore.currentProject.name
      this.$nextTick(() => {
        if (this.$refs.nameInput) {
          this.$refs.nameInput.focus()
          this.$refs.nameInput.select()
        }
      })
    },
    handleCancel() {
      this.isEditing = false
      this.editedName = ''
    },
    async handleSave() {
      if (!this.editedName.trim()) {
        Swal.fire({
          title: 'Erro!',
          text: 'O nome do projeto não pode estar vazio.',
          icon: 'error',
          confirmButtonColor: '#3085d6'
        })
        return
      }

      if (this.editedName.trim() === this.projectStore.currentProject.name) {
        this.handleCancel()
        return
      }

      this.isSaving = true
      try {
        await this.projectStore.updateProject(
          this.projectStore.currentProject.id,
          { name: this.editedName.trim() }
        )
        this.isEditing = false
        Swal.fire({
          title: 'Sucesso!',
          text: 'Nome do projeto atualizado com sucesso.',
          icon: 'success',
          confirmButtonColor: '#3085d6',
          timer: 2000,
          showConfirmButton: false
        })
      } catch (error) {
        Swal.fire({
          title: 'Erro!',
          text: 'Não foi possível atualizar o nome do projeto.',
          icon: 'error',
          confirmButtonColor: '#3085d6'
        })
        console.error('Erro ao atualizar projeto:', error)
      } finally {
        this.isSaving = false
      }
    },
    async handleToggleTask(taskId) {
      try {
        // Marca/desmarca a tarefa
        await this.taskStore.toggleTask(taskId)
        
        // Recarrega o projeto para atualizar o progresso calculado pelo backend
        await this.projectStore.fetchProjectById(this.$route.params.id)
      } catch (error) {
        // Erro já tratado no store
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
          await this.projectStore.fetchProjectById(this.$route.params.id)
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
    async handleCreateTask() {
      try {
        // Valida se a dificuldade foi selecionada
        if (!this.newTask.difficulty) {
          alert('Por favor, selecione a dificuldade da tarefa')
          return
        }

        await this.taskStore.createTask(this.newTask)
        this.showCreateTaskModal = false
        this.newTask = {
          title: '',
          difficulty: '',
          project_id: parseInt(this.$route.params.id)
        }
        
        // Recarrega o projeto para atualizar a lista de tarefas e o progresso
        await this.projectStore.fetchProjectById(this.$route.params.id)
      } catch (error) {
        // Erro já tratado no store
        console.error('Erro ao criar tarefa:', error)
      }
    }
  }
}
</script>
