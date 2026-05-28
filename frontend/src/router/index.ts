import { createRouter, createWebHistory } from 'vue-router'
import routerTodoList from './todolist'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    ...routerTodoList
  ],
})

export default router
