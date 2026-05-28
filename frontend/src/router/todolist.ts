import type { RouteRecordRaw } from 'vue-router'

const routerTodoList: RouteRecordRaw[] = [
  {
    path: '/todo',
    name: 'todo',
    component: () => import('@/views/todolist/Index.vue') 
  }
]

export default routerTodoList