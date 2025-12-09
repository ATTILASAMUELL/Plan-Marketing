import api from '@/shared/services/api'

class ProjectService {
  async getAll() {
    const response = await api.get('/projects')
    return response.data
  }

  async getById(id) {
    const response = await api.get(`/projects/${id}`)
    return response.data
  }

  async create(data) {
    const response = await api.post('/projects', data)
    return response.data
  }

  async update(id, data) {
    const response = await api.patch(`/projects/${id}`, data)
    return response.data
  }
}

export default new ProjectService()

