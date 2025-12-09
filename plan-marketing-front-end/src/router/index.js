import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/modules/home/pages/Home.vue'
import ProjectList from '@/modules/projects/pages/ProjectList.vue'
import ProjectDetail from '@/modules/projects/pages/ProjectDetail.vue'
import TaskList from '@/modules/tasks/pages/TaskList.vue'
import Kanban from '@/modules/kanban/pages/Kanban.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home
  },
  {
    path: '/projects',
    name: 'ProjectList',
    component: ProjectList
  },
  {
    path: '/projects/:id',
    name: 'ProjectDetail',
    component: ProjectDetail
  },
  {
    path: '/tasks',
    name: 'TaskList',
    component: TaskList
  },
  {
    path: '/kanban',
    name: 'Kanban',
    component: Kanban
  }
]

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes
})

export default router
