import api from '@/shared/services/api'

class TaskService {
  async getAll() {
    const response = await api.get('/tasks')
    return response.data
  }

  async create(data) {
    const response = await api.post('/tasks', data)
    return response.data
  }

  async toggle(id) {
    const response = await api.patch(`/tasks/${id}/toggle`)
    return response.data
  }

  async delete(id) {
    await api.delete(`/tasks/${id}`)
  }

  async updateStatus(id, status) {
    const response = await api.patch(`/tasks/${id}/status`, { status })
    return response.data
  }
}

export default new TaskService()

