/**
 * Formata uma data para exibição
 */
export const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

/**
 * Calcula o progresso ponderado de um projeto
 */
export const calculateProgress = (tasks) => {
  if (!tasks || tasks.length === 0) return 0

  const EFFORT_POINTS = {
    baixa: 1,
    média: 4,
    alta: 12
  }

  let totalEffort = 0
  let completedEffort = 0

  tasks.forEach(task => {
    const effort = EFFORT_POINTS[task.difficulty] || 0
    totalEffort += effort

    if (task.completed) {
      completedEffort += effort
    }
  })

  if (totalEffort === 0) return 0

  return Math.round((completedEffort / totalEffort) * 100 * 100) / 100
}

/**
 * Retorna a label de dificuldade
 */
export const getDifficultyLabel = (difficulty) => {
  const labels = {
    baixa: 'Baixa',
    média: 'Média',
    alta: 'Alta'
  }
  return labels[difficulty] || difficulty
}

