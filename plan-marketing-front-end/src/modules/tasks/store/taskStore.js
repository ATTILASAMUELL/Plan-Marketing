import { defineStore } from 'pinia'
import taskService from '../services/taskService'

export const useTaskStore = defineStore('task', {
  state: () => ({
    tasks: [],
    loading: false,
    error: null
  }),

  actions: {
    async fetchTasks() {
      this.loading = true
      this.error = null
      try {
        const data = await taskService.getAll()
        this.tasks = data.data || data
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao carregar tarefas'
        console.error('Error fetching tasks:', error)
      } finally {
        this.loading = false
      }
    },

    async createTask(taskData) {
      this.loading = true
      this.error = null
      try {
        const data = await taskService.create(taskData)
        const newTask = data.data || data
        this.tasks.push(newTask)
        return newTask
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao criar tarefa'
        console.error('Error creating task:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async toggleTask(id) {
      this.loading = true
      this.error = null
      try {
        const data = await taskService.toggle(id)
        const updatedTask = data.data || data
        const index = this.tasks.findIndex(task => task.id === id)
        if (index !== -1) {
          this.tasks[index] = updatedTask
        }
        return updatedTask
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao atualizar tarefa'
        console.error('Error toggling task:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async deleteTask(id) {
      this.loading = true
      this.error = null
      try {
        await taskService.delete(id)
        this.tasks = this.tasks.filter(task => task.id !== id)
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao excluir tarefa'
        console.error('Error deleting task:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async updateTaskStatus(id, status) {
      this.loading = true
      this.error = null
      try {
        const data = await taskService.updateStatus(id, status)
        const updatedTask = data.data || data
        const index = this.tasks.findIndex(task => task.id === id)
        if (index !== -1) {
          this.tasks[index] = updatedTask
        }
        return updatedTask
      } catch (error) {
        this.error = error.response?.data?.message || 'Erro ao atualizar status da tarefa'
        console.error('Error updating task status:', error)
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

