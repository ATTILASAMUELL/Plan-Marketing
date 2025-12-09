import { defineStore } from 'pinia'
import projectService from '../services/projectService'

export const useProjectStore = defineStore('project', {
  state: () => ({
    projects: [],
    currentProject: null,
    loading: false,
    error: null
  }),

  getters: {
    getProjectById: (state) => (id) => {
      return state.projects.find(project => project.id === id)
    }
  },

  actions: {
    async fetchProjects() {
      this.loading = true
      this.error = null
      try {
        const data = await projectService.getAll()
        this.projects = data.data || data
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao carregar projetos'
        console.error('Error fetching projects:', error)
      } finally {
        this.loading = false
      }
    },

    async fetchProjectById(id) {
      this.loading = true
      this.error = null
      try {
        const data = await projectService.getById(id)
        this.currentProject = data.data || data
        return this.currentProject
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao carregar projeto'
        console.error('Error fetching project:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async createProject(projectData) {
      this.loading = true
      this.error = null
      try {
        const data = await projectService.create(projectData)
        const newProject = data.data || data
        this.projects.push(newProject)
        return newProject
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao criar projeto'
        console.error('Error creating project:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateProject(id, projectData) {
      this.loading = true
      this.error = null
      try {
        const data = await projectService.update(id, projectData)
        const updatedProject = data.data || data
        
        // Atualiza na lista de projetos
        const index = this.projects.findIndex(p => p.id === id)
        if (index !== -1) {
          this.projects[index] = updatedProject
        }
        
        // Atualiza o projeto atual se for o mesmo
        if (this.currentProject && this.currentProject.id === id) {
          this.currentProject = updatedProject
        }
        
        return updatedProject
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao atualizar projeto'
        console.error('Error updating project:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    clearError() {
      this.error = null
    }
  }
})

