<template>
  <div id="app" class="min-h-screen">
    <nav class="bg-white shadow-md mb-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center space-x-8">
            <router-link 
              to="/" 
              class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-primary hover:bg-primary-light transition-colors flex items-center gap-2"
              active-class="text-primary bg-primary-light"
            >
              <Icon icon="mdi:home" />
              Home
            </router-link>
            <router-link 
              to="/projects" 
              class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-primary hover:bg-primary-light transition-colors flex items-center gap-2"
              active-class="text-primary bg-primary-light"
            >
              <Icon icon="mdi:folder-multiple" />
              Projetos
            </router-link>
            <router-link 
              to="/tasks" 
              class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-primary hover:bg-primary-light transition-colors flex items-center gap-2"
              active-class="text-primary bg-primary-light"
            >
              <Icon icon="mdi:check-circle" />
              Tarefas
            </router-link>
            <router-link 
              v-if="hasProjects"
              to="/kanban" 
              class="px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:text-primary hover:bg-primary-light transition-colors flex items-center gap-2"
              active-class="text-primary bg-primary-light"
            >
              <Icon icon="mdi:view-column" />
              Kanban
            </router-link>
          </div>
        </div>
      </div>
    </nav>
    <main>
      <router-view/>
    </main>
  </div>
</template>

<script>
import { Icon } from '@iconify/vue'
import { useProjectStore } from '@/modules/projects/store/projectStore'
import { computed, onMounted } from 'vue'

export default {
  name: 'App',
  components: {
    Icon
  },
  setup() {
    const projectStore = useProjectStore()
    
    const hasProjects = computed(() => {
      return projectStore.projects && projectStore.projects.length > 0
    })

    onMounted(async () => {
      // Carrega projetos para verificar se deve mostrar o menu Kanban
      if (projectStore.projects.length === 0) {
        await projectStore.fetchProjects()
      }
    })

    return { 
      projectStore,
      hasProjects
    }
  }
}
</script>
